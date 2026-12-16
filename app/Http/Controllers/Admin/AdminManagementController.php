<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class AdminManagementController extends Controller
{
    public function index()
    {
        $admins = Admin::with('roles')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.permissions.index', compact('admins'));
    }

    public function create()
    {
        $roles = Role::orderBy('name')->get();
        return view('admin.permissions.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('admins', 'email'),
            ],
            'password' => ['required', 'string', 'min:8'],
            'role_id' => ['required', 'integer', 'exists:roles,id'],
        ]);
    
        DB::transaction(function () use ($validated) {
            $admin = Admin::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);
    
            $admin->roles()->sync([$validated['role_id']]);
        });
    
        return redirect()
            ->route('admin.management.index')
            ->with('success', 'Admin created successfully.');
    }
    public function toggleStatus($id)
    {
        $admin = Admin::findOrFail($id);
    
        if ($admin->id == auth('admin')->id()) {
            return back()->with(
                'error',
                'You cannot deactivate your own account.'
            );
        }
    
        $admin->status = $admin->status === 'active'
            ? 'inactive'
            : 'active';
    
        $admin->save();
    
        return back()->with('success','Admin status updated successfully.');
    }
    
    public function editPermissions($id)
    {
        $admin = Admin::with('permissions')->findOrFail($id);
    
        // Super Admin permissions cannot be changed here.
        if ($admin->hasRole('super_admin')) {
            return back()->with('error',
                'Super Admin permissions cannot be changed here.');
        }
    
        $permissions = Permission::orderBy('module')->orderBy('name')->get()
            ->groupBy('module');
    
        $selectedPermissions = $admin->permissions->pluck('id')
            ->toArray();
    
        return view('admin.permissions.manage', compact('admin','permissions',
            'selectedPermissions'));
    }

    public function updatePermissions(Request $request, $id)
    {
        $admin = Admin::findOrFail($id);
    
        if ($admin->hasRole('super_admin')) {
            return back()->with('error',
                'Super Admin permissions cannot be changed here.');
        }
    
        $validated = $request->validate(['permission_ids' => ['nullable', 'array'],
            'permission_ids.*' => [
                'integer',
                'distinct',
                'exists:permissions,id',
            ],
        ]);
    
        DB::transaction(function () use ($admin, $validated) {
            $admin->permissions()->sync(
                $validated['permission_ids'] ?? []
            );
        });
    
        return redirect()->route('admin.management.permissions.edit', $admin->id)->with('success', 'Admin permissions updated successfully.');
    }
}
