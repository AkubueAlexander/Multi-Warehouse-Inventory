<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class ManageAdminController extends Controller
{
    public function allManageAdmin()
    {
    $allManageAdmin = User::where('role', '!=', 'user')
    ->latest()
    ->get();
   
    return view('admin.backend.manage-admin.all_manage_admin',compact('allManageAdmin'));
    }

     public function addManageAdmin(){
        $roles = Role::all();
        return view('admin.backend.manage-admin.add_manage_admin',compact('roles')); 
    }

    public function storeManageAdmin(Request $request){

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = $request->role;
        $user->save();

        if ($request->role) {
            $role = Role::where('name',$request->role)->where('guard_name','web')->first();
            if ($role) {
                $user->assignRole($role->name);
            }
        }

        $notification = array(
            'message' => 'New Admin Inserted Successfully',
            'alert-type' => 'success'
         ); 
         return redirect()->route('admin.manage.all')->with($notification); 

    }

    public function editManageAdmin(User $user){       
        $roles = Role::all();
        return view('admin.backend.manage-admin.edit_manage_admin',compact('user','roles')); 
    }


    public function updateManageAdmin(Request $request,User $user){
     
        $user->name = $request->name;
        $user->email = $request->email; 
        $user->role = $request->role;
        $user->save();
        
        $user->roles()->detach();

        if ($request->role) {
            $role = Role::where('name',$request->role)->where('guard_name','web')->first();
            if ($role) {
                $user->assignRole($role->name);
            }
        }

        $notification = array(
            'message' => 'New Admin Updated Successfully',
            'alert-type' => 'success'
         ); 
         return redirect()->route('admin.manage.all')->with($notification); 

    }
     // End Method

    public function deleteManageAdmin(User $user){

        
        if (!is_null($user)) {
            $user->delete();
        }

        $notification = array(
            'message' => ' Admin Deleted Successfully',
            'alert-type' => 'success'
         ); 
         return redirect()->back()->with($notification); 

    }
}
