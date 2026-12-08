<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Document;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q')->trim()->toString();
        $type = $request->string('type')->toString() ?: 'all';
        $user = Auth::user();

        $employees = collect();
        $announcements = collect();
        $documents = collect();

        if ($q !== '') {
            if (in_array($type, ['all', 'employees'], true)) {
                $employees = User::with('department')
                    ->where('is_active', true)
                    ->where(function ($query) use ($q) {
                        $query->where('name', 'like', "%{$q}%")
                              ->orWhere('employee_code', 'like', "%{$q}%")
                              ->orWhere('job_title', 'like', "%{$q}%");
                    })
                    ->orderBy('name')
                    ->take(15)
                    ->get();
            }

            if (in_array($type, ['all', 'announcements'], true)) {
                $announcements = Announcement::with(['author', 'category', 'department'])
                    ->visibleTo($user)
                    ->where(function ($query) use ($q) {
                        $query->where('title', 'like', "%{$q}%")
                              ->orWhere('content', 'like', "%{$q}%");
                    })
                    ->latest()
                    ->take(15)
                    ->get();
            }

            if (in_array($type, ['all', 'documents'], true)) {
                $documents = Document::with(['uploader', 'category', 'department'])
                    ->visibleTo($user)
                    ->where(function ($query) use ($q) {
                        $query->where('title', 'like', "%{$q}%")
                              ->orWhere('description', 'like', "%{$q}%");
                    })
                    ->latest()
                    ->take(15)
                    ->get();
            }
        }

        return view('search.index', compact('q', 'type', 'employees', 'announcements', 'documents'));
    }
}