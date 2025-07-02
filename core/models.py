from django.db import models
from django.contrib.auth.models import AbstractUser

class User(AbstractUser):
    """
    Custom User model extending Django's AbstractUser.
    Adds a 'role' field to differentiate between user types in the system.
    """
    ROLE_CHOICES = (
        ('admin', 'Admin'),
        ('teacher', 'Teacher'),
        ('student', 'Student'),
        ('parent', 'Parent'),
    )
    role = models.CharField(max_length=10, choices=ROLE_CHOICES, default='student')

class Classroom(models.Model):
    """Represents a classroom in the school."""
    name = models.CharField(max_length=100, help_text="e.g., Grade 10A, Class 5B")
    academic_year = models.CharField(max_length=9, help_text="e.g., 2023-2024")
    # Main teacher responsible for the classroom
    teacher = models.ForeignKey(User, on_delete=models.SET_NULL, null=True, blank=True, limit_choices_to={'role': 'teacher'}, related_name='classrooms_taught')

    def __str__(self):
        return f"{self.name} ({self.academic_year})"

class Student(models.Model):
    """Represents a student, linked to a User account with 'student' role."""
    user = models.OneToOneField(User, on_delete=models.CASCADE, primary_key=True, limit_choices_to={'role': 'student'}, related_name='student_profile')
    date_of_birth = models.DateField()
    address = models.TextField(blank=True)
    # Parent information can be linked via another User with 'parent' role or dedicated Parent model
    # For simplicity, storing parent contact here for now.
    parent_contact_phone = models.CharField(max_length=20, blank=True)
    parent_contact_email = models.EmailField(blank=True)
    current_classroom = models.ForeignKey(Classroom, on_delete=models.SET_NULL, null=True, blank=True, related_name='students')
    # Link to a User with 'parent' role
    parent = models.ForeignKey(User, on_delete=models.SET_NULL, null=True, blank=True, related_name='children', limit_choices_to={'role': 'parent'})


    def __str__(self):
        return f"{self.user.first_name} {self.user.last_name}"

class Subject(models.Model):
    """Represents an academic subject."""
    name = models.CharField(max_length=100, unique=True) # e.g., Mathematics, Physics
    credits = models.PositiveSmallIntegerField(default=3)

    def __str__(self):
        return self.name

class Teacher(models.Model):
    """Represents a teacher, linked to a User account with 'teacher' role."""
    user = models.OneToOneField(User, on_delete=models.CASCADE, primary_key=True, limit_choices_to={'role': 'teacher'}, related_name='teacher_profile')
    specialization = models.CharField(max_length=100, blank=True)
    contact_phone = models.CharField(max_length=20, blank=True)
    subjects_taught = models.ManyToManyField(Subject, blank=True, related_name='teachers')

    def __str__(self):
        return f"{self.user.first_name} {self.user.last_name}"

class Grade(models.Model):
    """Represents a grade received by a student in a subject for a specific term."""
    student = models.ForeignKey(Student, on_delete=models.CASCADE, related_name='grades')
    subject = models.ForeignKey(Subject, on_delete=models.CASCADE, related_name='grades')
    score = models.DecimalField(max_digits=5, decimal_places=2)
    term = models.CharField(max_length=50, help_text="e.g., Midterm, Final, 1st Quarter") # Term or assessment name
    date_recorded = models.DateField(auto_now_add=True)
    teacher = models.ForeignKey(Teacher, on_delete=models.SET_NULL, null=True, blank=True, help_text="Teacher who recorded the grade")

    class Meta:
        unique_together = ('student', 'subject', 'term') # A student can have one grade per subject per term

    def __str__(self):
        return f"{self.student} - {self.subject}: {self.score} ({self.term})"

class Attendance(models.Model):
    """Represents an attendance record for a student for a specific date and subject."""
    STATUS_CHOICES = (
        ('present', 'Present'),
        ('absent', 'Absent'),
        ('late', 'Late'),
        ('excused', 'Excused'),
    )
    student = models.ForeignKey(Student, on_delete=models.CASCADE, related_name='attendances')
    date = models.DateField()
    status = models.CharField(max_length=10, choices=STATUS_CHOICES)
    subject = models.ForeignKey(Subject, on_delete=models.SET_NULL, null=True, blank=True, help_text="Attendance for a specific subject/class session")
    remark = models.TextField(blank=True)

    class Meta:
        unique_together = ('student', 'date', 'subject') # Assuming one attendance record per student per subject per day
        ordering = ['-date', 'student']

    def __str__(self):
        return f"{self.student} - {self.date} ({self.subject.name if self.subject else 'General'}): {self.get_status_display()}"
