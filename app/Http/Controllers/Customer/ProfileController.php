<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProfileRequest;
use App\Rules\MatchOldPassword;
use App\Models\Country;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $countries = Country::all();

        return view('customer.profile.edit', compact('user', 'countries'));
    }

    public function update(Request $request)
    {
        $user = User::findOrFail(Auth::user()->id);
        // dd($user);
        
        $user->update($request->all());

        return redirect()->back()->with(['success' => 'Your profile successfully updated.']);
    }
    
    public function changePassword()
    {
        return view('customer.profile.change-password');
    }

    public function changePasswordUpdate(Request $request)
    {
        $request->validate([
            'current_password' => ['required',  new MatchOldPassword],
            'new_password' => ['required'],
            'new_confirm_password' => ['same:new_password'],
        ]);

        User::find(auth()->user()->id)->update(['password'=> Hash::make($request->new_password)]);

        return redirect()->route('customer.profile.change-password')->with('success', 'Password Updated Success.');
    }
}
