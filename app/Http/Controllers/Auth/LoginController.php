<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    // protected $redirectTo = RouteServiceProvider::HOME;

    protected function redirectTo()
    {
        $roles = Auth::user()->getRoleNames();
        
        if ($roles->contains('superadmin') || $roles->contains('admin') || $roles->contains('visualizacion')) {
            return RouteServiceProvider::HOME;
        } else if ($roles->contains('cepreunu')){
            return route('bulk-uploads.index');
        } else if($roles->contains('personal-inscripcion')){
            return route('deposits.index');
        } else if($roles->contains('downloader')){
            return route('historical.incoming_students.index');
        }
    }

    public function username()
    {
        return 'username';
    }

    protected function validateLogin(Request $request)
    {
        $messages = [
            $this->username() . '.required' => 'El nombre de usuario es obligatorio.',
            'password.required' => 'La contraseña es obligatorio.',
        ];

        $request->validate([
            $this->username() => 'required|string',
            'password' => 'required|string',
        ], $messages);
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
    
    protected function credentials(Request $request)
    {
        $credentials = $request->only($this->username(), 'password');
        $credentials['state'] = true;

        return $credentials;
    }

    protected function sendFailedLoginResponse(Request $request)
    {
        $user = User::where($this->username(), $request->{$this->username()})->first();

        if ($user && $user->state == 0) {
            return redirect()->back()->withInput($request->only($this->username()))->withErrors([
                $this->username() => 'Tu cuenta no está activa. Por favor, contacta al administrador.',
            ]);
        }

        return redirect()->back()->withInput($request->only($this->username()))->withErrors([
            $this->username() => 'Credenciales incorrectas. Verifica tu nombre de usuario y contraseña.',
        ]);
    }
}
