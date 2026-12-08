<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Department;
use App\Models\Document;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $user = Auth::user()->load('department');

        $stats = [
            'employees' => User::where('is_active', true)->count(),
            'departments' => Department::active()->count(),
            'announcements' => Announcement::visibleTo($user)->count(),
            'documents' => Document::visibleTo($user)->count(),
        ];

        $generalAnnouncements = Announcement::with(['author', 'category'])
            ->where('visibility', 'general')
            ->orderByDesc('is_important')
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        $departmentalAnnouncements = $user->department_id
            ? Announcement::with(['author', 'category', 'department'])
                ->where('visibility', 'departmental')
                ->where('department_id', $user->department_id)
                ->orderByDesc('is_important')
                ->orderByDesc('published_at')
                ->orderByDesc('created_at')
                ->take(5)
                ->get()
            : collect();

        $generalDocuments = Document::with(['uploader', 'category'])
            ->where('visibility', 'general')
            ->latest()
            ->take(5)
            ->get();

        $departmentalDocuments = $user->department_id
            ? Document::with(['uploader', 'category', 'department'])
                ->where('visibility', 'departmental')
                ->where('department_id', $user->department_id)
                ->latest()
                ->take(5)
                ->get()
            : collect();

        return view('home', compact(
            'user',
            'stats',
            'generalAnnouncements',
            'departmentalAnnouncements',
            'generalDocuments',
            'departmentalDocuments'
        ));
    }
}