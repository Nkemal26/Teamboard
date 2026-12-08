<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::with('department');

        if (! Auth::user()->isAdmin() || $request->string('status')->toString() !== 'all') {
            $query->where('is_active', true);
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%")
                  ->orWhere('job_title', 'like', "%{$search}%");
            });
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->integer('department_id'));
        }

        $employees = $query->orderBy('name')->paginate(12)->withQueryString();
        $departments = Department::active()->orderBy('name')->get();

        return view('employees.index', compact('employees', 'departments'));
    }

    public function create(): View
    {
        $departments = Department::active()->orderBy('name')->get();

        return view('employees.create', compact('departments'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'employee'])],
            'employee_code' => ['nullable', 'string', 'max:30', 'unique:users,employee_code'],
            'department_id' => ['required', Rule::exists('departments', 'id')->where('is_active', true)],
            'job_title' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'office_location' => ['nullable', 'string', 'max:120'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'local');
        }

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'is_active' => $request->boolean('is_active', true),
            'department_id' => $validated['department_id'],
            'employee_code' => $validated['employee_code'] ?? null,
            'job_title' => $validated['job_title'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'office_location' => $validated['office_location'] ?? null,
            'avatar_path' => $avatarPath,
        ]);

        return redirect()->route('employees.index')->with('success', 'Employee profile created successfully.');
    }

    public function show(User $employee): View
    {
        if (! $employee->isActive() && ! Auth::user()->isAdmin()) {
            abort(404);
        }

        $employee->load('department');

        return view('employees.show', compact('employee'));
    }

    public function edit(User $employee): View
    {
        $departments = Department::where('is_active', true)
            ->orWhere('id', $employee->department_id)
            ->orderBy('name')
            ->get();

        return view('employees.edit', compact('employee', 'departments'));
    }

    public function update(Request $request, User $employee): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($employee->id)],
            'role' => ['required', Rule::in(['admin', 'employee'])],
            'employee_code' => ['nullable', 'string', 'max:30', Rule::unique('users', 'employee_code')->ignore($employee->id)],
            'department_id' => ['required', 'exists:departments,id'],
            'job_title' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'office_location' => ['nullable', 'string', 'max:120'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $isActive = $request->boolean('is_active');
        if ($employee->id === Auth::id() && ($validated['role'] !== 'admin' || ! $isActive)) {
            return back()->withInput()->with('error', 'You cannot demote or deactivate your own administrator account.');
        }

        if ($request->hasFile('avatar')) {
            if ($employee->avatar_path && Storage::disk('local')->exists($employee->avatar_path)) {
                Storage::disk('local')->delete($employee->avatar_path);
            }
            $employee->avatar_path = $request->file('avatar')->store('avatars', 'local');
        }

        $employee->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'is_active' => $isActive,
            'department_id' => $validated['department_id'],
            'employee_code' => $validated['employee_code'] ?? null,
            'job_title' => $validated['job_title'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'office_location' => $validated['office_location'] ?? null,
        ])->save();

        return redirect()->route('employees.show', $employee)->with('success', 'Employee profile updated successfully.');
    }

    public function toggleStatus(User $employee): RedirectResponse
    {
        if ($employee->id === Auth::id()) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $employee->is_active = ! $employee->is_active;
        $employee->save();

        $status = $employee->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "Employee {$employee->name} has been {$status}.");
    }

    public function avatar(User $employee): BinaryFileResponse
    {
        if (! $employee->avatar_path || ! Storage::disk('local')->exists($employee->avatar_path)) {
            abort(404);
        }

        return response()->file(Storage::disk('local')->path($employee->avatar_path));
    }
}