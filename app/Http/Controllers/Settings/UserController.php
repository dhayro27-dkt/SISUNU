<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        return view('pages.settings.users.index');
    }

    public function getAllData()
    {
        $users = User::with('places')->where('id', '<>', auth()->id())->paginate();
        return response()->json($users, 200);
    }

    public function search(Request $request)
    {
        $users = User::with('places')->where('fullname', 'LIKE', '%' . $request->fullname . '%')->paginate();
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

        return response()->json(['data' => $user, 'message' => 'Se guardó con éxito!'], 200);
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

        return response()->json(['data' => $user, 'message' => 'Se actualizó con éxito!'], 200);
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
