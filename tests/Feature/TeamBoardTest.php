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
        $user = User::factory()->create([
            'password' => 'password',
            'is_active' => false,
        ]);

        $response = $this->post(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_employee_cannot_access_admin_or_create_announcement(): void
    {
        $employee = User::factory()->create(['role' => 'employee', 'is_active' => true]);

        $this->actingAs($employee)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($employee)->get(route('admin.departments.index'))->assertForbidden();
        $this->actingAs($employee)->get(route('announcements.create'))->assertForbidden();
    }

    public function test_admin_can_publish_announcement_and_employee_can_read(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $employee = User::factory()->create(['role' => 'employee', 'is_active' => true]);
        $category = AnnouncementCategory::create(['name' => 'General Notices', 'slug' => 'general-notices']);

        $this->actingAs($admin)
            ->post(route('announcements.store'), [
                'title' => 'Quarterly Townhall',
                'category_id' => $category->id,
                'content' => 'Join us next Monday.',
                'is_important' => '1',
            ])
            ->assertRedirect(route('announcements.index'));

        $this->actingAs($employee)
            ->get(route('announcements.index'))
            ->assertOk()
            ->assertSee('Quarterly Townhall');
    }

    public function test_authenticated_document_upload_download_and_delete_permissions(): void
    {
        Storage::fake('local');

        $uploader = User::factory()->create(['role' => 'employee', 'is_active' => true]);
        $otherEmployee = User::factory()->create(['role' => 'employee', 'is_active' => true]);
        $category = DocumentCategory::create(['name' => 'Policies', 'slug' => 'policies']);

        $this->actingAs($uploader)
            ->post(route('documents.store'), [
                'title' => 'Staff Handbook',
                'category_id' => $category->id,
                'document' => UploadedFile::fake()->create('handbook.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect(route('documents.index'));

        $doc = Document::firstOrFail();
        Storage::disk('local')->assertExists($doc->file_path);

        $this->actingAs($otherEmployee)->get(route('documents.download', $doc))->assertOk();
        $this->actingAs($otherEmployee)->delete(route('documents.destroy', $doc))->assertForbidden();
        $this->actingAs($uploader)->delete(route('documents.destroy', $doc))->assertRedirect(route('documents.index'));
    }

    public function test_dashboard_and_global_search_work_for_authenticated_users(): void
    {
        $dept = Department::create(['name' => 'Engineering', 'code' => 'ENG']);
        $user = User::factory()->create(['role' => 'employee', 'is_active' => true, 'department_id' => $dept->id, 'name' => 'Alice Tester']);
        $cat = AnnouncementCategory::create(['name' => 'Events', 'slug' => 'events']);
        Announcement::create(['user_id' => $user->id, 'category_id' => $cat->id, 'title' => 'Hackathon Day', 'content' => 'Details', 'published_at' => now()]);

        $this->actingAs($user)->get(route('home'))->assertOk()->assertSee('Welcome back, Alice Tester!');
        $this->actingAs($user)->get(route('search', ['q' => 'Hackathon']))->assertOk()->assertSee('Hackathon Day');
    }
}