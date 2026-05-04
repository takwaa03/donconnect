<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller {
    public function showLogin() { return view('auth.login'); }

    public function login(Request $request) {
        $credentials = $request->validate(['email'=>'required|email','password'=>'required']);
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();
            if (!$user->is_active) { Auth::logout(); return back()->withErrors(['email'=>'Votre compte est désactivé.']); }
            return redirect()->intended($this->redirectRole($user->role));
        }
        return back()->withErrors(['email'=>'Identifiants incorrects.'])->onlyInput('email');
    }

    public function showRegister() { return view('auth.register'); }

    public function register(Request $request) {
        $data = $request->validate([
            'nom'=>'required|string|max:100','prenom'=>'required|string|max:100',
            'email'=>'required|email|unique:users','telephone'=>'nullable|string|max:20',
            'password'=>'required|confirmed|min:8',
        ]);
        $user = User::create([
            'nom'=>$data['nom'],'prenom'=>$data['prenom'],'email'=>$data['email'],
            'telephone'=>$data['telephone']??null,'password'=>Hash::make($data['password']),'role'=>'etudiant',
        ]);
        Auth::login($user);
        return redirect()->route('etudiant.dashboard')->with('success','Bienvenue sur DonConnect !');
    }

    public function logout(Request $request) {
        Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    private function redirectRole(string $role): string {
        return match($role) { 'admin'=>route('admin.dashboard'), 'etudiant'=>route('etudiant.dashboard'), default=>route('home') };
    }
}
