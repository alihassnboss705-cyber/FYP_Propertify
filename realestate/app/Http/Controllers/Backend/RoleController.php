<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PermissionExport;
use App\Imports\PermissionImport;
use DB;
use App\Models\User;

class RoleController extends Controller
{
    public function AllPermission(){

        $permissions = Permission::all();
        return view('backend.pages.permission.all_permission',compact('permissions'));

    } // End Method 


    public function AddPermission(){

        return view('backend.pages.permission.add_permission');

    } // End Method 

    public function StorePermission(Request $request)
{
    // **1. Validate Input Data**
    $validatedData = $request->validate([
        'name' => 'required|string|max:255|unique:permissions,name',
        'group_name' => 'required|string|max:255',
    ], [
        'name.required' => 'The permission name is required.',
        'name.unique' => 'This permission name already exists.',
        'group_name.required' => 'The group name is required.',
    ]);

    // **2. Create Permission**
    $permission = Permission::create([
        'name' => $validatedData['name'],
        'group_name' => $validatedData['group_name'],
    ]);

    // **3. Create Notification**
    $notification = [
        'message' => 'Permission created successfully!',
        'alert-type' => 'success',
    ];

    // **4. Redirect with Notification**
    return redirect()->route('all.permission')->with($notification);
}


    public function EditPermission($id){

        $permission = Permission::findOrFail($id);
        return view('backend.pages.permission.edit_permission',compact('permission'));

    }// End Method 


       public function UpdatePermission(Request $request){

        $per_id = $request->id;

        Permission::findOrFail($per_id)->update([
            'name' => $request->name,
            'group_name' => $request->group_name,
        ]);

          $notification = array(
            'message' => 'Permission Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.permission')->with($notification);

    }// End Method 


    public function DeletePermission($id){

        Permission::findOrFail($id)->delete();

          $notification = array(
            'message' => 'Permission Deleted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);

    }// End Method 

    public function ImportPermission(){

        return view('backend.pages.permission.import_permission');

    }// End Method 

    
    public function Import(Request $request)
    {
        try {
            // Validate that the file is an Excel file
            $request->validate([
                'import_file' => 'required|file|mimes:xlsx',
            ]);
    
            // Import the Excel file
            Excel::import(new PermissionImport, $request->file('import_file'));
    
            $notification = [
                'message' => 'Permission Imported Successfully',
                'alert-type' => 'success',
            ];
    
        } catch (ValidationException $e) {
            // File validation failed
            $notification = [
                'message' => 'Choose Excel file only',
                'alert-type' => 'warning',
            ];
    
        } catch (QueryException $e) {
            // Handle unique constraint violation exception
            if ($e->getCode() == 23000) {
                $notification = [
                    'message' => 'Add new permissions only',
                    'alert-type' => 'warning',
                ];
            } else {
                // Handle other database exceptions
                $notification = [
                    'message' => 'An error occurred while importing permissions',
                    'alert-type' => 'error',
                ];
            }
    
        } catch (\Exception $e) {
            // Handle any other exceptions
            $notification = [
                'message' => 'An unexpected error occurred',
                'alert-type' => 'error',
            ];
        }
    
        return redirect()->back()->with($notification);
    }
    


    
    public function Export(){

        return Excel::download(new PermissionExport, 'permission.xlsx');

    }// End Method 


    /////////// Role ALL Method ///////////////


    public function AllRoles(){

        $roles = Role::all();
        return view('backend.pages.roles.all_roles',compact('roles'));

    }// End Method 



    public function AddRoles(){
        return view('backend.pages.roles.add_roles');
    }// End Method 

    public function StoreRoles(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name', // Ensures the name is unique in the roles table
        ], [
            'name.required' => 'The role name is required.',
            'name.unique' => 'This role name already exists.',
        ]);
    
        Role::create([
            'name' => $request->name,
        ]);
    
        $notification = [
            'message' => 'Role Created Successfully',
            'alert-type' => 'success',
        ];
    
        return redirect()->route('all.roles')->with($notification);
    }
    
    public function EditRoles($id){

        $roles = Role::findOrFail($id);
        return view('backend.pages.roles.edit_roles',compact('roles'));
    }// End Method 


    public function UpdateRoles(Request $request)
    {
        $role_id = $request->id;
    
        // Validate the incoming request
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $role_id, // Ignore the current role ID when checking uniqueness
        ], [
            'name.required' => 'The role name is required.',
            'name.unique' => 'This role name already exists.',
        ]);
    
        Role::findOrFail($role_id)->update([
            'name' => $request->name,
        ]);
    
        $notification = [
            'message' => 'Role Updated Successfully',
            'alert-type' => 'success',
        ];
    
        return redirect()->route('all.roles')->with($notification);
    }
    


    public function DeleteRoles($id){

        Role::findOrFail($id)->delete();

         $notification = array(
            'message' => 'Role Deleted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);

    }// End Method 

   /////////// Add Role Permission all Method ////////////


   public function AddRolesPermission(){

    $roles = Role::all();
    $permissions = Permission::all();
    $permission_groups = User::getpermissionGroups();
        return view('backend.pages.rolesetup.add_roles_permission',compact('roles','permissions','permission_groups'));
}// End Method 



public function RolePermissionStore(Request $request)
{
    // **1. Validate Request**
    $request->validate([
        'role_id' => 'required|exists:roles,id',
        'permission' => 'required|array',
        'permission.*' => 'exists:permissions,id',
    ], [
        'role_id.required' => 'The role is required.',
        'role_id.exists' => 'The selected role does not exist.',
        'permission.required' => 'At least one permission is required.',
        'permission.array' => 'The permissions must be an array.',
        'permission.*.exists' => 'One or more permissions are invalid.',
    ]);

    // **2. Insert Role Permissions**
    $permissions = $request->permission;
    foreach ($permissions as $permissionId) {
        DB::table('role_has_permissions')->insert([
            'role_id' => $request->role_id,
            'permission_id' => $permissionId,
        ]);
    }

    // **3. Notification**
    $notification = [
        'message' => 'Role Permission Added Successfully',
        'alert-type' => 'success',
    ];

    return redirect()->route('all.roles.permission')->with($notification);
}


    public function AllRolesPermission(){

        $roles = Role::all();
        return view('backend.pages.rolesetup.all_roles_permission',compact('roles'));

}// End Method 



public function AdminEditRoles($id){

    $role = Role::findOrFail($id);
    $permissions = Permission::all();
    $permission_groups = User::getpermissionGroups();
    return view('backend.pages.rolesetup.edit_roles_permission',compact('role','permissions','permission_groups'));

}// End Method 

public function AdminRolesUpdate(Request $request, $id){
    $role = Role::findOrFail($id);
    $permissions = $request->permission;

    if (!empty($permissions)) {
        // Convert permission IDs to names
        $permissionNames = Permission::whereIn('id', $permissions)->pluck('name')->toArray();
        $role->syncPermissions($permissionNames);
    }

    $notification = array(
        'message' => 'Role Permission Updated Successfully',
        'alert-type' => 'success'
    );

    return redirect()->route('all.roles.permission')->with($notification);
}// End Method 
 



public function AdminDeleteRoles($id){

    $role = Role::findOrFail($id);
    if (!is_null($role)) {
        $role->delete();
    }

    $notification = array(
        'message' => 'Role Permission Deleted Successfully',
        'alert-type' => 'success'
    );

    return redirect()->back()->with($notification);

}// End Method





}