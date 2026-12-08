<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\AnnouncementCategory;
use App\Models\Department;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TeamBoardTest extends TestCase
{
    use RefreshDatabase;

    public function test_inactive_user_cannot_login(): void
    {
        $dept = Department::create(['name' => 'Computer Engineering', 'code' => 'CE', 'is_active' => true]);
        $user = User::factory()->create(['password' => 'password', 'is_active' => false, 'department_id' => $dept->id]);

        $this->post(route('login.attempt'), ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_employee_cannot_access_admin_or_create_announcement(): void
    {
        $dept = Department::create(['name' => 'Computer Engineering', 'code' => 'CE', 'is_active' => true]);
        $employee = User::factory()->create(['role' => 'employee', 'is_active' => true, 'department_id' => $dept->id]);

        $this->actingAs($employee)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($employee)->get(route('admin.departments.index'))->assertForbidden();
        $this->actingAs($employee)->get(route('announcements.create'))->assertForbidden();
    }

    public function test_department_visibility_for_announcements_documents_direct_url_and_search(): void
    {
        Storage::fake('local');

        // TEST 1: Create Computer Engineering and Accounting employees
        $ceDept = Department::create(['name' => 'Computer Engineering', 'code' => 'CE', 'is_active' => true]);
        $accDept = Department::create(['name' => 'Accounting', 'code' => 'ACC', 'is_active' => true]);
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true, 'department_id' => $ceDept->id]);
        $ceEmployee = User::factory()->create(['role' => 'employee', 'is_active' => true, 'department_id' => $ceDept->id]);
        $accEmployee = User::factory()->create(['role' => 'employee', 'is_active' => true, 'department_id' => $accDept->id]);

        $annCat = AnnouncementCategory::create(['name' => 'General Notices', 'slug' => 'general-notices']);
        $docCat = DocumentCategory::create(['name' => 'Academic Resources', 'slug' => 'academic-resources']);

        // TEST 2: General announcement visible to both
        $this->actingAs($admin)->post(route('announcements.store'), [
            'title' => 'University Staff Meeting',
            'category_id' => $annCat->id,
            'content' => 'All staff welcome.',
            'visibility' => 'general',
        ])->assertRedirect(route('announcements.index'));

        $this->actingAs($ceEmployee)->get(route('announcements.index'))->assertSee('University Staff Meeting');
        $this->actingAs($accEmployee)->get(route('announcements.index'))->assertSee('University Staff Meeting');

        // TEST 3: Departmental announcement for CE visible ONLY to CE
        $this->actingAs($admin)->post(route('announcements.store'), [
            'title' => 'CE Departmental Staff Meeting',
            'category_id' => $annCat->id,
            'content' => 'CE lab review.',
            'visibility' => 'departmental',
            'department_id' => $ceDept->id,
        ])->assertRedirect(route('announcements.index'));

        $ceNotice = Announcement::where('title', 'CE Departmental Staff Meeting')->firstOrFail();
        $this->actingAs($ceEmployee)->get(route('announcements.index'))->assertSee('CE Departmental Staff Meeting');
        $this->actingAs($accEmployee)->get(route('announcements.index'))->assertDontSee('CE Departmental Staff Meeting');
        $this->actingAs($accEmployee)->get(route('announcements.show', $ceNotice))->assertForbidden();

        // TEST 4: General document visible/downloadable by both
        $this->actingAs($admin)->post(route('documents.store'), [
            'title' => 'University Academic Calendar',
            'category_id' => $docCat->id,
            'visibility' => 'general',
            'document' => UploadedFile::fake()->create('calendar.pdf', 100, 'application/pdf'),
        ])->assertRedirect(route('documents.index'));

        $generalDoc = Document::where('title', 'University Academic Calendar')->firstOrFail();
        $this->actingAs($ceEmployee)->get(route('documents.download', $generalDoc))->assertOk();
        $this->actingAs($accEmployee)->get(route('documents.download', $generalDoc))->assertOk();

        // TEST 5 & TEST 6: Departmental document for Accounting + direct URL denial for CE
        $this->actingAs($accEmployee)->post(route('documents.store'), [
            'title' => 'Accounting Audit Sheet',
            'category_id' => $docCat->id,
            'visibility' => 'departmental',
            'department_id' => $accDept->id,
            'document' => UploadedFile::fake()->create('audit.xlsx', 120, 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'),
        ])->assertRedirect(route('documents.index'));

        $accDoc = Document::where('title', 'Accounting Audit Sheet')->firstOrFail();
        $this->actingAs($accEmployee)->get(route('documents.download', $accDoc))->assertOk();
        $this->actingAs($ceEmployee)->get(route('documents.index'))->assertDontSee('Accounting Audit Sheet');
        $this->actingAs($ceEmployee)->get(route('documents.download', $accDoc))->assertForbidden();

        // TEST 7: Search must NOT reveal restricted departmental content to other departments
        $this->actingAs($ceEmployee)->get(route('search', ['q' => 'Audit']))
            ->assertOk()
            ->assertDontSee('Accounting Audit Sheet')
            ->assertSee('No results found for');

        $this->actingAs($accEmployee)->get(route('search', ['q' => 'Departmental']))
            ->assertOk()
            ->assertDontSee('CE Departmental Staff Meeting')
            ->assertSee('No results found for');
    }
}