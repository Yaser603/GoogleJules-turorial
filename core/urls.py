from django.urls import path
from . import views

app_name = 'core'

urlpatterns = [
    path('', views.home, name='home'),

    # Teacher specific URLs
    path('teacher/dashboard/', views.teacher_dashboard, name='teacher_dashboard'),
    path('teacher/classroom/<int:classroom_id>/', views.classroom_detail_teacher_view, name='classroom_detail_teacher'),
    path('teacher/classroom/<int:classroom_id>/student/<int:student_id>/add_grade/', views.add_grade, name='add_grade'),
    path('teacher/grade/<int:grade_id>/edit/', views.edit_grade, name='edit_grade'),
    path('teacher/classroom/<int:classroom_id>/record_attendance/', views.record_batch_attendance, name='record_batch_attendance'),

    # Student specific URLs
    path('student/dashboard/', views.student_dashboard, name='student_dashboard'),

    # Admin specific URLs
    # It's better to put custom admin views under a distinct path if Django's admin is also at /admin/
    # For example, /school-admin/dashboard/ or similar to avoid conflicts or confusion.
    # However, for this test, let's assume the current path is intended.
    path('admin-dashboard/', views.admin_custom_dashboard, name='admin_custom_dashboard'), # Changed path slightly

    # Parent specific URLs
    path('parent/dashboard/', views.parent_dashboard, name='parent_dashboard'),
]
