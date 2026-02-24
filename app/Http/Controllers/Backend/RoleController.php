<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function allPermission()
    {
        $permissions = Permission::latest()->get();

        return view('admin.backend.role-permission.permission.all_permission', compact('permissions'));
    }

    public function addPermission()
    {

        return view('admin.backend.role-permission.permission.add_permission');
    }

    public function storePermission(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'group_name' => 'required',
        ]);

        Permission::create([
            'name' => $request->name,
            'group_name' => $request->group_name,
        ]);

        $notification = [
            'message' => 'Permission Created Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->route('permission.all')->with($notification);
    }

    public function editPermission(Permission $permission)
    {
        return view('admin.backend.role-permission.permission.edit_permission', compact('permission'));
    }

    public function updatePermission(Request $request, Permission $permission)
    {
        $request->validate(['name' => 'required', 'group_name' => 'required']);
        $permission->update(['name' => $request->name, 'group_name' => $request->group_name]);
        $notification = ['message' => 'Permission Updated Successfully', 'alert-type' => 'success'];

        return redirect()->route('permission.all')->with($notification);
    }

    public function deletePermission(Permission $permission)
    {
        $permission->delete();
        $notification = ['message' => 'Permission Deleted Successfully', 'alert-type' => 'success'];

        return redirect()->route('permission.all')->with($notification);
    }


    //Roles starts from here

    public function allRole()
    {
        $roles = Role::latest()->get();

        return view('admin.backend.role-permission.role.all_role', compact('roles'));
    }

    public function addRole()
    {

        return view('admin.backend.role-permission.role.add_role');
    }


    public function storeRole(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        Role::create([
            'name' => $request->name
        ]);

        $notification = [
            'message' => 'Role Created Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->route('role.all')->with($notification);
    }


    public function editRole(Role $role)
    {
        return view('admin.backend.role-permission.role.edit_role', compact('role'));
    }

    public function updateRole(Request $request, Role $role)
    {
        $request->validate(['name' => 'required']);
        $role->update(['name' => $request->name]);
        $notification = ['message' => 'Role Updated Successfully', 'alert-type' => 'success'];

        return redirect()->route('role.all')->with($notification);
    }

    public function deleteRole(Role $role)
    {
        $role->delete();
        $notification = ['message' => 'Role Deleted Successfully', 'alert-type' => 'success'];

        return redirect()->route('role.all')->with($notification);
    }
}
