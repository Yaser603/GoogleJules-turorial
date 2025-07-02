# School Management System (سیستم مدیریت مکتب)

This is a Django-based web application for managing various aspects of a school, including students, teachers, classes, grades, and attendance.

[日本語](README_ja.md) - *Note: The original README_ja.md might be outdated or not relevant to this Django project.*

## Features (Implemented)

*   **User Roles:** Admin, Teacher, Student, Parent.
*   **Admin Dashboard (Custom):** Overview of system statistics (total students, teachers, classes, subjects, average grades, user role distribution) and quick links to Django admin sections.
*   **Django Admin Panel:** Full CRUD (Create, Read, Update, Delete) capabilities for all core models.
*   **Teacher Dashboard:**
    *   View assigned classrooms and subjects.
    *   View student list per classroom (with search and pagination).
    *   Record and edit grades for students.
    *   View recorded grades for students within their classroom.
    *   Record batch attendance for a classroom.
    *   View attendance history for students within their classroom.
*   **Student Dashboard:**
    *   View personal classroom information.
    *   View personal grades.
    *   View personal attendance history.
*   **Parent Dashboard:**
    *   View academic progress (grades) and attendance for linked child/children.
*   **Authentication:** User login and logout.
*   **Basic UI:** Using Bootstrap for a responsive, clean interface.
*   **Unit Tests:** For models, forms, and views covering core functionalities.

## Getting Started

These instructions will get you a copy of the project up and running on your local machine for development and testing purposes.

### Prerequisites

*   Python (3.8+ recommended)
*   pip (Python package installer)
*   PostgreSQL (Optional, can use SQLite for development which is the default)

### Installation

1.  **Clone the repository (or download the source code):**
    ```bash
    # If you have cloned this repository:
    # cd [project-directory]
    # Otherwise, ensure these files are in your project directory.
    ```

2.  **Create and activate a virtual environment (recommended):**
    ```bash
    python -m venv venv
    # On Windows:
    # venv\\Scripts\\activate
    # On macOS/Linux:
    # source venv/bin/activate
    ```

3.  **Install dependencies:**
    ```bash
    pip install -r requirements.txt
    ```

4.  **Database Setup:**
    *   The project is configured to use **SQLite** by default. The database file (`db.sqlite3`) will be created automatically in the project root when you run migrations.
    *   **If you prefer to use PostgreSQL:**
        1.  Ensure PostgreSQL is installed and running.
        2.  Create a PostgreSQL database (e.g., `school_management_db`) and a user (e.g., `school_user` with a password).
        3.  Grant necessary privileges to the user on the database.
        4.  Update the `DATABASES` setting in `school_management/settings.py` with your PostgreSQL credentials. Example:
            ```python
            DATABASES = {
                'default': {
                    'ENGINE': 'django.db.backends.postgresql',
                    'NAME': 'school_management_db',
                    'USER': 'school_user',
                    'PASSWORD': 'password',
                    'HOST': 'localhost',
                    'PORT': '5432',
                }
            }
            ```
            Remember to install `psycopg2-binary` if you switch (it's already in `requirements.txt`).

5.  **Apply database migrations:**
    This command creates the necessary tables in your database based on the models defined in `core/models.py`.
    ```bash
    python manage.py migrate
    ```

6.  **Create a superuser (admin account):**
    This user will have full access to the Django admin panel and the custom admin dashboard.
    ```bash
    python manage.py createsuperuser
    ```
    Follow the prompts to set a username (e.g., `admin`), email (optional), and password.
    *   After creating the superuser, it's recommended to log into the Django admin panel (`/admin/`) and edit this user profile to set their **Role** to 'Admin' to ensure full access to custom admin dashboard features if they rely on this role.

7.  **Run the development server:**
    ```bash
    python manage.py runserver
    ```
    The application will be accessible at `http://127.0.0.1:8000/`.

### Accessing Different Dashboards

*   **Login Page:** `http://127.0.0.1:8000/login/`
*   **Home Page (after login):** `http://127.0.0.1:8000/`
*   **Admin Dashboards:**
    *   Custom Admin Dashboard: `http://127.0.0.1:8000/admin-dashboard/`
    *   Django Admin Panel: `http://127.0.0.1:8000/admin/`
    (Login with the superuser created above, or another staff user designated with the 'admin' role).
*   **Teacher Dashboard:** `http://127.0.0.1:8000/teacher/dashboard/` (after logging in as a teacher).
*   **Student Dashboard:** `http://127.0.0.1:8000/student/dashboard/` (after logging in as a student).
*   **Parent Dashboard:** `http://127.0.0.1:8000/parent/dashboard/` (after logging in as a parent).

### Creating Users with Specific Roles (via Django Admin Panel)

1.  Navigate to `http://127.0.0.1:8000/admin/`.
2.  Go to the "Users" section (`/admin/core/user/`).
3.  Click "Add user".
4.  Provide username, password, and set the **Role** field accordingly.
5.  **For Teachers:**
    *   After creating the User with role 'teacher', go to "Teacher profiles" (`/admin/core/teacher/add/`).
    *   Click "Add teacher profile".
    *   Select the User you just created.
    *   Add specialization and subjects taught as needed.
6.  **For Students:**
    *   After creating the User with role 'student', go to "Student profiles" (`/admin/core/student/add/`).
    *   Click "Add student profile".
    *   Select the User you just created.
    *   Fill in date of birth, assign to a `Current classroom`, and optionally link to a `Parent` (User with 'parent' role).
7.  **For Parents:**
    *   Create a User with role 'parent'. No separate profile model is needed for parents in the current setup; they are linked directly from the Student model.

### Running Tests
To run the unit tests:
```bash
python manage.py test core
# Or for specific test files:
# python manage.py test core.test_models
# python manage.py test core.test_forms
# python manage.py test core.test_views
```

This project provides a foundational system for school management. It can be extended with more features like event management, library systems, detailed reporting, etc.
