<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PermissionController extends Controller
{
    private function authorizeSuperAdmin(): void
    {
        abort_unless(
            auth()->check()
            && auth()->user()->hasRole('super_admin'),
            403,
            'You are not authorized to manage permissions.'
        );
    }

    public function index()
    {
       // dd("okkk");
        $this->authorizeSuperAdmin();

        // Super Admin ki permissions is page se edit nahi hongi.
        $roles = Role::whereIn('name', ['admin', 'guest'])
            ->with('permissions')
            ->orderBy('name')
            ->get();

        $permissions = Permission::orderBy('module')
            ->orderBy('label')
            ->orderBy('name')
            ->get();

        return view('admin.permissions.index',compact('roles', 'permissions')
        );
    }

    public function update(Request $request, Role $role)
    {
        $this->authorizeSuperAdmin();

        abort_unless(in_array($role->name, ['admin', 'guest'], true),
            403,'This role cannot be modified here.');

        $validated = $request->validate([
            'permission_ids' => ['sometimes', 'array'],
            'permission_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('permissions', 'id'),
            ],
        ]);

        $permissionIds = $validated['permission_ids'] ?? [];

        DB::transaction(function () use ($role, $permissionIds) {
            $role->permissions()->sync($permissionIds);
        });

        return redirect()
            ->route('admin.permissions.index')
            ->with(
                'success',
                ucfirst($role->name) . ' permissions updated successfully.'
            );
    }
}