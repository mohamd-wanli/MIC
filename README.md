# MIC | مركز المأمون الدولي

MIC is the Arabic administration system for Al-Mamoun International Center. Staff use it to register students, schedule vocational courses, collect fees, record grades and prepare certificate lists. It also contains an ICDL exam scheduling module.

The **student profile** is the main workspace. A student has one identity and can join many courses. Each enrollment has its own grade, roster position and print history. Receipts belong to a student and can optionally reference a course.

[Staff workflow](#staff-workflow) · [Receipts and reports](#receipts-and-reports) · [Certificates](#certificates) · [Local setup](#local-setup) · [Maintenance notes](#maintenance-notes)

## Staff workflow

```mermaid
flowchart TD
    D[Department and subject] --> C[Scheduled course]
    T[Teacher] --> C
    S[Find or register student] --> P[Student profile]
    C --> E[Enrollment in stucourse]
    P --> E
    P --> R[Receipt]
    E --> G[Course grade and profile PDF]
    E --> L[Assign roster page]
    L --> B[Certificate search and groups]
    R --> H[Pending handover]
    H --> F[Handed over]
    R --> A[Collections report]
    F --> U[Handover report]
```

### 1. Sign in and select the department

Open `/` and sign in with an email and password. [LoginController](app/Http/Controllers/Auth/LoginController.php) also requires the account status to be **مفعل**. The dashboard at `/home` displays student, course, teacher and subject counts, payment totals and recent activity.

Under **المستخدمون والصلاحيات**, administrators manage users and roles. Spatie permissions control menu entries and selected routes. Department membership also affects which records appear.

- [Course](app/Models/Course.php) filters courses by `dep_id` for staff with a department.
- [Student](app/Models/Student.php) includes both students registered in that department and students enrolled in one of its courses. This lets staff find students who first registered elsewhere.
- The `Admin` role bypasses both filters. These rules apply to the model queries. Raw table queries and payment reports implement their own filtering.

### 2. Set up a course under إدارة الدورات

Create a department, add its subjects, then link teachers to the subjects they teach. At `/courses/create`, choose the subject and optional teacher, enter the course number, dates, meeting days, hours and price, then save.

[CourseController](app/Http/Controllers/CourseController.php) uses the staff member's department when available and otherwise takes the selected department. It checks for an existing **course number and subject** combination. The same number can identify different subjects, so select the matching offering when searching by number. Its database key is `courses.id`.

### 3. Find or register a student under إدارة الطلاب

Search `/student` by student ID, national number, full name or parts of the name. For a new student, enter the first name, father's name and family name. Saving creates two linked records.

| Table | Contents |
| --- | --- |
| `students` | Name components, assembled full name, national number and registering department |
| `extra_student` | English names, contact details, birth information, nationality, education and notes |

Saving opens [the profile](resources/views/student/profile.blade.php) at `/student/{id}`. Staff can update details, move between students, print the registration form, enroll the student and record payments. Registration alone does not allocate an annual number.

### 4. Enroll the student

Look up the course number on the profile and select the correct subject. The browser sends the student ID and course ID to `POST /addtocourse/{id}`. [StudentController::addtocourse](app/Http/Controllers/StudentController.php) performs the following steps in one transaction.

1. Lock the course row so simultaneous enrollments wait for each other.
2. Reject a duplicate student and course pair. Reject a course if any enrollment already has a nonzero page number.
3. Read the maximum `serial_number` for this course and add one.
4. Use the current calendar year in the application timezone. [StudentYearNumberService](app/Services/StudentYearNumberService.php) locks the year's counter, checks the highest saved annual number and reuses the student's existing number or allocates the next one.
5. Insert the `stucourse` row with the serial, annual number, enrollment year and `sale` value. Return the assigned numbers to the profile.

| Identifier | Scope | Example |
| --- | --- | --- |
| `students.id` | Student record across years | Student 42 |
| `courses.coursenumber` | Course lookup, paired with a subject | Computer course 12 |
| `stucourse.serial_number` | Position within one course | 7th enrollment in course A |
| `stucourse.year_number` | One number per student per calendar year across departments | 103 in two local courses this year |
| `stucourse.enrollment_year` | Year of registration in that course | 2026, even if classes start in 2027 |
| `stucourse.page_number` | Shared roster page assigned to a course | Page 58 |

The durable annual history is in `student_year_numbers`. Unique indexes cover both student/year and year/number. Removing an enrollment leaves this history in place. A returning student gets a new allocation in a new year, which may have the same numeric value as a prior year.

### 5. Record results and print documents

Staff can update one grade from the profile or save multiple grades from the course roster. Both paths write `stucourse.coursegrade`. The grades report is at `/courses/grades-report`.

The registration form at `/student/{id}/print-profile` covers the student. The course-specific PDF at `/students/{student}/course/{course}/profile-pdf` updates `printed_at` **before** mPDF renders the document. The timestamp records a PDF request, so it cannot confirm successful physical printing.

## Receipts and reports

### Collect a payment

From the profile, choose a category (`course`, `certificate` or `other`) and a method (`cash`, `visa` or `bank`). Enter the receipt number, collection date, amount and optional discount or note. [PaymantRequest](app/Http/Requests/PaymantRequest.php) requires an amount of at least 0.01, a nonnegative discount and a collection date no later than today. A discount alone fails creation validation.

`POST /payment/store` passes through [PaymentController](app/Http/Controllers/PaymentController.php), [PaymentService](app/Services/PaymentService.php) and [PaymentRepository](app/Repositories/Eloquent/PaymentRepository.php). The payment records the signed-in user in `entered_by`. The course department takes priority, followed by the supplied department or the user's department. Print the receipt at `/payment/print/{id}`.

The balance endpoint calculates the following across all payments for the student and course, regardless of category or handover state.

```text
remaining = max(0, course price − sum(payment_value) − sum(discount))
```

For a course priced at 100,000 ل.س, a payment of 30,000 and a discount of 5,000 leave 65,000 due. The cashier collected 30,000. The discount reduces the debt without adding to collections. The enrollment field `sale` is separate from this calculation.

### Hand receipts to the cashier

In **تسليم الإيصالات** at `/payments/handover`, search pending receipts by numeric receipt range, select the rows and submit. [PaymentHandoverController](app/Http/Controllers/PaymentHandoverController.php) updates only rows where `surrendered_at` is null. It records the current time and the submitting user's ID in `surrendered_to`. The printable document uses the selected payment IDs. Handover does not create another payment.

### Choose the right report

| Question | Route | Selection rule |
| --- | --- | --- |
| What did staff collect each day? | `/payments/reports/collections` | Collection date, `collected_at` |
| What reached the cashier each day? | `/payments/reports/handovers` | Handover time, `surrendered_at` |
| What is still pending? | `/payments/reports/pending` and `/payments/cash-in-hand` | No handover timestamp, grouped by department |
| What was entered during a period? | `/reports/payments` and `/reports/payments/pdf` | Entry date, `created_at`, grouped by student and course |
| What remains due for a course? | `/financial-report` | Enrolled students with payment rows for the selected course |
| Who is enrolled, including students with no payments? | `/Students_By_Course` | Course roster |

A receipt collected Monday, entered Tuesday and handed over Wednesday appears on three different days across these reports. Use the roster alongside the financial report to find students who have made no payments.

## Certificates

The **الشهادات الحرفية** screens use roster pages, requests and groups for different purposes. The steps below describe local courses. For B's imported courses from the 2026 enrollment year onward, see [Certificate staff workflow](#certificate-staff-workflow).

1. Select courses for **دورات قيد العمل**. The `/Course_active` page reads selected course IDs from the request or the browser session. An empty selection can produce an empty list.
2. Check the roster before assigning a page. `POST /courses/assign-page-numbers` writes the number to every current enrollment and rejects a page used by another course. **A nonzero page closes normal enrollment.** The search at `/Course_complete` includes courses with any non-null page, even zero. Course end dates do not determine membership in this list.
3. Use **القوائم** at `/certifications_Report` to search certificate lists and export Excel. The eligibility flag uses `extra_student.birth_date` and requires age 15 or older. A missing date gives a negative result. [The request handler](app/Http/Controllers/certification_Report.php) checks for duplicate student/course requests but does not enforce that age flag itself.
4. Requests appear at `/certificate-requests`. Search by page or student name to enter a certificate number, input date and group. The save handler counts existing uses plus submitted entries and rejects a count above 26 for one certificate number. It stores group membership in `certificatestudent`.
5. Review groups at `/report` or export through `/group-report/export`.

Certificate edits use the enrollment ID (`stucourse.id`). Saving a certificate clears requests for that student and course only. Run the certificate group migration on both servers before opening the updated forms. Older student-wide group assignments remain visible until a group is saved separately for that enrollment. The request creation handler still looks up the first course matching the supplied course number.

## Exam days and ICDL

[ExamDayController](app/Http/Controllers/ExamDayController.php) creates an active exam day at `/Examday` and generates consecutive one-hour slots from the chosen start time. Status values are 1 for canceled, 2 for active and 3 for completed. Editing the session count adds or removes slots.

The exam tables have distinct responsibilities.

- `exam_days` holds the date, status and schedule.
- `sessions_number` holds each time slot. Creation requires an existing student because it copies the latest visible student's ID into the slot.
- `session_student` links participants to slots and holds the exam subject (`meter`) and grade. These grades are separate from course grades.

The repository contains [session management methods](app/Http/Controllers/SessionNumberController.php), but [web routes](routes/web.php) do not register that controller's participant and grading actions. Treat the full ICDL workflow as partially connected.

## Local setup

The project uses PHP 8.2+, Laravel 11, Composer, Blade, Bootstrap, JavaScript, Vite and Node.js with npm. Vue is configured in Vite. Many staff interactions use inline JavaScript in Blade. PDF support includes mPDF and Dompdf, and spreadsheet exports use Laravel Excel.

### Prepare a new development checkout

Run these commands in PowerShell from the project root. Preserve an existing environment file and application key.

```powershell
composer install
if (-not (Test-Path .env)) {
    Copy-Item .env.example .env
    php artisan key:generate
}
npm ci
npm run build
```

Create an empty local MySQL or MariaDB database and set the matching values in `.env`. The example environment defaults to SQLite, but the application uses SQL such as `CAST(... AS UNSIGNED)` and `CONCAT`, along with row locks for numbering.

```dotenv
APP_URL=http://127.0.0.1:8000
APP_TIMEZONE=Asia/Damascus
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mic_local
DB_USERNAME=mic_local
DB_PASSWORD=replace_with_local_password
```

Ensure PHP can write to `storage` and `bootstrap/cache`, including `storage/app/temp` for profile PDFs. On the new local database, run the schema and reference seeders in order.

```powershell
php artisan config:clear
php artisan migrate
php artisan db:seed --class=DepartmentSeeder
php artisan db:seed --class=PermissionTableSeeder
php artisan db:seed --class=DepartmentRoleSeeder
```

The default [DatabaseSeeder](database/seeders/DatabaseSeeder.php) only attempts to create a test user. The permission seeder synchronizes role permissions, so review it before running it against customized data.

### Create a local administrator

Run `php artisan tinker` and enter the following PHP on a new local database. The generated password is displayed once. The [User model](app/Models/User.php) hashes it when saved.

```php
$password = Illuminate\Support\Str::random(24);
$user = App\Models\User::create([
    'name' => 'Local Admin',
    'email' => 'admin@example.test',
    'password' => $password,
    'Status' => 'مفعل',
    'department_id' => null,
]);
$user->assignRole('Admin');
exit
```

Start the app with `php artisan serve` and open [the local login page](http://127.0.0.1:8000). For asset development, run `npm run dev` in another terminal. Use `php artisan route:list` to inspect registered endpoints.

**Local URL caveat.** The [profile JavaScript](resources/views/student/profile.blade.php) mixes root-relative URLs with `/mic/public/` for course lookup, enrollment and payment deletion. Those prefixed requests can return 404 under Artisan's default server. Use a local web server that routes both prefixes to Laravel's public entry point, or replace hardcoded URLs with generated route URLs when adapting the deployment. Changing `APP_URL` alone does not rewrite literal JavaScript paths.

## Annual register for two buildings

Both servers pull the same branch. Building A owns the official annual sequence. B continues to assign local numbers. The system assumes separate student populations and stable local student IDs. If a person ever attends both buildings, the register counts them twice. Never reuse B's student IDs for other people.

### First deployment

1. Back up both databases and pause registrations during the upgrade. Deploy the same commit including the three 2026-12-27 migrations and the 2026-12-28 import migration. Run `git pull` on both servers after the changes reach main.
2. Generate **one** exchange key on a trusted machine with `php -r "echo base64_encode(random_bytes(32)), PHP_EOL;"`. Put the same output in each server's local `.env`. Keep the independent Laravel `APP_KEY` values intact. Never commit the exchange secret.
3. Set the following values locally. Use the same enrollment timezone on both servers. Leave `MIC_BRANCH` blank to hide the register. Both servers still require the migrations for enrollment.

| Setting | Building A | Building B |
| --- | --- | --- |
| `MIC_BRANCH` | `A` | `B` |
| `MIC_EXCHANGE_KEY` | generated Base64 key | same Base64 key |
| `APP_TIMEZONE` | `Asia/Damascus` | `Asia/Damascus` |

4. Run these commands on each server, substituting the actual year. The final command only previews historical records.

```sh
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan migrate --force
php artisan mic:reconcile 2026
```

5. **For a fresh start, skip `--apply`.** Old enrollments with null, blank or zero yearly numbers remain outside the register and do not block file exchange. A warning means older enrollments already have numbers without a recorded enrollment year. Review these before proceeding. Only to include historical enrollments, review the preview and run `php artisan mic:reconcile 2026 --apply`. This preserves existing positive numbers, assigns numbers to previously unnumbered students and stops on conflicts. It falls back to the enrollment creation date when the year is missing. Refresh the configuration cache if used.
6. Subsequent code pulls preserve settings in the untracked local `.env`. Apply pending migrations and refresh any cached routes, views and configuration after deployment. No scheduled task or permanent connection is required.

### Certificate staff workflow

Open **السجل السنوي للطلاب** at `/annual-registry` with the `Admin` or `شهادات` role. Both roles can view all departments for this register.

1. In B, select a registration year and download the encrypted `.mic` file. Every export includes all registered students for that year with their local ID and full name. Through 2025 this is the complete file. Starting in 2026 it also contains active course enrollments, grades, course and teacher details, and the identity fields needed for printing, including national number, birth information and mobile. Transfer these files only to authorized certificate staff. Payments, local annual numbers, ID photos and certificate requests stay in B.
2. Transfer the file to A, select the same year, upload and preview. Verify any name changes against the latest B records. Old snapshots can contain outdated names. Only approve name corrections for the same person. Previews expire after 15 minutes and need a persistent Laravel cache. Maximum file size is 10 MiB, subject to PHP and web server upload limits.
3. Confirm to assign the next available numbers. Repeated imports use the same B student ID and year. Students absent from later files remain registered. The annual count includes everyone assigned a number, including students who subsequently withdrew.
4. Review the combined list and Excel download on A. The local B report covers B only. The history shows the latest 20 confirmed imports for the year.

For example, after A assigns 1–10, importing ten new B students assigns 11–20. Reimporting those students consumes no numbers. A's next local registration gets 21. A delayed December file still belongs to the year selected at export.

[AnnualExchange](app/Services/AnnualExchange.php) stores imported rows separately in `annual_imports` and records batches in `annual_import_batches`. A's local rows remain in `student_year_numbers`. Both writers use [the same locked counter](app/Services/StudentYearNumberService.php).

#### Print B's course lists in A

Back up each database before updating both servers to the same commit. Run `php artisan migrate --force`, `php artisan route:clear` and `php artisan view:clear` on each server. Keep each server's existing branch and exchange key. Use a fresh export from the upgraded B server for 2026 and later. Older 2026 files still import student IDs and names only. A fresh export adds course details while preserving official numbers already assigned by A. B retains its local 2026 certificate screens during the trial. A takes over exclusively for registrations from 2027. No historical reconciliation is required for this feature.

1. After confirming the import in A, open **دورات المبنى B والشهادات** at `/branch-courses`. Choose the enrollment year and check the last import time. Use **قيد العمل · دون صفحة** to see courses awaiting a page. Expand the roster to check the official annual numbers.
2. Assign a positive page number. A checks both buildings for conflicts. Each imported course is tracked by B's course ID and registration year. If registrations span two years, review the two yearly rosters separately.
3. Choose **القوائم والطباعة** or search by page in **القوائم**. Check **اسم الفرع في الطباعة** before printing. The default comes from the existing course-name rules. The header uses the page number and the last column uses A's official annual number. **Excel (الصفحة الحالية)** exports one page. **تصدير Excel** includes assigned pages up to that number across both buildings.
4. Choose **إدخال الشهادات والمجموعات**. Enter and save values for each enrollment. Search certificates by name or number, or open **تقرير المجموعات** to print or export a group covering both buildings. The limit of 26 uses per certificate number applies across both buildings, including retained B certificates on withdrawn records.
5. After corrections, new enrollments or withdrawals, export the affected year again from B and confirm the newer file in A even when the new-student count is zero. Review withdrawals before confirming. Withdrawn rows disappear from active lists while A keeps their annual and certificate data. A rejects repeated and older file revisions. Recheck a previously printed page whenever B edits that roster.

[CertificateSnapshot](app/Services/CertificateSnapshot.php) keeps B's data in `branch_students`, `branch_courses` and `branch_enrollments`. Each enrollment refers to the official number in `annual_imports`. A's pages, certificates, input dates and groups survive imports. Student, course and enrollment IDs in B must remain stable. The annual-only test deletion command refuses imports with certificate history.

The exchange runs from B to A only. Assigning a page in A cannot lock enrollment in B. B staff should finish the roster before export and notify A about later changes. A's standard student profiles and financial screens continue to cover A's local records. The latest imported course details are available to certificate staff offline in A.

## Maintenance notes

| Area | Behavior to account for |
| --- | --- |
| Annual numbering | The December 2026 migrations add counters, annual history and a nullable enrollment year. They do not populate older enrollments. Reconcile historical numbers before allocating new ones on an existing database. |
| Course serials | The migration defines `serial_number` as a string. The enrollment query uses SQL `MAX` directly, so text ordering can place 9 above 10 and cause a repeated serial. |
| Transfers | `StudentController::transferStudent` detaches the old enrollment and attaches a new one using the original enrollment year and shared numbering service. It resets `sale`, omits the serial, and moves only the first matching legacy invoice. Payment rows stay on the original course. |
| Enrollment removal | `deleteStudentFromCourse` checks legacy `invoices`. When a note is required, the update applies to all invoices for the course. Removing the enrollment does not reconcile `payments`. |
| Certificate exports | قوائم displays `stucourse.year_number` on screen, in print and in Excel. The legacy `general_number` column is preserved. |
| Access control | Authentication and permission middleware vary by route. Check [routes](routes/web.php), [sidebar visibility](resources/views/layouts/sidebar.blade.php), model scopes and controller queries together when changing access. |

This guide describes the source in the working tree. The setup commands and workflows have not been exercised against a running installation.

