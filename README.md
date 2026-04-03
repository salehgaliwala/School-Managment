# School Management System

A comprehensive, production-grade School Management System built with **Laravel**. This application follows a robust **Service-Repository** architecture, ensuring maintainability, scalability, and clean separation of concerns.

## 🚀 Features

### 📅 Academic Module
- **Academic Years & Semesters**: Manage school terms and cycles.
- **Classes & Sections**: Organize school structure with multiple sections per class.
- **Subject Management**: Define subjects, assign credits, and link them to specific classes and teachers.

### 👥 Personnel Management
- **Student Information System (SIS)**:
    - Detailed profiling, admission numbers, and guardian management.
    - Track class history and maintain student documentation.
- **Staff Management**:
    - Profiles for teachers and administrative staff.
    - Track qualifications, designations, and joining details.

### ✅ Attendance & Performance
- **Dual Attendance Tracking**: Daily attendance modules for both students and staff.
- **Examination System**: Define exam types, schedule dates, and manage seating or timing.
- **Grading System**: Customizable grading scales (e.g., A, B, C).
- **Report Cards**: Automated generation of student performance reports.

### 💰 Financial Management
- **Fee Management**: 
    - Create fee categories (Tuition, Transport, etc.).
    - Build fee structures mapped to specific classes and academic years.
- **Student Invoicing**: Batch generate secure invoices and track individual student balances.
- **Payment Processing**: Record partial or full payments via multiple methods (Cash, Transfer).
- **Expense Tracking**: Monitor institutional spending with categorized expense records.

### 📑 Payroll System
- **Staff Salary Structure**: Maintain base salaries and configuration.
- **Monthly Payroll Generation**: Calculate and generate payroll for all staff with one click.
- **Professional Payslips**: Generate detailed breakdowns of basic pay, allowances, and deductions.

## 🛠️ Technology Stack
- **Framework**: Laravel 10/11
- **Architecture**: Service-Repository Pattern
- **Database**: MySQL with UUIDs for all primary keys (Security & Decentralization)
- **Frontend**: Clean Blade Templates with Tailwind CSS
- **Authentication**: Laravel Breeze (Secure Session-based Auth)

## 🔧 Installation

1.  **Clone the repository**:
    ```bash
    git clone [repository-url]
    cd school-managment
    ```

2.  **Environment Setup**:
    ```bash
    cp .env.example .env
    # Configure your database details in .env
    ```

3.  **Install Dependencies**:
    ```bash
    composer install
    npm install
    ```

4.  **Database & Security**:
    ```bash
    php artisan key:generate
    php artisan migrate
    ```

5.  **Run Locally**:
    ```bash
    php artisan serve
    npm run dev
    ```

## 🔐 Security
- Uses **UUIDs** for all identifiers to prevent enumeration attacks.
- Robust **Middleware**-based access control.
- Input validation and secure database operations via Eloquent.

---
*Built for excellence in educational administration.*
