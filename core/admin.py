from django.contrib import admin
from django.contrib.auth.admin import UserAdmin as BaseUserAdmin
from .models import User, Classroom, Student, Subject, Teacher, Grade, Attendance

# Inline admin definitions for related models to show on User admin page
class StudentInline(admin.StackedInline):
    model = Student
    can_delete = False
    verbose_name_plural = 'Student Profile'
    fk_name = 'user'
    filter_horizontal = [] # Add if Student has ManyToMany fields

class TeacherInline(admin.StackedInline):
    model = Teacher
    can_delete = False
    verbose_name_plural = 'Teacher Profile'
    fk_name = 'user'
    filter_horizontal = ['subjects_taught']


@admin.register(User)
class UserAdmin(BaseUserAdmin):
    fieldsets = BaseUserAdmin.fieldsets + (
        (None, {'fields': ('role',)}),
    )
    add_fieldsets = BaseUserAdmin.add_fieldsets + (
        (None, {'fields': ('role', 'first_name', 'last_name', 'email')}),
    )
    list_display = ('username', 'email', 'first_name', 'last_name', 'is_staff', 'role')
    list_filter = ('role', 'is_staff', 'is_superuser', 'groups')
    search_fields = ('username', 'first_name', 'last_name', 'email')
    ordering = ('username',)
    inlines = [] # Will be populated dynamically

    def get_inlines(self, request, obj=None):
        if obj:
            if obj.role == 'student':
                return [StudentInline]
            elif obj.role == 'teacher':
                return [TeacherInline]
        return []

@admin.register(Classroom)
class ClassroomAdmin(admin.ModelAdmin):
    list_display = ('name', 'academic_year', 'teacher')
    search_fields = ('name', 'academic_year', 'teacher__user__first_name', 'teacher__user__last_name')
    list_filter = ('academic_year',)

@admin.register(Student)
class StudentAdmin(admin.ModelAdmin):
    list_display = ('user_full_name', 'date_of_birth', 'current_classroom', 'parent_contact_phone', 'get_parent_username')
    search_fields = ('user__username', 'user__first_name', 'user__last_name', 'current_classroom__name', 'parent__username')
    list_filter = ('current_classroom__academic_year', 'current_classroom')
    autocomplete_fields = ['user', 'current_classroom', 'parent']
    raw_id_fields = ('parent',) # Use raw_id_fields for ForeignKey to User if dropdown is too large

    def user_full_name(self, obj):
        return f"{obj.user.first_name} {obj.user.last_name}"
    user_full_name.short_description = 'Student Name'

    def get_parent_username(self, obj):
        if obj.parent:
            return obj.parent.username
        return "-"
    get_parent_username.short_description = 'Parent Username'

# This was duplicated and caused the indentation error
# @admin.register(Subject)
#         return f"{obj.user.first_name} {obj.user.last_name}"
#     user_full_name.short_description = 'Student Name'

@admin.register(Subject)
class SubjectAdmin(admin.ModelAdmin):
    list_display = ('name', 'credits')
    search_fields = ('name',)

@admin.register(Teacher)
class TeacherAdmin(admin.ModelAdmin):
    list_display = ('user_full_name', 'specialization', 'contact_phone_display')
    search_fields = ('user__username', 'user__first_name', 'user__last_name', 'specialization')
    filter_horizontal = ('subjects_taught',)
    autocomplete_fields = ['user']


    def user_full_name(self, obj):
        return f"{obj.user.first_name} {obj.user.last_name}"
    user_full_name.short_description = 'Teacher Name'

    def contact_phone_display(self, obj):
        return obj.contact_phone if obj.contact_phone else "-"
    contact_phone_display.short_description = 'Contact Phone'


@admin.register(Grade)
class GradeAdmin(admin.ModelAdmin):
    list_display = ('student', 'subject', 'score', 'term', 'teacher', 'date_recorded')
    search_fields = ('student__user__first_name', 'student__user__last_name', 'subject__name', 'term')
    list_filter = ('term', 'subject', 'date_recorded', 'teacher')
    autocomplete_fields = ['student', 'subject', 'teacher']
    date_hierarchy = 'date_recorded'

@admin.register(Attendance)
class AttendanceAdmin(admin.ModelAdmin):
    list_display = ('student', 'date', 'status', 'subject', 'remark_summary')
    search_fields = ('student__user__first_name', 'student__user__last_name', 'subject__name', 'date')
    list_filter = ('date', 'status', 'subject')
    autocomplete_fields = ['student', 'subject']
    date_hierarchy = 'date'

    def remark_summary(self, obj):
        return (obj.remark[:50] + '...') if len(obj.remark) > 50 else obj.remark
    remark_summary.short_description = 'Remark'
