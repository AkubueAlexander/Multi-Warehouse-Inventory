<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionController extends Controller
{
    public function addRolePermission()
    {
        $roles = Role::all();
        $permissions = Permission::all();
        $permission_groups = User::getPermissionGroups();

        return view('admin.backend.role_permission.add_role_permission',
            compact('roles', 'permissions', 'permission_groups'));
    }

    public function storeRolePermission(Request $request)
    {

        $data = [];
        $permissions = $request->permission;

        foreach ($permissions as $key => $item) {
            $data['role_id'] = $request->role_id;
            $data['permission_id'] = $item;

            DB::table('role_has_permissions')->insert($data);
        } // End Foreach

        $notification = [
            'message' => 'Role Permission Added Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->route('role.permission.all')->with($notification);

    }

    public function allRolePermission()
    {
        $roles = Role::all();

        return view('admin.backend.role_permission.all_roles_permission', compact('roles'));
    }

    public function editRolePermission(Role $role)
    {
        $permissions = Permission::all();
        $permission_groups = User::getpermissionGroups();

        return view('admin.backend.role_permission.edit_roles_permission', compact('role', 'permissions', 'permission_groups'));

    }

    public function updateRolePermission(Request $request, Role $role)
    {
        $permissions = $request->permission;

        if (! empty($permissions)) {
            $permissionNames = Permission::whereIn('id', $permissions)->pluck('name')->toArray();
            $role->syncPermissions($permissionNames);
        } else {
            $role->syncPermissions([]);
        }

        $notification = [
            'message' => 'Role Permission Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->route('role.permission.all')->with($notification);
    }
    

    public function deleteRolePermission(Role $role)
    {
        if (! is_null($role)) {
            $role->delete();
        }

        $notification = [
            'message' => 'Role Permission Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
      
    }
}
