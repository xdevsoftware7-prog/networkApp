<?php

namespace App\Http\Controllers;

use App\Mail\ProfileMailer;
use App\Mail\ProfileResetPasswordMailer;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;

class LoginController extends Controller
{
    public function showRegister()
    {
        return view('login.register');
    }
    public function postRegister(Request $request)
    {
        $formFields = $request->validate([
            'name' => 'required',
            'email' => 'required|unique:profiles,email',
            'password' => 'required|confirmed|min:6',
            'password_confirmation' => 'required',
            'bio' => 'required|min:15'
        ]);
        $formFields['password'] = Hash::make($request->password);
        $formFields['role'] = 'user';
        $profile = Profile::create($formFields);
        Mail::to($profile->email)->send(new ProfileMailer($profile));
        return to_route('showLogin')->with('success', 'Votre Compte a bien été Créer');
    }
    public function verifyEmail(string $hash)
    {
        $decodedHash = base64_decode($hash);
        [$created_at, $id] = explode('//', $decodedHash);
        $profile = Profile::findOrFail($id);
        if ($profile->created_at->ToDateTimeString() !== $created_at) {
            abort(403);
        }
        if ($profile->email_verified_at !== NULL) {
            return view('profiles.emailAlreadyVerified', compact('profile'));
        }
        $profile->fill(['email_verified_at' => now()])->save();
        return view('profiles.emailVerified', compact('profile'));
    }
    public function showLogin()
    {
        return view('login.login');
    }
    public function postLogin(Request $request)
    {
        $cridentials = $request->only(['email', 'password']);
        if (Auth::attempt($cridentials)) {
            $user = Auth::user();
            if (!$user->hasVerifiedEmail()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->onlyInput('email')->withErrors(['email' => 'Vous devez confirmer votre email avant de se connecter.']);
            }
            $name = Auth::user()->name;
            $request->session()->regenerate();
            return to_route('publications.index')->with('success', 'Vous etes bien connecter: ' . $name);
        } else {
            return back()->onlyInput()->withErrors(['email' => 'Email or Mot de Passe est incorrecte']);
        }
    }

    public function logout(Request $request)
    {
        $name = Auth::user()->name;
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return to_route('showLogin')->with('success', 'Vous êtes déconnecté avec success: ' . $name);
    }

    public function showForgetPassword()
    {
        return view('login.forgetPassword');
    }
    public function forgetPassword(Request $request)
    {
        //Vérifier si l'email existe, créer le token, envoyer une Notification ou un Mailable.
        $cridentials = $request->validate(['email' => 'required|email']);
        // dd($cridentials);

        $status = Password::sendResetLink($cridentials);
        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', __($status));
        }
        return back()->withErrors(['email' => __($status)]);
    }
    public function resetPassword(Request $request, $token)
    {
        $email = $request->input('email');
        $user = Password::broker()->getUser(['email' => $email]);
        if (!$user || !Password::broker()->tokenExists($user, $token)) {
            // Si le token est invalide ou expiré
            return redirect()->route('showForgetPassword')
                ->withErrors(['email' => 'Ce lien de réinitialisation est invalide ou a expiré.']);
        }

        // 3. Si tout est OK, on affiche la vue avec le token et l'email
        return view('login.resetPassword', [
            'token' => $token,
            'email' => $email
        ]);
    }

    public function postResetPassword(Request $request)
    {
        // 1. On utilise le Broker pour valider et mettre à jour en une seule action sécurisée
        $status = Password::broker()->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($profile, $password) {
                // 2. Cette fonction n'est exécutée QUE si le token est valide
                $profile->forceFill([
                    'password' => Hash::make($password)
                ])->save();

                // Optionnel : On peut aussi supprimer les autres tokens de cet user ici
            }
        );

        // 3. On vérifie si Laravel a validé l'opération
        if ($status == Password::PASSWORD_RESET) {
            // Succès ! On peut envoyer le mail de confirmation (facultatif mais pro)
            $profile = Profile::where('email', $request->email)->first();
            Mail::to($request->email)->send(new ProfileResetPasswordMailer($profile));

            return to_route('showLogin')->with('status', __($status));
        }

        // 4. Si le token était faux ou expiré, on renvoie une erreur
        return back()->withErrors(['email' => __($status)]);
    }
}
