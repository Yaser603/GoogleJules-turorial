from django.test import TestCase, Client
from django.urls import reverse
from django.contrib.auth import get_user_model
from .models import User, Classroom, Student, Teacher, Subject, Grade, Attendance # Ensure User is imported if not already

User = get_user_model()

class ViewAccessTests(TestCase):
    def setUp(self):
        self.client = Client()
        self.admin_user = User.objects.create_superuser('viewadmin', 'admin@example.com', 'password', role='admin')

        self.teacher_user = User.objects.create_user('viewteacher', 'teacher@example.com', 'password', role='teacher', first_name="View", last_name="Teacher")
        self.teacher_profile = Teacher.objects.create(user=self.teacher_user)

        self.student_user = User.objects.create_user('viewstudent', 'student@example.com', 'password', role='student', first_name="View", last_name="Student")
        self.classroom = Classroom.objects.create(name="View Class", academic_year="2023-24", teacher=self.teacher_user)
        # Ensure student is explicitly saved after classroom assignment if not done in create() by default through FK object.
        self.student_profile = Student.objects.create(user=self.student_user, date_of_birth="2007-07-07")
        self.student_profile.current_classroom = self.classroom
        self.student_profile.save()


        self.parent_user = User.objects.create_user('viewparent', 'parent@example.com', 'password', role='parent', first_name="View", last_name="Parent")
        self.student_profile.parent = self.parent_user
        self.student_profile.save()

        self.subject = Subject.objects.create(name="View Subject")
        self.teacher_profile.subjects_taught.add(self.subject)

        self.grade = Grade.objects.create(student=self.student_profile, subject=self.subject, score="80", term="Mid", teacher=self.teacher_profile)

    def test_home_view_anonymous(self):
        response = self.client.get(reverse('core:home'))
        self.assertEqual(response.status_code, 200)
        self.assertTemplateUsed(response, 'core/home.html')

    def test_login_view_anonymous(self):
        response = self.client.get(reverse('login'))
        self.assertEqual(response.status_code, 200)
        self.assertTemplateUsed(response, 'registration/login.html')

    # Teacher Dashboard Access
    def test_teacher_dashboard_access_by_teacher(self):
        self.client.login(username='viewteacher', password='password')
        response = self.client.get(reverse('core:teacher_dashboard'))
        self.assertEqual(response.status_code, 200)
        self.assertTemplateUsed(response, 'core/teacher_dashboard.html')

    def test_teacher_dashboard_access_by_student(self):
        self.client.login(username='viewstudent', password='password')
        response = self.client.get(reverse('core:teacher_dashboard'))
        self.assertEqual(response.status_code, 302) # Should redirect
        self.assertRedirects(response, reverse('core:home'))

    # Student Dashboard Access
    def test_student_dashboard_access_by_student(self):
        self.client.login(username='viewstudent', password='password')
        response = self.client.get(reverse('core:student_dashboard'))
        self.assertEqual(response.status_code, 200)
        self.assertTemplateUsed(response, 'core/student_dashboard.html')

    def test_student_dashboard_access_by_teacher(self):
        self.client.login(username='viewteacher', password='password')
        response = self.client.get(reverse('core:student_dashboard'))
        self.assertEqual(response.status_code, 302) # Should redirect
        self.assertRedirects(response, reverse('core:home'))

    # Parent Dashboard Access
    def test_parent_dashboard_access_by_parent(self):
        self.client.login(username='viewparent', password='password')
        response = self.client.get(reverse('core:parent_dashboard'))
        self.assertEqual(response.status_code, 200)
        self.assertTemplateUsed(response, 'core/parent_dashboard.html')
        self.assertContains(response, self.student_profile.user.get_full_name())


    def test_parent_dashboard_access_by_student(self):
        self.client.login(username='viewstudent', password='password')
        response = self.client.get(reverse('core:parent_dashboard'))
        self.assertEqual(response.status_code, 302)
        self.assertRedirects(response, reverse('core:home'))

    # Admin Custom Dashboard Access
    def test_admin_custom_dashboard_access_by_admin(self):
        self.client.login(username='viewadmin', password='password')
        # Ensure the user is actually a superuser or staff for this test
        self.admin_user.is_staff = True
        self.admin_user.is_superuser = True # Or ensure role 'admin' + is_staff is enough per view logic
        self.admin_user.save()
        response = self.client.get(reverse('core:admin_custom_dashboard'))
        self.assertEqual(response.status_code, 200)
        self.assertTemplateUsed(response, 'core/admin_custom_dashboard.html')

    def test_admin_custom_dashboard_access_by_teacher(self):
        self.client.login(username='viewteacher', password='password')
        self.teacher_user.is_staff = False # Explicitly ensure not staff if view checks for staff
        self.teacher_user.save()
        response = self.client.get(reverse('core:admin_custom_dashboard'))
        self.assertEqual(response.status_code, 302)
        # The view redirects to core:home if permission is denied.
        # If it redirects to /admin/login/ it means @login_required or similar kicked in first,
        # which can happen if the view itself is part of `admin.site.urls` or has admin-specific decorators not handled by the test client's simple login.
        # For a custom view, it should redirect to core:home as per the view's logic.
        self.assertRedirects(response, reverse('core:home')) # Check if this is the actual redirect

    # Teacher specific views (classroom detail, add grade, etc.)
    def test_classroom_detail_teacher_view_access(self):
        self.client.login(username='viewteacher', password='password')
        response = self.client.get(reverse('core:classroom_detail_teacher', args=[self.classroom.id]))
        self.assertEqual(response.status_code, 200)
        self.assertTemplateUsed(response, 'core/classroom_detail_teacher.html')

        # --- Start Debugging classroom_detail_teacher_view_access ---
        # 1. Check if classroom object is correct in context
        self.assertIn('classroom', response.context)
        self.assertEqual(response.context['classroom'], self.classroom)

        # 2. Check students_page and its contents
        self.assertIn('students_page', response.context)
        students_in_context = response.context['students_page'].object_list

        # Verify the student created in setUp is actually in this classroom in the DB before view logic
        # This should pass if setUp is correct
        self.assertEqual(self.student_profile.current_classroom, self.classroom, "Student not assigned to classroom in setUp")

        # Verify the view's query is fetching the student
        # This helps confirm if the view's Student.objects.filter(current_classroom=classroom) works
        self.assertTrue(any(s.pk == self.student_profile.pk for s in students_in_context),
                        f"Student PK {self.student_profile.pk} not found in context's students_page. Found: {[s.pk for s in students_in_context]}. Classroom students: {[st.pk for st in self.classroom.students.all()]}")
        # --- End Debugging ---

        # Check for a more unique part of the student's info if full name causes issues with assertContains
        self.assertContains(response, self.student_profile.user.username) # Using username


    def test_add_grade_view_get_access_by_teacher(self):
        self.client.login(username='viewteacher', password='password')
        response = self.client.get(reverse('core:add_grade', args=[self.classroom.id, self.student_profile.pk])) # Use .pk
        self.assertEqual(response.status_code, 200)
        self.assertTemplateUsed(response, 'core/grade_form.html')

    def test_edit_grade_view_get_access_by_teacher(self):
        self.client.login(username='viewteacher', password='password')
        response = self.client.get(reverse('core:edit_grade', args=[self.grade.id]))
        self.assertEqual(response.status_code, 200)
        self.assertTemplateUsed(response, 'core/grade_form.html')

    def test_record_batch_attendance_view_get_access_by_teacher(self):
        self.client.login(username='viewteacher', password='password')
        # Ensure the student_profile (which is self.student1 in this context based on setUp) is in the classroom
        # self.student_profile is already in self.classroom from setUp
        response = self.client.get(reverse('core:record_batch_attendance', args=[self.classroom.id]))
        self.assertEqual(response.status_code, 200)
        self.assertTemplateUsed(response, 'core/attendance_batch_form.html')
        # Check if form has dynamic fields for the student(s) in the classroom
        self.assertIn(f'student_{self.student_profile.pk}', response.context['form'].fields)

    # Test POST requests for forms (example for add_grade)
    def test_add_grade_view_post_by_teacher(self):
        self.client.login(username='viewteacher', password='password')
        initial_grade_count = Grade.objects.count()
        form_data = {
            'student': self.student_profile.pk,
            'subject': self.subject.pk,
            'score': "92.00",
            'term': "Finals"
        }
        response = self.client.post(reverse('core:add_grade', args=[self.classroom.id, self.student_profile.pk]), data=form_data) # Use .pk
        self.assertEqual(response.status_code, 302) # Successful POST should redirect
        self.assertRedirects(response, reverse('core:classroom_detail_teacher', args=[self.classroom.id]))
        self.assertEqual(Grade.objects.count(), initial_grade_count + 1)
        new_grade = Grade.objects.latest('id')
        self.assertEqual(new_grade.student, self.student_profile)
        self.assertEqual(float(new_grade.score), 92.00)

    def test_add_grade_view_post_by_student_permission_denied(self):
        self.client.login(username='viewstudent', password='password')
        initial_grade_count = Grade.objects.count()
        form_data = {
            'student': self.student_profile.pk,
            'subject': self.subject.pk,
            'score': "90.00",
            'term': "Finals"
        }
        response = self.client.post(reverse('core:add_grade', args=[self.classroom.id, self.student_profile.pk]), data=form_data) # Use .pk
        self.assertEqual(response.status_code, 302) # Should redirect due to permission decorator
        self.assertRedirects(response, reverse('core:home')) # Or wherever permission denied redirects
        self.assertEqual(Grade.objects.count(), initial_grade_count) # No grade should be created

    # Test context data (example for student dashboard)
    def test_student_dashboard_context_data(self):
        self.client.login(username='viewstudent', password='password')
        response = self.client.get(reverse('core:student_dashboard'))
        self.assertEqual(response.status_code, 200)
        self.assertIn('student', response.context)
        self.assertEqual(response.context['student'], self.student_profile)
        self.assertIn('grades', response.context)
        self.assertIn(self.grade, response.context['grades'])
        self.assertIn('attendance_records', response.context)
        # Add an attendance record for testing
        Attendance.objects.create(student=self.student_profile, date="2024-01-16", status="present", subject=self.subject)
        response_with_attendance = self.client.get(reverse('core:student_dashboard')) # Re-fetch
        self.assertTrue(len(response_with_attendance.context['attendance_records']) > 0)

    # Add more tests for other views, context data, POST requests, edge cases, etc.
    # Example: Test that a teacher cannot access another teacher's classroom details if not permitted by model logic
    # Example: Test that a parent only sees their own children's data
    # Example: Test that admin dashboard shows correct stats (mock data might be needed for complex stats)
    # Example: Test BatchAttendanceForm POST request and creation of multiple attendance objects.

    def test_record_batch_attendance_post_by_teacher(self):
        self.client.login(username='viewteacher', password='password')
        initial_attendance_count = Attendance.objects.count()

        # Create another student for batch test
        student2_user = User.objects.create_user('viewstudent2', 'student2@example.com', 'password', role='student')
        student2_profile = Student.objects.create(user=student2_user, date_of_birth="2007-08-08", current_classroom=self.classroom)

        form_data = {
            'date': '2024-01-17',
            'subject': self.subject.pk,
            f'student_{self.student_profile.pk}': 'present',
            f'remark_{self.student_profile.pk}': '',
            f'student_{student2_profile.pk}': 'absent',
            f'remark_{student2_profile.pk}': 'Doctor',
        }
        response = self.client.post(reverse('core:record_batch_attendance', args=[self.classroom.id]), data=form_data)
        self.assertEqual(response.status_code, 302) # Successful POST should redirect
        self.assertRedirects(response, reverse('core:classroom_detail_teacher', args=[self.classroom.id]))
        # Two new attendance records should be created
        self.assertEqual(Attendance.objects.count(), initial_attendance_count + 2)

        att1 = Attendance.objects.get(student=self.student_profile, date='2024-01-17')
        att2 = Attendance.objects.get(student=student2_profile, date='2024-01-17')
        self.assertEqual(att1.status, 'present')
        self.assertEqual(att2.status, 'absent')
        self.assertEqual(att2.remark, 'Doctor')

    def test_parent_dashboard_only_sees_own_children(self):
        # Create another parent and student, not linked to self.parent_user
        other_parent_user = User.objects.create_user('otherparent', 'other@example.com', 'password', role='parent', first_name="Other", last_name="Parent")
        other_student_user = User.objects.create_user('otherstud', 'otherstud@example.com', 'password', role='student', first_name="Other", last_name="Student")
        other_student_profile = Student.objects.create(user=other_student_user, date_of_birth="2009-01-01", parent=other_parent_user)

        self.client.login(username='viewparent', password='password')
        response = self.client.get(reverse('core:parent_dashboard'))
        self.assertEqual(response.status_code, 200)

        # Check that the current parent's child is present
        self.assertContains(response, self.student_profile.user.get_full_name())

        # Check that the other parent's child is NOT present
        # Ensure the full name is specific enough not to partially match other content
        self.assertNotContains(response, other_student_profile.user.get_full_name()) # "Other Student"

        self.assertEqual(len(response.context['children_data']), 1)
        self.assertEqual(response.context['children_data'][0]['student_profile'], self.student_profile)

    def test_teacher_cannot_edit_other_teacher_grade(self):
        # Create another teacher and their grade
        other_teacher_user = User.objects.create_user('otherteacher', 'otherteacher@example.com', 'password', role='teacher')
        other_teacher_profile = Teacher.objects.create(user=other_teacher_user)
        other_grade = Grade.objects.create(student=self.student_profile, subject=self.subject, score="70", term="Quiz", teacher=other_teacher_profile)

        self.client.login(username='viewteacher', password='password') # Logged in as self.teacher_user
        response = self.client.get(reverse('core:edit_grade', args=[other_grade.id]))
        self.assertEqual(response.status_code, 404) # Or 302 redirect if permission denied leads to redirect

        response_post = self.client.post(reverse('core:edit_grade', args=[other_grade.id]), data={'score': '75'})
        self.assertEqual(response_post.status_code, 404) # Or 302
        other_grade.refresh_from_db()
        self.assertEqual(float(other_grade.score), 70.00) # Score should not change
