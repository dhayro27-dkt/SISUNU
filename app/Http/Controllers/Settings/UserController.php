<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        if(!auth()->user()->hasRole('superadmin')) abort(404);
        return view('pages.settings.users.index');
    }

    public function profile()
    {
        return view('pages.settings.users.profile');
    }

    public function getAllData()
    {
        $user = Auth::user();

        if ($user->hasRole('superadmin')){
            $users = User::with('places')
                    ->where('id', '<>', $user->id)
                    ->paginate();
        }else{
            $users = User::with('places')
                    ->whereDoesntHave('roles', function ($query) {
                        $query->where('name', 'superadmin');
                    })
                    ->where('id', '<>', auth()->id())
                    ->paginate();
        }

        return response()->json($users, 200);
    }

    public function getPermissions()
    {
        $user = Auth::user();
        $userId = $user->id;

        $permissions = Cache::rememberForever('user_role_permissions_' . $userId, function () use ($user) {

            if ($user->hasRole('superadmin')) {
                $userPermissions = Permission::pluck('name')->flatten()->unique();
            }else{
                $userPermissions = $user->roles->load('permissions')->pluck('permissions')->flatten()->pluck('name')->unique();
            }

            return $userPermissions;
        });

        return response()->json($permissions);
    }

    public function search(Request $request)
    {
        $user = Auth::user();

        if ($user->hasRole('superadmin')){
            $users = User::with('places')
                        ->where('id', '<>', $user->id)
                        ->where('fullname', 'LIKE', '%' . $request->fullname . '%')
                        ->paginate();
        }else{
            $users = User::with('places')
                            ->whereDoesntHave('roles', function ($query) {
                                $query->where('name', 'superadmin');
                            })
                            ->where('id', '<>', $user->id)
                            ->where('fullname', 'LIKE', '%' . $request->fullname . '%')
                            ->paginate();
        }
        return response()->json($users, 200);
    }

    public function getDataEnable()
    {
        $users = User::with('places')->where('state', 1)->get();
        return response()->json($users, 200);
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
    public function store(UserRequest $request)
    {
        $user = User::create($request->all());

        $places = [];
        foreach($request->places as $p){
            if($p['selected'] == true) $places[] = $p['id'];
        }

        $role = Role::findByName($request->role);
        $user->syncRoles([$role]);
        
        if($places) $user->places()->sync($places);
        else $user->places()->detach();

        return response()->json(['data' => $user, 'message' => 'Se guardó con éxito!'], 200);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(User $user)
    {
        return response()->json(['data' => $user], 200);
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
    public function update(UserRequest $request, User $user)
    {
        $user->update($request->all());
     
        if($user->roles[0]->name != $request->role) {
            $role = Role::findByName($request->role);
            $user->syncRoles([$role]);
        }

        $places = [];
        foreach($request->places as $p){
            if($p['selected'] == true) $places[] = $p['id'];
        }
        
        if($places) $user->places()->sync($places);
        else $user->places()->detach();

        return response()->json(['data' => $user, 'message' => 'Se actualizó con éxito!'], 200);
    }

    public function updateProfile(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'dni' => 'required|string',
            'fullname' => 'required|string',
            'cellphone' => 'required|string',
            'email' => 'required|email',
        ], [
            'dni.required' => 'El dni es obligatorio.',
            'fullname.required' => 'El nombre completo es obligatorio.',
            'edad.integer' => 'El campo edad debe ser un número entero.',
            'cellphone.required' => 'El N° de celular es obligatorio.',
            'email.required' => 'El campo email es obligatorio.',
            'email.email' => 'El campo email debe ser una dirección de correo válida.',
        ]);
    
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 400);
        }
        
        $user->update($request->only(['cellphone', 'email']));
        return response()->json(['data' => $user, 'message' => 'Se actualizó con éxito!'], 200);
    }

    public function updatePassword(Request $request, User $user)
    {
    	$oldpass = $request->old_password;
    	$newpass = $request->new_password;
    	$repeatpass = $request->repeat_new_password;

    	if(!Hash::check($oldpass, Auth::user()->password) || $newpass != $repeatpass){
    		return response()->json(['message' => 'verifique que todos sus datos esten correctos'], 500);
    	}

    	$request->user()->fill(['password' => $newpass])->save();

    	return response()->json(['message' => 'Se actualizó con éxito!'], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $user)
    {
        $user->delete();
        return response()->json(['message' => 'Se eliminó con éxito!'], 200);
    }
}
