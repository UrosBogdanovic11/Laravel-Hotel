<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserEditController extends Controller
{
    public function edit()
{
    $user = Auth::user();
    return view('page.profile_edit', compact('user'));
}


    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'Name' => 'required|string|max:255',
            'Surname' => 'required|string|max:255',
            'Email' => 'required|email|max:255|unique:users,Email,' . $user->UserID . ',UserID',
            'Phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $updateData = [
            'Name' => $request->input('Name'),
            'Surname' => $request->input('Surname'),
            'Email' => $request->input('Email'),
            'Phone' => $request->input('Phone'),
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->input('password'));
        }

        DB::table('users')
            ->where('UserID', $user->UserID)
            ->update($updateData);

        Auth::login(User::find($user->UserID)); 

        return redirect()->route('profile.edit')->with('success', 'Podaci su uspešno ažurirani.');
    }
}
