from django.shortcuts import render, redirect
from django.contrib.auth.decorators import login_required
from django.urls import reverse_lazy
from django.contrib.auth import views as auth_views
from django.core.paginator import Paginator, EmptyPage, PageNotAnInteger
from django.db.models import Q, Count, Avg
from .models import Classroom, Student, Teacher, Subject, User, Grade, Attendance # User is already imported via get_user_model if needed, but direct is fine.
from .forms import GradeForm, AttendanceForm, BatchAttendanceForm
# Ensure get_object_or_404 is imported (already there)
# from django.shortcuts import render, redirect, get_object_or_404
from django.db import transaction
from django.contrib import messages # Ensure messages is imported for all views that use it.


# Home view
def home(request):
    """Displays the home page."""
    return render(request, 'core/home.html')

# Default student_dashboard and teacher_dashboard were examples and are now replaced by more complete versions below.

# ----------------- Teacher Views -----------------
@login_required
def teacher_dashboard(request):
    """
    Displays the dashboard for a logged-in teacher.
    Shows classrooms taught and subjects taught by the teacher.
    Requires user to be logged in and have the 'teacher' role.
    """
    if not request.user.is_authenticated or request.user.role != 'teacher':
        messages.error(request, "Access denied. You must be logged in as a teacher.")
        return redirect('core:home')

    try:
        # Corrected to use related_name from User to Teacher model
        teacher_profile = request.user.teacher_profile
    except User.teacher_profile.RelatedObjectDoesNotExist: # Corrected exception
        messages.error(request, "Teacher profile not found for your user.")
        return redirect('core:home')

    # Get classrooms where this teacher is the main teacher
    # The related_name 'classrooms_taught' is on the User model from Classroom.teacher
    classrooms_taught = request.user.classrooms_taught.all()
    # Get subjects this teacher teaches (can be across multiple classrooms or general)
    subjects_taught = teacher_profile.subjects_taught.all() # This uses the Teacher profile

    context = {
        'teacher': teacher_profile,
        'classrooms_taught': classrooms_taught,
        'subjects_taught': subjects_taught,
        'page_title': 'Teacher Dashboard'
    }
    return render(request, 'core/teacher_dashboard.html', context)

@login_required
def classroom_detail_teacher_view(request, classroom_id):
    """
    Displays the details of a specific classroom for a teacher,
    including a list of students with pagination and search.
    Allows access to add grades and record attendance for students.
    """
    if not request.user.is_authenticated or request.user.role != 'teacher':
        messages.error(request, "Access denied. You must be logged in as a teacher.")
        return redirect('core:home')

    try:
        # Ensure teacher profile exists first
        teacher_profile = request.user.teacher_profile # Will raise RelatedObjectDoesNotExist if not found
        classroom = Classroom.objects.get(id=classroom_id, teacher=request.user) # Filter Classroom by teacher User
        students_qs = Student.objects.filter(current_classroom=classroom).order_by('user__last_name', 'user__first_name') # Added ordering
    except User.teacher_profile.RelatedObjectDoesNotExist:
        messages.error(request, "Teacher profile not found for your user.")
        return redirect('core:home')
    except Classroom.DoesNotExist:
        messages.error(request, "Classroom not found or you do not have permission to view it.")
        return redirect('core:teacher_dashboard') # or core:home
    except Exception as e: # Catch any other unexpected errors
        messages.error(request, f"An error occurred: {e}")
        return redirect('core:teacher_dashboard')

    # Search functionality for student's first name, last name, or username
    search_query = request.GET.get('search', '')
    if search_query:
        students_qs = students_qs.filter(
            Q(user__first_name__icontains=search_query) |
            Q(user__last_name__icontains=search_query) |
            Q(user__username__icontains=search_query)
        ).distinct()

    # Pagination for students list
    paginator = Paginator(students_qs, 10) # Show 10 students per page
    page_number = request.GET.get('page')
    try:
        students_page = paginator.page(page_number)
    except PageNotAnInteger: # If page is not an integer, deliver first page.
        students_page = paginator.page(1)
    except EmptyPage: # If page is out of range (e.g. 9999), deliver last page of results.
        students_page = paginator.page(paginator.num_pages)


    context = {
        'classroom': classroom,
        'students_page': students_page,
        'page_title': f'Classroom {classroom.name} - Students',
        'search_query': search_query, # To keep search query in pagination links
    }

    # Enhance student data on the current page with their grades and attendance records
    for student_obj in students_page:
        student_obj.grades_in_classroom = Grade.objects.filter(
            student=student_obj,
            teacher=teacher_profile
        ).select_related('subject').order_by('subject__name', '-date_recorded')

        student_obj.attendance_records_in_classroom = Attendance.objects.filter(
            student=student_obj,
        ).select_related('subject').order_by('-date', 'subject__name')


    return render(request, 'core/classroom_detail_teacher.html', context)

# Removed duplicate imports as they are now at the top of the file.

@login_required
def add_grade(request, classroom_id, student_id):
    """
    Handles adding a new grade for a specific student in a classroom.
    Accessible only by teachers.
    """
    if request.user.role != 'teacher':
        messages.error(request, "You do not have permission to perform this action.")
        return redirect('core:home')

    student = get_object_or_404(Student, pk=student_id, current_classroom_id=classroom_id)
    # Ensure teacher profile exists
    try:
        teacher_profile = request.user.teacher_profile
    except User.teacher_profile.RelatedObjectDoesNotExist:
        messages.error(request, "Teacher profile not found for your user.")
        return redirect('core:home')

    # Classroom is fetched to ensure teacher has rights to this classroom context for adding grade
    classroom = get_object_or_404(Classroom, pk=classroom_id, teacher=request.user)

    if request.method == 'POST':
        form = GradeForm(request.POST, classroom=classroom, teacher=teacher_profile)
        if form.is_valid():
            grade = form.save(commit=False)
            grade.teacher = teacher_profile
            if grade.student != student: # Integrity check
                messages.error(request, "Mismatch in student data.")
                return redirect('core:classroom_detail_teacher', classroom_id=classroom.id)
            try:
                grade.save()
                messages.success(request, f"Grade for {student.user.get_full_name()} in {grade.subject.name} saved successfully.")
                return redirect('core:classroom_detail_teacher', classroom_id=classroom.id)
            except Exception as e:
                messages.error(request, f"Error saving grade: {e}")
        else:
            messages.error(request, "Please correct the errors below.")
    else:
        form = GradeForm(initial={'student': student}, classroom=classroom, teacher=teacher_profile)
        form.fields['student'].disabled = True # Student is fixed from URL context


    context = {
        'form': form,
        'student': student,
        'classroom': classroom,
        'page_title': f'Add Grade for {student.user.get_full_name()} in {classroom.name}'
    }
    return render(request, 'core/grade_form.html', context)

@login_required
def edit_grade(request, grade_id):
    """
    Handles editing an existing grade.
    Accessible only by the teacher who recorded the grade.
    """
    if request.user.role != 'teacher':
        messages.error(request, "You do not have permission.")
        return redirect('core:home')

    try:
        teacher_profile = request.user.teacher_profile
    except User.teacher_profile.RelatedObjectDoesNotExist:
        messages.error(request, "Teacher profile not found for your user.")
        return redirect('core:home')

    grade = get_object_or_404(Grade, pk=grade_id, teacher=teacher_profile)
    student = grade.student
    classroom = student.current_classroom

    if request.method == 'POST':
        form = GradeForm(request.POST, instance=grade, classroom=classroom, teacher=teacher_profile)
        if form.is_valid():
            try:
                form.save()
                messages.success(request, f"Grade for {student.user.get_full_name()} updated successfully.")
                return redirect('core:classroom_detail_teacher', classroom_id=classroom.id)
            except Exception as e:
                messages.error(request, f"Error updating grade: {e}")
        else:
            messages.error(request, "Please correct the errors below.")
    else:
        form = GradeForm(instance=grade, classroom=classroom, teacher=teacher_profile)
        form.fields['student'].disabled = True
        form.fields['subject'].disabled = True

    context = {
        'form': form,
        'grade': grade,
        'student': student,
        'classroom': classroom,
        'page_title': f'Edit Grade for {student.user.get_full_name()}'
    }
    return render(request, 'core/grade_form.html', context)


@login_required
def record_batch_attendance(request, classroom_id):
    """
    Handles recording attendance for all students in a classroom for a specific date and subject.
    Accessible only by teachers.
    """
    if not request.user.is_authenticated or request.user.role != 'teacher':
        messages.error(request, "Permission denied.")
        return redirect('core:home')

    try:
        teacher_profile = request.user.teacher_profile
    except User.teacher_profile.RelatedObjectDoesNotExist:
        messages.error(request, "Teacher profile not found for your user.")
        return redirect('core:home')

    classroom = get_object_or_404(Classroom, pk=classroom_id, teacher=request.user)
    students_qs = Student.objects.filter(current_classroom=classroom).select_related('user').order_by('user__last_name', 'user__first_name')

    if not students_qs.exists():
        messages.warning(request, "No students in this classroom to record attendance for.")
        return redirect('core:classroom_detail_teacher', classroom_id=classroom.id)

    if request.method == 'POST':
        form = BatchAttendanceForm(request.POST, teacher=teacher_profile)
        form.add_student_fields(students_qs)

        if form.is_valid():
            attendance_date = form.cleaned_data['date']
            subject = form.cleaned_data['subject']

            attendance_records_to_create = []
            attendance_records_to_update = []

            with transaction.atomic(): # Ensure all or no records are saved
                for student_obj in students_qs:
                    status = form.cleaned_data[f'student_{student_obj.pk}']
                    remark = form.cleaned_data[f'remark_{student_obj.pk}']

                    existing_attendance = Attendance.objects.filter(
                        student=student_obj,
                        date=attendance_date,
                        subject=subject
                    ).first()

                    if existing_attendance:
                        existing_attendance.status = status
                        existing_attendance.remark = remark
                        attendance_records_to_update.append(existing_attendance)
                    else:
                        attendance_records_to_create.append(
                            Attendance(
                                student=student_obj, date=attendance_date, status=status,
                                subject=subject, remark=remark,
                            )
                        )

                if attendance_records_to_create:
                    Attendance.objects.bulk_create(attendance_records_to_create)
                if attendance_records_to_update:
                    Attendance.objects.bulk_update(attendance_records_to_update, ['status', 'remark'])

            messages.success(request, f"Attendance for {subject.name} on {attendance_date.strftime('%Y-%m-%d')} recorded successfully.")
            return redirect('core:classroom_detail_teacher', classroom_id=classroom.id)
        else:
            messages.error(request, "Please correct the errors in the form.")
    else:
        form = BatchAttendanceForm(teacher=teacher_profile)
        form.add_student_fields(students_qs)

    context = {
        'form': form,
        'classroom': classroom,
        'students': students_qs,
        'page_title': f'Record Attendance for {classroom.name}'
    }
    return render(request, 'core/attendance_batch_form.html', context)


# ----------------- Student Views -----------------
@login_required
def student_dashboard(request):
    """
    Displays the dashboard for a logged-in student.
    Shows their grades and attendance records.
    """
    if not request.user.is_authenticated or request.user.role != 'student':
        messages.error(request, "Access Denied. You must be logged in as a student.")
        return redirect('core:home')

    try:
        student_profile = request.user.student_profile
    except User.student_profile.RelatedObjectDoesNotExist:
        messages.error(request, "Student profile not found for your user.")
        return redirect('core:home')

    grades = Grade.objects.filter(student=student_profile).select_related('subject', 'teacher__user').order_by('-date_recorded', 'subject__name')
    attendance_records = Attendance.objects.filter(student=student_profile).select_related('subject').order_by('-date')

    context = {
        'student': student_profile,
        'grades': grades,
        'attendance_records': attendance_records,
        'page_title': 'Student Dashboard'
    }
    return render(request, 'core/student_dashboard.html', context)

# ----------------- Admin Dashboard Views -----------------
# Imports for Count, Avg, Classroom, Student, Teacher, Subject, User, Grade are at the top or within this file.

@login_required
def admin_custom_dashboard(request):
    """
    Displays a custom dashboard for administrators.
    Shows key statistics about the school system.
    Requires user to be a superuser or staff with 'admin' role.
    """
    if not request.user.is_authenticated or (not request.user.is_superuser and not (request.user.is_staff and request.user.role == 'admin')):
        messages.error(request, "You do not have permission to view this page.")
        return redirect('core:home')

    total_students = Student.objects.count()
    total_teachers = Teacher.objects.count()
    total_classrooms = Classroom.objects.count()
    total_subjects = Subject.objects.count()

    # More complex stats (examples)
    students_by_classroom = Classroom.objects.annotate(num_students=Count('students')).order_by('-num_students')

    # Average grade - this is a naive example, real calculation might be more complex
    # and should consider terms, subjects etc.
    # For simplicity, let's say overall average score if grades exist
    average_grade_overall = Grade.objects.aggregate(avg_score=Avg('score'))['avg_score']

    # User role distribution
    user_roles = User.objects.values('role').annotate(count=Count('id')).order_by('role')


    context = {
        'page_title': 'Admin Dashboard',
        'total_students': total_students,
        'total_teachers': total_teachers,
        'total_classrooms': total_classrooms,
        'total_subjects': total_subjects,
        'students_by_classroom': students_by_classroom,
        'average_grade_overall': average_grade_overall if average_grade_overall is not None else "N/A",
        'user_roles': user_roles,
        # Add links to Django admin sections
        'admin_links': {
            'Users': '/admin/core/user/',
            'Students': '/admin/core/student/',
            'Teachers': '/admin/core/teacher/',
            'Classrooms': '/admin/core/classroom/',
            'Subjects': '/admin/core/subject/',
            'Grades': '/admin/core/grade/',
            'Attendance': '/admin/core/attendance/',
        }
    }
    return render(request, 'core/admin_custom_dashboard.html', context)

# ----------------- Parent Views -----------------
@login_required
def parent_dashboard(request):
    """
    Displays the dashboard for a logged-in parent.
    Shows academic progress and attendance for each linked child.
    Requires user to be logged in and have the 'parent' role.
    """
    if not request.user.is_authenticated or request.user.role != 'parent':
        messages.error(request, "Access Denied. You must be logged in as a parent.")
        return redirect('core:home')

    # Get children linked to this parent user via the 'children' related_name
    # from Student.parent ForeignKey.
    children = request.user.children.all().select_related(
        'user', # The User object linked to the Student profile
        'current_classroom',
        'current_classroom__teacher' # The User object of the main teacher for the classroom
    )

    children_data = []
    if children.exists():
        for child_profile in children: # Renamed for clarity
            grades = Grade.objects.filter(student=child_profile).select_related('subject', 'teacher__user').order_by('-date_recorded', 'subject__name')
            attendance_records = Attendance.objects.filter(student=child_profile).select_related('subject').order_by('-date')
            children_data.append({
                'student_profile': child_profile, # This is a Student object
                'grades': grades,
                'attendance_records': attendance_records,
            })
    else:
        # Provide feedback if no children are linked.
        messages.info(request, "No children are currently linked to your parent account. Please contact administration if this is incorrect.")


    context = {
        'parent_user': request.user, # The logged-in parent User object
        'children_data': children_data, # List of dicts, each containing a child's profile and their data
        'page_title': 'Parent Dashboard'
    }
    return render(request, 'core/parent_dashboard.html', context)
