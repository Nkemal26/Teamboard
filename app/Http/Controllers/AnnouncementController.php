<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\AnnouncementCategory;
use App\Models\Department;
use App\Models\User;
use App\Notifications\NewAnnouncementNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $query = Announcement::with(['author', 'category', 'department'])
            ->visibleTo(Auth::user());

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('visibility')) {
            $query->where('visibility', $request->string('visibility'));
        }

        $announcements = $query
            ->orderByDesc('is_important')
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $categories = AnnouncementCategory::orderBy('name')->get();

        return view('announcements.index', compact('announcements', 'categories'));
    }

    public function create(): View
    {
        $categories = AnnouncementCategory::orderBy('name')->get();
        $departments = Department::active()->orderBy('name')->get();

        return view('announcements.create', compact('categories', 'departments'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:announcement_categories,id'],
            'content' => ['required', 'string'],
            'visibility' => ['required', Rule::in(['general', 'departmental'])],
            'department_id' => ['nullable', 'required_if:visibility,departmental', Rule::exists('departments', 'id')->where('is_active', true)],
        ]);

        $visibility = $validated['visibility'];
        $departmentId = $visibility === 'departmental' ? (int) $validated['department_id'] : null;

        $announcement = Announcement::create([
            'user_id' => Auth::id(),
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'content' => $validated['content'],
            'visibility' => $visibility,
            'department_id' => $departmentId,
            'is_important' => $request->boolean('is_important'),
            'published_at' => now(),
        ]);

        $announcement->load(['author', 'category', 'department']);

        $recipientQuery = User::where('is_active', true)->where('id', '!=', Auth::id());
        if ($visibility === 'departmental') {
            $recipientQuery->where(function ($q) use ($departmentId) {
                $q->where('department_id', $departmentId)->orWhere('role', 'admin');
            });
        }
        $recipients = $recipientQuery->get();

        if ($recipients->isNotEmpty()) {
            Notification::send($recipients, new NewAnnouncementNotification($announcement));
        }

        return redirect()->route('announcements.index')->with('success', 'Announcement published successfully.');
    }

    public function show(Announcement $announcement): View
    {
        Gate::authorize('view', $announcement);

        $announcement->load(['author.department', 'category', 'department']);

        return view('announcements.show', compact('announcement'));
    }

    public function edit(Announcement $announcement): View
    {
        $categories = AnnouncementCategory::orderBy('name')->get();
        $departments = Department::where('is_active', true)
            ->orWhere('id', $announcement->department_id)
            ->orderBy('name')
            ->get();

        return view('announcements.edit', compact('announcement', 'categories', 'departments'));
    }

    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:announcement_categories,id'],
            'content' => ['required', 'string'],
            'visibility' => ['required', Rule::in(['general', 'departmental'])],
            'department_id' => ['nullable', 'required_if:visibility,departmental', 'exists:departments,id'],
        ]);

        $visibility = $validated['visibility'];
        $departmentId = $visibility === 'departmental' ? (int) $validated['department_id'] : null;

        $announcement->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'content' => $validated['content'],
            'visibility' => $visibility,
            'department_id' => $departmentId,
            'is_important' => $request->boolean('is_important'),
        ]);

        return redirect()->route('announcements.show', $announcement)->with('success', 'Announcement updated successfully.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return redirect()->route('announcements.index')->with('success', 'Announcement deleted successfully.');
    }
}