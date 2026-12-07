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
            'departments' => Department::count(),
            'announcements' => Announcement::count(),
            'documents' => Document::count(),
        ];

        $recentAnnouncements = Announcement::with(['author', 'category'])
            ->orderByDesc('is_important')
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        $recentDocuments = Document::with(['uploader', 'category'])
            ->latest()
            ->take(5)
            ->get();

        return view('home', compact('user', 'stats', 'recentAnnouncements', 'recentDocuments'));
    }
}