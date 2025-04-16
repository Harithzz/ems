<?php
    namespace App\Http\Controllers\Admin;

    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Auth;
    use App\Http\Controllers\Controller;

    class LoginAdmin extends Controller
    {
        public function LoginForm()
        {
            return view('admin.login');
        }

        public function login(Request $request)
        {
            $credentials = $request->only('username', 'password');

            if(Auth::guard('admin')->attempt($credentials)){
                return redirect()->route('admin.dashboard')->with('success', 'Login successful!');
            }

            return back()->withErrors([
                'username' => 'The provided credentials do not match our records.',
            ]);
        }

        public function logout()
        {
            Auth::guard('admin')->logout();
            return redirect()->route('mainpage.home')->with('success', 'You have been logged out.');
        }
    }
?>
