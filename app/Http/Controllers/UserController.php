<?php

namespace App\Http\Controllers;

use App\Mail\FormSubmittedMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    public function userForm()
    {
        return view('user-form');
    }

    public function userFormSubmit(Request $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
        ]);

        // Mail::to($user->email)->send(new FormSubmittedMail($user));

        Mail::to($user->email)->queue(new FormSubmittedMail($user));

        return redirect()->back()->with('success', 'Form Submitted successfully. Email sent.');
    }
}
