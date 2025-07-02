from django.test import TestCase
from django.urls import reverse
from django.contrib.auth import get_user_model
from .models import Classroom, Student, Teacher, Subject, Grade, Attendance

User = get_user_model()

class UserModelTests(TestCase):

    def test_create_user_with_roles(self):
        """Test creating users with different roles."""
        user_student = User.objects.create_user(username='teststudent', password='password123', role='student', email='student@example.com')
        user_teacher = User.objects.create_user(username='testteacher', password='password123', role='teacher', email='teacher@example.com')
        user_admin = User.objects.create_user(username='testadmin', password='password123', role='admin', is_staff=True, email='admin@example.com')
        user_parent = User.objects.create_user(username='testparent', password='password123', role='parent', email='parent@example.com')

        self.assertEqual(user_student.role, 'student')
        self.assertEqual(user_teacher.role, 'teacher')
        self.assertEqual(user_admin.role, 'admin')
        self.assertEqual(user_parent.role, 'parent')
        self.assertTrue(user_admin.is_staff)

    def test_create_superuser(self):
        """Test creating a superuser."""
        admin_user = User.objects.create_superuser(username='superadmin', password='password123', email='super@example.com', role='admin')
        self.assertTrue(admin_user.is_superuser)
        self.assertTrue(admin_user.is_staff)
        self.assertEqual(admin_user.role, 'admin')

class ClassroomModelTests(TestCase):
    def setUp(self):
        self.teacher_user = User.objects.create_user(username='teacherclassroom', password='password123', role='teacher', first_name="Class", last_name="Teacher")
        # self.teacher_profile = Teacher.objects.create(user=self.teacher_user, specialization="Math") # Profile created via signal or manually if needed for other tests
        self.classroom = Classroom.objects.create(name="Grade 5A", academic_year="2023-2024", teacher=self.teacher_user) # Assign User instance

    def test_classroom_creation(self):
        self.assertEqual(self.classroom.name, "Grade 5A")
        self.assertEqual(self.classroom.teacher.get_full_name(), "Class Teacher") # Access full_name from User model directly
        self.assertEqual(str(self.classroom), "Grade 5A (2023-2024)")

class StudentModelTests(TestCase):
    def setUp(self):
        self.student_user = User.objects.create_user(username='studenttest', password='password123', role='student', first_name="John", last_name="Doe")
        self.classroom = Classroom.objects.create(name="Grade 10B", academic_year="2023-2024")
        self.student_profile = Student.objects.create(user=self.student_user, date_of_birth="2005-05-10", current_classroom=self.classroom)

        self.parent_user = User.objects.create_user(username='parenttest', password='password123', role='parent', first_name="Jane", last_name="Doe")
        self.student_profile.parent = self.parent_user
        self.student_profile.save()


    def test_student_creation_and_relations(self):
        self.assertEqual(self.student_profile.user.get_full_name(), "John Doe")
        self.assertEqual(self.student_profile.current_classroom.name, "Grade 10B")
        self.assertEqual(str(self.student_profile), "John Doe")
        self.assertEqual(self.student_profile.parent, self.parent_user)
        self.assertTrue(self.parent_user.children.filter(pk=self.student_profile.pk).exists())


class SubjectModelTests(TestCase):
    def test_subject_creation(self):
        subject = Subject.objects.create(name="Mathematics", credits=4)
        self.assertEqual(subject.name, "Mathematics")
        self.assertEqual(subject.credits, 4)
        self.assertEqual(str(subject), "Mathematics")

class TeacherModelTests(TestCase):
    def setUp(self):
        self.teacher_user = User.objects.create_user(username='teachertest', password='password123', role='teacher', first_name="Alice", last_name="Smith")
        self.teacher_profile = Teacher.objects.create(user=self.teacher_user, specialization="Physics")
        self.math_subject = Subject.objects.create(name="Math")
        self.physics_subject = Subject.objects.create(name="Physics")
        self.teacher_profile.subjects_taught.add(self.math_subject, self.physics_subject)

    def test_teacher_creation_and_relations(self):
        self.assertEqual(self.teacher_profile.user.get_full_name(), "Alice Smith")
        self.assertEqual(self.teacher_profile.specialization, "Physics")
        self.assertEqual(str(self.teacher_profile), "Alice Smith")
        self.assertEqual(self.teacher_profile.subjects_taught.count(), 2)
        self.assertTrue(self.teacher_profile.subjects_taught.filter(name="Math").exists())

class GradeModelTests(TestCase):
    def setUp(self):
        self.student_user = User.objects.create_user(username='studentgrade', password='password123', role='student', first_name="Bob", last_name="Brown")
        self.student_profile = Student.objects.create(user=self.student_user, date_of_birth="2006-01-15")

        self.teacher_user = User.objects.create_user(username='teachergrade', password='password123', role='teacher')
        self.teacher_profile = Teacher.objects.create(user=self.teacher_user)

        self.subject = Subject.objects.create(name="History")

        self.grade = Grade.objects.create(
            student=self.student_profile,
            subject=self.subject,
            score="85.50",
            term="Midterm",
            teacher=self.teacher_profile
        )

    def test_grade_creation(self):
        self.assertEqual(self.grade.student.user.get_full_name(), "Bob Brown")
        self.assertEqual(self.grade.subject.name, "History")
        self.assertEqual(float(self.grade.score), 85.50)
        self.assertEqual(self.grade.term, "Midterm")
        self.assertEqual(self.grade.teacher, self.teacher_profile)
        self.assertEqual(str(self.grade), "Bob Brown - History: 85.50 (Midterm)")

    def test_grade_unique_together(self):
        """Test uniqueness constraint for student, subject, term."""
        with self.assertRaises(Exception): # Django raises IntegrityError for unique constraints
            Grade.objects.create(
                student=self.student_profile,
                subject=self.subject,
                score="90.00",
                term="Midterm", # Same student, subject, term
                teacher=self.teacher_profile
            )

class AttendanceModelTests(TestCase):
    def setUp(self):
        self.student_user = User.objects.create_user(username='studentatt', password='password123', role='student', first_name="Charlie", last_name="Davis")
        self.student_profile = Student.objects.create(user=self.student_user, date_of_birth="2007-03-20")
        self.subject = Subject.objects.create(name="Science")
        self.attendance = Attendance.objects.create(
            student=self.student_profile,
            date="2024-01-10",
            status="present",
            subject=self.subject
        )

    def test_attendance_creation(self):
        self.assertEqual(self.attendance.student.user.get_full_name(), "Charlie Davis")
        self.assertEqual(self.attendance.subject.name, "Science")
        self.assertEqual(self.attendance.status, "present")
        self.assertEqual(str(self.attendance), "Charlie Davis - 2024-01-10 (Science): Present")

    def test_attendance_unique_together(self):
        """Test uniqueness constraint for student, date, subject."""
        with self.assertRaises(Exception): # Django raises IntegrityError
            Attendance.objects.create(
                student=self.student_profile,
                date="2024-01-10", # Same date
                status="absent",
                subject=self.subject # Same subject
            )

# More tests for forms and views will be added in subsequent steps.
# For views, it's good practice to create separate User instances for login tests.
# Example: self.client.login(username='testteacher', password='password123')
# And then test view access and context.
# Remember to test edge cases and permissions.
