<?php

namespace App\Http\Controllers;
use App\Models\feedback;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function home()
{
    $users = User::all(); // fetch all users from the database
    return view('/admin/user');
}
    public function index()
{
    $users = User::all(); 
    return view('/admin/user', compact('users'));
}
     public function registerForm()
    {
        return view('user.signIn');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|min:4|max:16',
            'age' => 'required|integer|min:1',
            'role' => 'required|string|in:admin,user'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'age' => $request->input('age')
        ]);

        return redirect('/signIn');
    }

    public function loginForm()
    {
        return view('/sign_in');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            switch (Auth::user()->role) {
                case 'admin':
                    return redirect('/admin/user')->with('role', 'admin');

                case 'user':
                    return redirect('/home')->with('role', 'user');
            }
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function logout(Request $request) {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerate();

        return redirect('/signIn');


    }

    public function dashboard()
    {
        $user = Auth::user();
        if($user->role === 'admin'){
            $feedbacks = Feedback::latest()->paginate(20);
        return view('admin.user', compact('users'));
        }

        if($user->role === 'user'){
            return view('user.index', compact('user'));
        }
        
    }
    
  
}
