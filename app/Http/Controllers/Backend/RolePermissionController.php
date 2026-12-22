<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RolePermissionController extends Controller
{
    public function index(): View
    {
        $permissions = Permission::query()->orderBy('menu')->orderBy('id')->get();
        $roles = Role::query()->with('permissions:id')->orderBy('slug')->get();
        $permissionRoles = [];

        foreach ($roles as $role) {
            foreach ($role->permissions as $permission) {
                $permissionRoles[$permission->id][] = $role->id;
            }
        }

        return view('backend.permissions.index', [
            'permissions' => $permissions,
            'permissionRoles' => $permissionRoles,
            'roles' => $roles,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $permissionIds = Permission::query()->pluck('id')->all();
        $validated = $request->validate([
            'permissions' => ['nullable', 'array:'.implode(',', $permissionIds)],
            'permissions.*' => ['array'],
            'permissions.*.*' => ['required', 'integer', Rule::exists('roles', 'id')],
        ]);
        $grants = $validated['permissions'] ?? [];
        $roles = Role::query()->get();
        $permissionManagementId = Permission::query()
            ->where('slug', Permission::PERMISSIONS_MANAGE)
            ->firstOrFail()
            ->id;
        $managementRoleIds = array_map('intval', $grants[$permissionManagementId] ?? []);
        $rolesById = $roles->keyBy('id');

        foreach ($managementRoleIds as $roleId) {
            if ($rolesById->get($roleId)?->slug !== Role::SUPER_ADMIN) {
                return back()
                    ->withErrors(['permissions' => 'Hak akses pengelolaan izin hanya dapat diberikan kepada Super Admin.'])
                    ->withInput();
            }
        }

        DB::transaction(function () use ($grants, $permissionManagementId, $roles): void {
            foreach ($roles as $role) {
                $rolePermissionIds = collect($grants)
                    ->filter(fn (array $roleIds): bool => in_array($role->id, array_map('intval', $roleIds), true))
                    ->keys()
                    ->map(fn (string|int $permissionId): int => (int) $permissionId)
                    ->all();

                if ($role->slug === Role::SUPER_ADMIN) {
                    $rolePermissionIds[] = $permissionManagementId;
                }

                $role->permissions()->sync(array_values(array_unique($rolePermissionIds)));
            }
        });

        return back()->with('status', 'Hak akses setiap role berhasil diperbarui.');
    }
}
