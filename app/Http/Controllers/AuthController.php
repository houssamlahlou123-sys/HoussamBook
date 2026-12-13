<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthFormRequest;
use App\Http\Requests\SignupFormRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Mail\VerifyAccount;
use Illuminate\Support\Facades\Mail;
use App\Http\Requests\VerifyAccountRequest;
use App\Http\Requests\EmailChangePswrdRequest;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\ChangePasswordUpdate;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

use App\Models\Profile;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request, AuthFormRequest $formRequest) {
        $credentials = $formRequest->validated();
        $user = Profile::where('email', $request->email)->first();
        if (
                !$user ||
                !Hash::check($credentials['password'], $user->password) ||
                $user->is_active != 1 ||
                $user->role !== 'user'
            ) {
                return back()
                    ->withErrors(['login' => 'Password or email is incorrect'])
                    ->onlyInput('email');
            }
        $otp = random_int(100000, 999999);
        $expiresAt = now()->addMinutes(10);

         session([
            'pending_auth' => [
                'type'       => 'login',
                'user_id'    => $user->id,
                'email'      => $user->email,
                'otp'        => $otp,
                'expires_at' => $expiresAt,
            ]
        ]);

        

        Mail::to($user->email)->send(new VerifyAccount($otp, $user->email, $expiresAt));
        
        return to_route('email.verify',['email' => $user->email]);
        
            
        
    }

    public function showSignupForm()
    {
        return view('auth.signup');
    }


    public function emailVerify(string $email){
        $pending = session('pending_auth');

        if (!$pending) {
            abort(404);
        }
    
         if ($pending['type'] === 'login') {
            $sessionEmail = session('pending_auth.email');
            $expiresAt = session('pending_auth.expires_at');
         }
         elseif($pending['type'] === 'signup'){
            $sessionEmail = session('pending_auth.data.email');
            $expiresAt = session('pending_auth.expires_at');
         }
         else{
            $sessionEmail = session('pending_auth.data.email');
            $expiresAt = session('pending_auth.expires_at');
         }
        if(!$sessionEmail || $sessionEmail !== $email){
            abort(404);
        }
        return view('auth.verify-email',compact('email','expiresAt'));

    }

    public function emailVerifyRegister(VerifyAccountRequest $request){

        $sessionOtp = session('pending_auth.otp');
        $sessionData = session('pending_auth.data');
        $pending = session('pending_auth');
        
        if(($pending['type'] ?? null) === 'signup'){
            $route = 'signupForm';
        }elseif(($pending['type'] ?? null) === 'login'){
            $route = 'loginForm';
        }
        else{
            $route = 'email.email';
        }
        if (!$pending) {
            return to_route($route)->withErrors( 'Session expired, please sign up again.');
        }
        if (now()->greaterThan(\Carbon\Carbon::parse($pending['expires_at']))) {
            
            return to_route($route)->withErrors( 'The code has expired. Please request a new one.');
        }

        $otp = $request->validated('otp');
        if((string) $pending['otp'] !== (string) $otp){
            return back()->withErrors('the code is incorrect');
        }
        else {
            if ($pending['type'] === 'signup') {
                $user = Profile::create($pending['data']);
                $msg = 'Profile created successfully!';
            } elseif($pending['type'] === 'login') {
                $user = Profile::findOrFail($pending['user_id']);
                $msg = 'Welcome back!';
            }else{
                $user = Profile::findOrFail($pending['user_id']);
                Auth::login($user);
                
                return to_route('email.changePswForm');
            }

            session()->forget('pending_auth');
            Auth::login($user);

            return to_route('home')->with('creationSec', $msg);
        }

        
    }

    public function resendOtp(){
        $pending = session('pending_auth');
        if(!$pending){
            return to_route('loginForm')->with('error', 'Session expired, please try again.');
        }
        $email = $pending['email'] ?? $pending['data']['email'] ?? null;

        if (!$email) {
            abort(404);
        }
        $otp = rand(100000,999999);
        $expiresAt = now()->addMinutes(10);

        $pending['otp']= $otp;
        $pending['expires_at'] = $expiresAt;
        session(['pending_auth'=>$pending]);

        Mail::to($email)->send(new VerifyAccount($otp,$email,$expiresAt));
        
        return back()->with('success', 'A new verification code has been sent to your email.');
    }


    public function signup(Request $request, SignupFormRequest $formRequest) {
        

        $validatedData = $formRequest->validated();
        $validatedData['otp']= rand(100000,999999);
        $validatedData['otp_expires_at'] = now()->addMinutes(10);
        $validatedData['password'] = bcrypt($validatedData['password']);

        $email = $validatedData['email'];
        //$user = Profile::create($validatedData);
        //Auth::login($user);
        session([
            'pending_auth' => [
                'type'       => 'signup',
                'data'       => $validatedData,
                'otp'        => $validatedData['otp'],
                'expires_at' => now()->addMinutes(10),
            ]
        ]);

        Mail::to($email)->send(new VerifyAccount($validatedData['otp'],$email,$validatedData['otp_expires_at']));

        return to_route('email.verify',compact('email'));
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        
        return to_route('loginForm');
        }
    public function showEmailForm(){
        return view('auth.email-form');            
    }
    public function otpChangePassword(EmailChangePswrdRequest $request){
        $data = $request->validated();
        $otp = rand(100000,999999);
        $expiresAt = now()->addMinutes(10);
        $email = $data['email'];

        $user = Profile::where('email', $email)->first();

        session([
            'pending_auth'=>[
                'type'=>'pswrd',
                'user_id' => $user->id,
                'data'=>$data,
                'otp'=>$otp,
                'expires_at'=>$expiresAt,
            ]
        ]);
        Mail::to($email)->send(new VerifyAccount($otp,$email,$expiresAt));

        return to_route('email.verify',['email'=>$email])->with('stepPsw','2 of 3');
    }

    public function changePassword(){
        return view('auth.changepassword');
    }
    public function changePasswordUpdate(ChangePasswordUpdate $request){
        $validationData = $request->validated();
        
        $user = Auth::user();
    
        $user->password = Hash::make($validationData['password']);
        $user->save();
        
        return to_route('home');
        
    }
    public function redirect(){
        return Socialite::driver('google')->stateless()->redirect();
    }
    public function callback(){
        
        $googleUser = Socialite::driver('google')->stateless()->user();
        $user = Profile::firstOrCreate(
            ['email'=> $googleUser->GetEmail()],
            [
                'name' => $googleUser->GetName(),
                'password' => Hash::make(Str::random(20)),
                'email' => $googleUser->GetEmail(),
            ]
        );
        Auth::login($user);
        return to_route('home');
    }
} 