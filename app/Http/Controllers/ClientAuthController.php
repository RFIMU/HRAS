<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rules\Password;

class ClientAuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'office' => 'required',
            'password' => 'required',
        ]);

        $client = Client::where('office', $request->office)->first();

        if ($client && Hash::check($request->password, $client->password)) {
            Session::put('client_id', $client->id);
            Session::put('client_office', $client->office);

            return redirect()->route('client.home');
        }

        return back()->withErrors(['password' => 'Invalid password for the selected office.']);
    }

    public function updatePassword(Request $request)
    {
        $clientId = session('client_id');
        $client = Client::findOrFail($clientId);

        $validated = $request->validate([
            'current_password' => [
                'required',
                function ($attribute, $value, $fail) use ($client) {
                    if (!Hash::check($value, $client->password)) {
                        $fail('The provided password does not match our records.');
                    }
                }
            ],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $client->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('status', 'password-updated');
    }


    public function logout(Request $request)
    {
        Session::forget(['client_id', 'client_office']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/client');
    }
}