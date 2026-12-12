<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Session;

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
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    protected function redirectTo()
    {
        if (module_enabled('stations')) {
            return route('station.index', absolute: false);
        }

        $map = [
            'users' => 'user.index',
            'clients' => 'client.index',
            'suppliers' => 'supplier.index',
            'deposits' => 'reports.deposit_detail',
            'reports' => 'reports.complete',
            'warehouses' => 'warehouses.index',
        ];

        foreach ($map as $module => $route) {
            if (module_enabled($module)) {
                return route($route, absolute: false);
            }
        }

        return $this->redirectTo;
    }

    protected function authenticated(Request $request, $user)
    {
        if($user->type == 3){
            Session::flash('login_success','الرجاء الالتزام بادخال البيانات بشكل يومي والا سيتم ايقاف تسجيل دخولك بشكل نهائي من النظام');
        }
    }

    public function username()
    {
        return 'username';
    }
}
