<?php

namespace Tests\Feature;

use App\Exports\CertificationExport;
use App\Http\Controllers\BranchCertificateController;
use App\Http\Controllers\CourseController;
use App\Models\User;
use App\Services\AnnualExchange;
use App\Services\BranchCertificates;
use App\Services\CertificateSnapshot;
use App\Services\StudentYearNumberService;
use Illuminate\Encryption\Encrypter;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class BranchCertificatesTest extends TestCase
{
    private function useBuilding(string $branch): void
    {
        config(['registry.branch' => $branch]);
        DB::setDefaultConnection('test_'.$branch);
        Schema::clearResolvedInstance('db.schema');
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(now()->setDate(2027, 5, 1));
        config(['registry.key' => base64_encode(random_bytes(32))]);
        $this->actingAs((new User)->forceFill(['id' => 1])
            ->setRelation('roles', collect([new Role(['name' => 'شهادات'])])));
        foreach (['A', 'B'] as $branch) {
            config(['database.connections.test_'.$branch => [
                'driver' => 'sqlite', 'database' => ':memory:', 'foreign_key_constraints' => true,
            ]]);
            $this->useBuilding($branch);
            DB::unprepared('
                CREATE TABLE permissions (id INTEGER PRIMARY KEY, name, guard_name);
                CREATE TABLE students (id INTEGER PRIMARY KEY, fullname, firstname, lastname, fathername, national_number);
                CREATE TABLE extra_student (student_id, mothername, date_of_birth, birth_date, nationality, mobile, deleted_at);
                CREATE TABLE courses (id INTEGER PRIMARY KEY, coursenumber, subject_id, department_id, dep_id, teacher_id,
                    teacher_name, days_of_course, start_date, end_date, start_hour, end_hour);
                CREATE TABLE subjects (id INTEGER PRIMARY KEY, name);
                CREATE TABLE teachers (id INTEGER PRIMARY KEY, name, lastname);
                CREATE TABLE departments (id INTEGER PRIMARY KEY, name);
                CREATE TABLE stucourse (id INTEGER PRIMARY KEY, student_id INTEGER, course_id INTEGER, enrollment_year INTEGER,
                    year_number INTEGER, page_number INTEGER, certificate_number INTEGER, serial_number, coursegrade, input_date, deleted_at, created_at);
                CREATE TABLE certificatestudent (student_id, enrollment_id, group_number);
                CREATE TABLE certificate_requests (id, student_id, course_id);
            ');
            foreach (['2026_12_27_120000', '2026_12_27_125510', '2026_12_28_000000', '2026_12_30_000000'] as $prefix) {
                (require glob(database_path("migrations/{$prefix}_*.php"))[0])->up();
            }
            DB::table('students')->insert(['id' => 1, 'fullname' => "Sample $branch", 'firstname' => 'Sample',
                'lastname' => $branch, 'national_number' => '000010']);
            DB::table('extra_student')->insert(['student_id' => 1, 'birth_date' => '2001-02-01']);
            DB::table('subjects')->insert(['id' => 1, 'name' => "Course $branch"]);
            DB::table('courses')->insert(['id' => 1, 'subject_id' => 1, 'coursenumber' => '100', 'end_date' => '2027-04-15']);
            DB::transaction(fn () => app(StudentYearNumberService::class)->getOrCreate(1, 2027));
            DB::table('stucourse')->insert(['id' => 1, 'student_id' => 1, 'course_id' => 1, 'enrollment_year' => 2027,
                'year_number' => 1, 'page_number' => $branch === 'A' ? 8 : null]);
        }
    }

    public function test_official_numbers_and_certificate_fields_survive_reimport(): void
    {
        $exchange = app(AnnualExchange::class);
        $controller = app(CourseController::class);
        $file = $exchange->export(2027);
        $this->useBuilding('A');
        $this->assertSame(1, $exchange->import(2027, $file, 1, []));
        $courses = app(BranchCertificateController::class)->index(Request::create('/branch-courses'));
        $this->assertSame(1, $courses['courses']->total());
        $this->assertSame(2, $courses['rosters']->first()->first()->year_number);
        $assign = fn ($page) => $controller->assignPageNumbers(Request::create('/', 'POST',
            ['branch' => 'B', 'course_id' => 1, 'page_number' => $page]));
        $assign(8);
        $this->assertNull(DB::table('branch_courses')->value('page_number'));
        $assign(9);
        $page = Request::create('/', 'GET', ['page_number' => 9]);
        $this->assertTrue($controller->searchStudents($page)['remote']);
        $controller->saveCertificateData(Request::create('/', 'POST', [
            'branch' => 'B', 'page_number' => 9, 'certificate_number' => [1 => 35],
            'group_number' => [1 => 7], 'input_date' => [1 => 101],
        ]));
        $this->assertNull(DB::table('stucourse')->value('certificate_number'));
        $this->assertSame(8, DB::table('stucourse')->value('page_number'));

        $this->useBuilding('B');
        DB::table('stucourse')->update(['coursegrade' => 'Excellent']);
        DB::table('courses')->insert(['id' => 2, 'subject_id' => 1, 'coursenumber' => '101']);
        DB::table('stucourse')->insert(['id' => 2, 'student_id' => 1, 'course_id' => 2, 'enrollment_year' => 2027, 'year_number' => 1]);
        $updated = $exchange->export(2027);
        $this->useBuilding('A');
        $this->assertSame(0, $exchange->import(2027, $updated, 1, []));
        $this->assertSame(2, DB::table('branch_enrollments')->count());
        $rows = BranchCertificates::report($page);
        $this->assertCount(1, $rows);
        $row = $rows->first();
        $this->assertSame(['Course B', 2, 9, 35, 7, 101, 'Excellent', '000010'],
            [$row->course_name, $row->year_number, $row->page_number, $row->certificate_number,
                $row->group_number, $row->input_date, $row->coursegrade, $row->national_number]);
        $this->assertSame([1, 2], BranchCertificates::report($page, true)->pluck('year_number')->all());
        $this->assertSame(2, (new CertificationExport($rows))->array()[1][13]);
        $this->assertSame('Sample B', BranchCertificates::group(7)->sole()->fullname);
        $this->withoutExceptionHandling();
        $this->get('/branch-courses')->assertOk()->assertSee('Course B')->assertSee('Sample B');
        $this->get('/students/search?page_number=9')->assertOk()->assertSee('Sample B')->assertDontSee('Sample A');
        $this->post('/search_certification', ['page_number' => 9])->assertOk()
            ->assertSee('Sample B')->assertSee('student.year_number')->assertDontSee('Sample A');
        $this->get('/report?group_number=7')->assertOk()->assertSee('Sample B');
        $this->get('/courses/search/0?certificate_number=35')->assertOk()->assertSee('Course B');
        $this->get('/students/search-by-name?student_name=Sample')->assertOk()->assertSee('Course B');
        $this->get('/certifications/export-excel-page?page_number=9')->assertDownload('certification_page_9.xlsx');
        $this->get('/report/certifications/export-excel?page_number=9')->assertDownload('certification_report.xlsx');
        $this->get('/group-report/export?group_number=7')->assertDownload();
        $this->assertSame('Sample B', $controller->searchPage(Request::create('/', 'GET',
            ['certificate_number' => 35]), 0)['results']->sole()->fullname);
        $this->assertNull(DB::table('branch_enrollments')->where('source_id', 2)->value('certificate_number'));
        $this->expectException(ValidationException::class);
        $exchange->import(2027, $file, 1, []);
    }

    public function test_withdrawal_requires_review_and_keeps_number(): void
    {
        $exchange = app(AnnualExchange::class);
        $first = $exchange->export(2027);
        DB::table('stucourse')->update(['deleted_at' => now()]);
        $second = $exchange->export(2027);
        $this->useBuilding('A');
        $exchange->import(2027, $first, 1, []);
        $review = app(CertificateSnapshot::class)->inspect($exchange->read($second, 2027));
        $this->assertCount(1, $review['removed']);
        try {
            $exchange->import(2027, $second, 1, []);
            $this->fail('Withdrawal accepted without review');
        } catch (ValidationException $e) {
            $this->assertCount(1, BranchCertificates::query()->get());
        }
        $exchange->import(2027, $second, 1, [], $review['removed']);
        $this->assertCount(0, BranchCertificates::query()->get());
        $this->assertSame(2, DB::table('annual_imports')->value('year_number'));
    }

    public function test_file_upload_preview_confirmation_and_role_boundaries(): void
    {
        $this->get('/branch-courses')->assertForbidden();
        $this->post('/courses/assign-page-numbers', ['course_id' => 1, 'page_number' => 3])->assertForbidden();
        $this->assertNull(DB::table('stucourse')->value('page_number'));
        $this->withoutExceptionHandling();
        foreach (['First', 'Correction'] as $grade) {
            $this->useBuilding('B');
            DB::table('stucourse')->update(['coursegrade' => $grade]);
            $download = $this->get('/annual-registry/download?year=2027')->assertOk()->assertDownload();
            $file = UploadedFile::fake()->createWithContent('exchange.mic', $download->getContent());
            $this->useBuilding('A');
            $preview = $this->post('/annual-registry/preview', ['year' => 2027, 'file' => $file])
                ->assertOk()->assertSee('تأكيد الاستيراد');
            $this->post('/annual-registry/confirm', ['year' => 2027, 'token' => $preview->viewData('token')])
                ->assertRedirect()->assertSessionHasNoErrors();
            $this->assertSame($grade, DB::table('branch_enrollments')->value('coursegrade'));
            $this->assertSame(2, DB::table('annual_imports')->sole()->year_number);
        }
        $this->withExceptionHandling();
        $this->actingAs((new User)->forceFill(['id' => 2])->setRelation('roles', collect()));
        $this->get('/branch-courses')->assertForbidden();
        $this->post('/courses/assign-page-numbers', ['course_id' => 1, 'branch' => 'B', 'page_number' => 12])
            ->assertForbidden();
    }

    public function test_earlier_year_files_still_only_transfer_the_annual_register(): void
    {
        DB::transaction(fn () => app(StudentYearNumberService::class)->getOrCreate(1, 2025));
        $exchange = app(AnnualExchange::class);
        $file = $exchange->export(2025);
        $this->useBuilding('A');
        $data = $exchange->read($file, 2025);
        $this->assertSame(1, $data['version']);
        $this->assertArrayNotHasKey('people', $data);
        $this->assertSame(1, $exchange->import(2025, $file, 1, []));
        $this->assertSame(0, DB::table('branch_students')->count());
    }

    public function test_2026_reexport_adds_course_555_without_renumbering_an_existing_import(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 30));
        foreach (['A', 'B'] as $branch) {
            $this->useBuilding($branch);
            DB::transaction(fn () => app(StudentYearNumberService::class)->getOrCreate(1, 2026));
            DB::table('stucourse')->update(['enrollment_year' => 2026]);
        }
        DB::table('students')->update(['fullname' => 'test', 'firstname' => 'test', 'lastname' => '']);
        DB::table('subjects')->update(['name' => 'test']);
        DB::table('courses')->update(['coursenumber' => '555']);
        $download = $this->get('/annual-registry/download?year=2026')->assertOk()->assertDownload();

        $this->useBuilding('A');
        $legacy = (new Encrypter(base64_decode(config('registry.key')), 'AES-256-CBC'))
            ->encryptString(json_encode(['version' => 1, 'branch' => 'B', 'year' => 2026,
                'students' => [['id' => 1, 'name' => 'test']]]));
        $this->assertSame(1, app(AnnualExchange::class)->import(2026, $legacy, 1, []));
        $this->assertSame(2, DB::table('annual_imports')->sole()->year_number);
        $file = UploadedFile::fake()->createWithContent('new.mic', $download->getContent());
        $preview = $this->post('/annual-registry/preview', ['year' => 2026, 'file' => $file])
            ->assertOk()->assertSee('الدورات 1')->assertSee('التسجيلات 1');
        $this->post('/annual-registry/confirm', ['year' => 2026, 'token' => $preview->viewData('token')])
            ->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame(2, DB::table('annual_imports')->sole()->year_number);
        $this->get('/branch-courses?year=2026&q=555')->assertOk()->assertSee('555')->assertSee('test');
        $this->post('/courses/assign-page-numbers', ['branch' => 'B', 'course_id' => 1, 'page_number' => 500])
            ->assertSessionHas('success');
        $row = $this->post('/search_certification', ['page_number' => 500])->assertOk()->viewData('students')->sole();
        $this->assertSame(['test', 'test', '555', 2, 500, 2026], [
            $row->fullname, $row->course_name, $row->coursenumber, $row->year_number, $row->page_number, $row->enrollment_year,
        ]);
    }

    public function test_large_roster_and_late_student_keep_the_assigned_page(): void
    {
        $exchange = app(AnnualExchange::class);
        $file = $exchange->export(2027);
        $this->useBuilding('A');
        $exchange->import(2027, $file, 1, []);
        $this->post('/courses/assign-page-numbers', ['branch' => 'B', 'course_id' => 1, 'page_number' => 9])
            ->assertSessionHas('success');
        $this->useBuilding('B');
        for ($id = 2; $id <= 30; $id++) {
            DB::table('students')->insert(['id' => $id, 'fullname' => "Sample B $id"]);
            DB::transaction(fn () => app(StudentYearNumberService::class)->getOrCreate($id, 2027));
            DB::table('stucourse')->insert(['id' => $id, 'student_id' => $id, 'course_id' => 1,
                'enrollment_year' => 2027, 'year_number' => $id]);
        }
        $latest = $exchange->export(2027);
        $this->useBuilding('A');
        $this->assertSame(29, $exchange->import(2027, $latest, 1, []));
        $report = $this->post('/search_certification', ['page_number' => 9])->assertOk()->assertSee('Sample B 30');
        $this->assertSame(range(2, 31), $report->viewData('students')->pluck('year_number')->all());
        $this->assertSame(31, DB::table('year_number_counters')->value('last_number'));
    }

    public function test_certificate_limit_and_page_checks_include_both_buildings(): void
    {
        $exchange = app(AnnualExchange::class);
        $file = $exchange->export(2027);
        $this->useBuilding('A');
        $exchange->import(2027, $file, 1, []);
        DB::table('branch_courses')->update(['page_number' => 9]);
        $data = ['branch' => 'B', 'page_number' => 8, 'certificate_number' => [1 => 35],
            'group_number' => [1 => 7], 'input_date' => [1 => 101]];
        $this->post('/save-certificate-data', $data)->assertSessionHasErrors('page_number');
        $this->assertNull(DB::table('branch_enrollments')->value('certificate_number'));
        DB::table('stucourse')->insert(array_fill(0, 26, ['certificate_number' => 35]));
        $data['page_number'] = 9;
        $this->post('/save-certificate-data', $data)->assertSessionHasErrors('certificate_number');
        $this->assertNull(DB::table('branch_enrollments')->value('group_number'));
        DB::table('stucourse')->where('id', 2)->update(['certificate_number' => null]);
        $this->post('/save-certificate-data', $data)->assertSessionHas('success');
        $this->assertSame(35, DB::table('branch_enrollments')->value('certificate_number'));
    }
}
