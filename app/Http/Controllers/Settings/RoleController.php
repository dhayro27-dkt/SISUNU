<?php

namespace App\Http\Controllers\Settings;

use App\Events\RolePermissionsUpdated;
use App\Http\Controllers\Controller;
use App\Http\Requests\RoleRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if(!auth()->user()->hasRole('superadmin')) abort(404);
        return view('pages.settings.roles.index');
    }

    public function getAllData()
    {
        $roles = Role::with('permissions:name')->where('name', '<>', 'superadmin')->paginate();

        return response()->json($roles, 200);
    }

    public function getDataEnable()
    {
        $user = Auth::user();
        if ($user->hasRole('superadmin')) $roles = Role::get();
        else $roles = Role::where('name', '<>', 'superadmin')->get();
        
        return response()->json($roles, 200);
    }

    public function search(Request $request)
    {
        $roles = Role::where('name', '<>', 'superadmin')->where('description', 'LIKE', '%' . $request->description . '%')->paginate(5);
        return response()->json($roles, 200);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(RoleRequest $request)
    {
        $data = $request->permissions;
        
        $permissionNames = [];

        foreach($data as $p){
            if($p['selected'] == true){
                $permissionNames[] = $p['name'];
            }
        }

        if($permissionNames){
            $request['name'] = Str::slug($request->name);
            $role = Role::create($request->all());

            $permissions = Permission::whereIn('name', $permissionNames)->get();

            $role->syncPermissions($permissions);
        }else{
            return response()->json(['errors' => ['permissions' => 'Seleccione al menos un permiso']], 422);
        }

        return response()->json(['data' => $role, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(RoleRequest $request, Role $role)
    {
        $data = $request->permissions;
        
        $permissionNames = [];

        foreach($data as $p){
            if($p['selected'] == true){
                $permissionNames[] = $p['name'];
            }
        }

        if($permissionNames){
            $request['name'] = Str::slug($request->name);

            $role->update($request->all());

            $permissions = Permission::whereIn('name', $permissionNames)->get();

            $role->syncPermissions($permissions);

            $this->clearRolePermissionsCache($role);
        }else{
            return response()->json(['errors' => ['permissions' => 'Seleccione al menos un permiso']], 422);
        }

        return response()->json(['data' => $role, 'message' => 'Se guardó con éxito!'], 200);
    }

    public function clearRolePermissionsCache(Role $role)
    {
        $userIds = $role->users()->pluck('id');
        foreach ($userIds as $userId) Cache::forget('user_role_permissions_' . $userId);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Role $role)
    {
        $role->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }

}
