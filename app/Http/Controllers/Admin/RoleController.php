<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Permissions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(): View
    {
        abort_unless(request()->user()->can(Permissions::ROLES_MANAGE), 403);

        $roles = Role::query()->with('permissions')->orderBy('name')->get();

        return view('admin.roles.index', compact('roles'));
    }

    public function edit(Role $role): View
    {
        abort_unless(request()->user()->can(Permissions::ROLES_MANAGE), 403);

        return view('admin.roles.edit', [
            'role' => $role->load('permissions'),
            'grouped' => Permissions::grouped(),
        ]);
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        abort_unless($request->user()->can(Permissions::ROLES_MANAGE), 403);

        $ids = Permission::query()
            ->whereIn('name', $request->input('permissions', []))
            ->pluck('id');

        $role->syncPermissions($ids);

        return redirect()->route('admin.roles.index')->with('success', 'Permissions updated.');
    }
}
