<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/login';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => 'required|string|max:63',
            'email' => 'required|string|email|max:63|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);
    }

    /**
     * Show the application registration form.
     *
     * @return \Illuminate\View\View
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Handle a registration request for the application.
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response
     */
    public function register(Request $request)
    {
        $validator = $this->validator($request->all()); // validate the data

        // Check if validation fails
        if ($validator->fails()) {
            session()->flash('suppress_flash ', true); // set a flag to suppress the flash message

            // Redirect back with the validation errors
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Create a new user with the provided name, email, and password
        $user = User::register(
            $request['name'],
            $request['email'],
            $request['password']
        );

        // Send an email to the admin for manual email verification
        $this->sendAdminVerificationEmail($user);

        return redirect($this->redirectTo)->with('success', 'Registration successful! Please wait for admin verification.');
    }

    /**
     * Send an email to the admin for manual verification.
     *
     * @return void
     */
    protected function sendAdminVerificationEmail(User $user)
    {
        $adminEmail = config('mail.admin_email'); // Ensure 'admin_email' is in your mail config

        Mail::send('emails.email_verification', ['user' => $user], function ($message) use ($adminEmail) {
            $message->to($adminEmail)
                ->subject('New User Registration - Manual Verification Required');
        });
    }
}
