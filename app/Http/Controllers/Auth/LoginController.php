<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    use AuthenticatesUsers;
    /** */
    // Optional: where to redirect if no role matched
   // protected $redirectTo = '/home';

    //public function __construct()
    //{
      //  $this->middleware('guest')->except('logout');
    //}

    /**
     * This method is called automatically after a successful login.
     * It receives the Request and the authenticated $user.
     */
    protected function authenticated(Request $request, $user)
    {
        // use helper methods we added earlier on User model (isAdmin/isStudent/isLecturer)
        if (method_exists($user, 'isAdmin') && $user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if (method_exists($user, 'isStudent') && $user->isStudent()) {
            return redirect()->route('student.dashboard');
        }

        if (method_exists($user, 'isLecturer') && $user->isLecturer()) {
            return redirect()->route('lecturer.dashboard');
        }

        // fallback
        return redirect()->intended($this->redirectPath());
    }

    
}
