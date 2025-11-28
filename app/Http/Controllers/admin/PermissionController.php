<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Validator;

class PermissionController extends Controller
{
    public function index()
    {
        $roles = Role::all();
        $permissions = Permission::all();
        $page_heading = "Assign Permissions";
        return view('admin.permissions.assign', compact('roles', 'permissions', 'page_heading'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'role_id' => 'required|exists:roles,id',
            'permissions' => 'array',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $role = Role::findOrFail($request->role_id);
        $role->syncPermissions($request->permissions ?? []);
        return redirect()->route('admin.permissions.assign')->with('success', 'Permissions assigned successfully.');
    }
}
