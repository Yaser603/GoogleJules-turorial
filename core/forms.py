from django import forms
from .models import Grade, Attendance, Student, Subject

class GradeForm(forms.ModelForm):
    """Form for teachers to add or edit a student's grade for a subject."""
    student = forms.ModelChoiceField(
        queryset=Student.objects.none(),  # Dynamically set in __init__
        required=True,
        help_text="Select the student."
    )
    subject = forms.ModelChoiceField(
        queryset=Subject.objects.none(),  # Dynamically set in __init__
        required=True,
        help_text="Select the subject."
    )

    class Meta:
        model = Grade
        fields = ['student', 'subject', 'score', 'term']
        widgets = {
            'score': forms.NumberInput(attrs={'class': 'form-control', 'step': '0.01'}),
            'term': forms.TextInput(attrs={'class': 'form-control'}),
        }

    def __init__(self, *args, **kwargs):
        classroom = kwargs.pop('classroom', None)
        teacher = kwargs.pop('teacher', None)
        super().__init__(*args, **kwargs)

        if classroom:
            self.fields['student'].queryset = Student.objects.filter(current_classroom=classroom).select_related('user')
            self.fields['student'].label_from_instance = lambda obj: f"{obj.user.first_name} {obj.user.last_name}"
            self.fields['student'].widget.attrs.update({'class': 'form-control'})


        if teacher:
            self.fields['subject'].queryset = teacher.subjects_taught.all()
            self.fields['subject'].widget.attrs.update({'class': 'form-control'})

        # If editing an existing grade, the teacher might not be passed if not needed for filtering
        # but student and subject should be part of the instance
        if self.instance and self.instance.pk:
            if classroom and not self.fields['student'].queryset.filter(pk=self.instance.student.pk).exists():
                 # This case should ideally not happen if data is consistent
                self.fields['student'].queryset = (Student.objects.filter(pk=self.instance.student.pk) | self.fields['student'].queryset).distinct()

            if teacher and not self.fields['subject'].queryset.filter(pk=self.instance.subject.pk).exists():
                self.fields['subject'].queryset = (Subject.objects.filter(pk=self.instance.subject.pk) | self.fields['subject'].queryset).distinct()


class AttendanceForm(forms.ModelForm):
    student = forms.ModelChoiceField(queryset=Student.objects.none(), required=True)
    subject = forms.ModelChoiceField(queryset=Subject.objects.none(), required=True, help_text="Subject for which attendance is being recorded.")

    class Meta:
        model = Attendance
        fields = ['student', 'date', 'status', 'subject', 'remark']
        widgets = {
            'date': forms.DateInput(attrs={'class': 'form-control', 'type': 'date'}),
            'status': forms.Select(attrs={'class': 'form-control'}),
            'remark': forms.Textarea(attrs={'class': 'form-control', 'rows': 3}),
        }

    def __init__(self, *args, **kwargs):
        classroom = kwargs.pop('classroom', None)
        teacher = kwargs.pop('teacher', None) # Teacher object
        super().__init__(*args, **kwargs)

        if classroom:
            self.fields['student'].queryset = Student.objects.filter(current_classroom=classroom).select_related('user')
            self.fields['student'].label_from_instance = lambda obj: f"{obj.user.first_name} {obj.user.last_name}"
            self.fields['student'].widget.attrs.update({'class': 'form-control'})

        if teacher:
            self.fields['subject'].queryset = teacher.subjects_taught.all()
            self.fields['subject'].widget.attrs.update({'class': 'form-control'})

        # Handle instance case for editing
        if self.instance and self.instance.pk:
            if classroom and not self.fields['student'].queryset.filter(pk=self.instance.student.pk).exists():
                self.fields['student'].queryset = (Student.objects.filter(pk=self.instance.student.pk) | self.fields['student'].queryset).distinct()
            if teacher and self.instance.subject and not self.fields['subject'].queryset.filter(pk=self.instance.subject.pk).exists():
                 self.fields['subject'].queryset = (Subject.objects.filter(pk=self.instance.subject.pk) | self.fields['subject'].queryset).distinct()
            elif teacher and not self.instance.subject : # if subject is null on instance
                 pass # keep teacher's subjects

class BatchAttendanceForm(forms.Form):
    """
    Form for teachers to record attendance for all students in a classroom
    for a specific date and subject.
    Student-specific fields (status, remark) are added dynamically.
    """
    date = forms.DateField(
        widget=forms.DateInput(attrs={'class': 'form-control', 'type': 'date'}),
        help_text="Date of the attendance."
    )
    subject = forms.ModelChoiceField(
        queryset=Subject.objects.none(),  # Dynamically set in __init__
        required=True,
        widget=forms.Select(attrs={'class': 'form-control'}),
        help_text="Subject for which attendance is being recorded."
    )

    def __init__(self, *args, **kwargs):
        teacher = kwargs.pop('teacher', None)
        super().__init__(*args, **kwargs)
        if teacher:
            self.fields['subject'].queryset = teacher.subjects_taught.all()

    def add_student_fields(self, students):
        self.student_fields_for_template = [] # For easier rendering in template
        for student in students:
            status_field_name = f'student_{student.pk}'
            remark_field_name = f'remark_{student.pk}'

            self.fields[status_field_name] = forms.ChoiceField(
                choices=Attendance.STATUS_CHOICES,
                required=True,
                widget=forms.RadioSelect(attrs={'class': 'form-check-input'}),
                label=f"{student.user.first_name} {student.user.last_name}" # Label for admin/debug, not directly in this template
            )
            self.fields[remark_field_name] = forms.CharField(
                required=False,
                widget=forms.TextInput(attrs={'class': 'form-control form-control-sm', 'placeholder': 'Optional remark'})
            )
            # Storing BoundField objects for direct rendering in template
            self.student_fields_for_template.append({
                'name': student.user.get_full_name(),
                'pk': student.pk,
                'status_bound_field': self[status_field_name], # This is a BoundField
                'remark_bound_field': self[remark_field_name], # This is a BoundField
            })
