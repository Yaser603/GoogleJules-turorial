from django.test import TestCase
from django.contrib.auth import get_user_model
from .models import Student, Teacher, Classroom, Subject, Grade, Attendance
from .forms import GradeForm, BatchAttendanceForm

User = get_user_model()

class GradeFormTests(TestCase):
    def setUp(self):
        self.teacher_user = User.objects.create_user(username='formteacher', password='password', role='teacher', first_name="Form", last_name="Teacher")
        self.teacher_profile = Teacher.objects.create(user=self.teacher_user)

        self.student_user = User.objects.create_user(username='formstudent', password='password', role='student', first_name="Form", last_name="Student")
        self.classroom = Classroom.objects.create(name="Class Test", academic_year="2023-24", teacher=self.teacher_user)
        self.student_profile = Student.objects.create(user=self.student_user, date_of_birth="2008-08-08", current_classroom=self.classroom)

        self.subject1 = Subject.objects.create(name="Test Subject 1")
        self.subject2 = Subject.objects.create(name="Test Subject 2")
        self.teacher_profile.subjects_taught.add(self.subject1, self.subject2)

    def test_grade_form_valid_data(self):
        form_data = {
            'student': self.student_profile.pk,
            'subject': self.subject1.pk,
            'score': "95.5",
            'term': "Final Exam"
        }
        form = GradeForm(data=form_data, classroom=self.classroom, teacher=self.teacher_profile)
        self.assertTrue(form.is_valid(), msg=f"Form errors: {form.errors.as_json()}")

        grade = form.save(commit=False)
        grade.teacher = self.teacher_profile # Teacher is set in view usually
        grade.save()

        self.assertEqual(Grade.objects.count(), 1)
        saved_grade = Grade.objects.first()
        self.assertEqual(saved_grade.student, self.student_profile)
        self.assertEqual(saved_grade.subject, self.subject1)
        self.assertEqual(float(saved_grade.score), 95.5)
        self.assertEqual(saved_grade.teacher, self.teacher_profile)

    def test_grade_form_invalid_score(self):
        form_data = {
            'student': self.student_profile.pk,
            'subject': self.subject1.pk,
            'score': "一百分", # Invalid score (Chinese for 100 points)
            'term': "Final Exam"
        }
        form = GradeForm(data=form_data, classroom=self.classroom, teacher=self.teacher_profile)
        self.assertFalse(form.is_valid())
        self.assertIn('score', form.errors)

    def test_grade_form_missing_data(self):
        form_data = {
            'student': self.student_profile.pk,
            # Subject is missing
            'score': "90",
            'term': "Quiz 1"
        }
        form = GradeForm(data=form_data, classroom=self.classroom, teacher=self.teacher_profile)
        self.assertFalse(form.is_valid())
        self.assertIn('subject', form.errors)

    def test_grade_form_student_queryset(self):
        """Test that student queryset is limited to the classroom."""
        other_student_user = User.objects.create_user(username='otherstudent', password='password', role='student')
        Student.objects.create(user=other_student_user, date_of_birth="2009-09-09") # Not in self.classroom

        form = GradeForm(classroom=self.classroom, teacher=self.teacher_profile)
        # Student field should only contain students from self.classroom
        self.assertEqual(form.fields['student'].queryset.count(), 1)
        self.assertIn(self.student_profile, form.fields['student'].queryset)

    def test_grade_form_subject_queryset(self):
        """Test that subject queryset is limited to teacher's subjects."""
        Subject.objects.create(name="Untaught Subject") # A subject not taught by the teacher
        form = GradeForm(classroom=self.classroom, teacher=self.teacher_profile)
        # Subject field should only contain subjects taught by self.teacher_profile
        self.assertEqual(form.fields['subject'].queryset.count(), 2)
        self.assertIn(self.subject1, form.fields['subject'].queryset)
        self.assertIn(self.subject2, form.fields['subject'].queryset)


class BatchAttendanceFormTests(TestCase):
    def setUp(self):
        self.teacher_user = User.objects.create_user(username='attteacher', password='password', role='teacher')
        self.teacher_profile = Teacher.objects.create(user=self.teacher_user)

        self.classroom = Classroom.objects.create(name="Attendance Class", academic_year="2023-24", teacher=self.teacher_user)

        self.student1_user = User.objects.create_user(username='attstudent1', password='password', role='student', first_name="Att1", last_name="User1")
        self.student1 = Student.objects.create(user=self.student1_user, date_of_birth="2008-01-01", current_classroom=self.classroom)

        self.student2_user = User.objects.create_user(username='attstudent2', password='password', role='student', first_name="Att2", last_name="User2")
        self.student2 = Student.objects.create(user=self.student2_user, date_of_birth="2008-02-02", current_classroom=self.classroom)

        self.subject_att = Subject.objects.create(name="Attendance Subject")
        self.teacher_profile.subjects_taught.add(self.subject_att)

        self.students_in_class = [self.student1, self.student2]

    def test_batch_attendance_form_valid_data(self):
        form_data = {
            'date': '2024-01-15',
            'subject': self.subject_att.pk,
            f'student_{self.student1.pk}': 'present',
            f'remark_{self.student1.pk}': 'Good',
            f'student_{self.student2.pk}': 'absent',
            f'remark_{self.student2.pk}': 'Sick',
        }
        form = BatchAttendanceForm(data=form_data, teacher=self.teacher_profile)
        form.add_student_fields(self.students_in_class) # Dynamic fields need to be added

        self.assertTrue(form.is_valid(), msg=f"Form errors: {form.errors.as_json()}")
        # Further testing of saving this form would typically be done in view tests,
        # as the view handles the iteration and creation of multiple Attendance objects.

    def test_batch_attendance_form_missing_date(self):
        form_data = {
            # Date is missing
            'subject': self.subject_att.pk,
            f'student_{self.student1.pk}': 'present',
        }
        form = BatchAttendanceForm(data=form_data, teacher=self.teacher_profile)
        form.add_student_fields(self.students_in_class)
        self.assertFalse(form.is_valid())
        self.assertIn('date', form.errors)

    def test_batch_attendance_form_missing_student_status(self):
        form_data = {
            'date': '2024-01-15',
            'subject': self.subject_att.pk,
            # Status for student1 is missing
            f'student_{self.student2.pk}': 'late',
        }
        form = BatchAttendanceForm(data=form_data, teacher=self.teacher_profile)
        form.add_student_fields(self.students_in_class)
        self.assertFalse(form.is_valid())
        self.assertIn(f'student_{self.student1.pk}', form.errors)

    def test_batch_attendance_form_subject_queryset(self):
        """Test that subject queryset is limited to teacher's subjects."""
        other_subject = Subject.objects.create(name="Other Att Subject")
        form = BatchAttendanceForm(teacher=self.teacher_profile)
        form.add_student_fields(self.students_in_class)

        self.assertEqual(form.fields['subject'].queryset.count(), 1)
        self.assertIn(self.subject_att, form.fields['subject'].queryset)
        self.assertNotIn(other_subject, form.fields['subject'].queryset)
