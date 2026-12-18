<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RegisterController extends Controller
{
    public function showParticipant()
    {
        return view('auth.register');
    }

    public function registerParticipant(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'participant_type' => [
                'required',
                Rule::in(['mahasiswa', 'dosen', 'staff', 'umum'])
            ],
            'identity_number' => [
                'exclude_if:participant_type,umum',
                'required',
                'string',
                'max:100'
            ],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
        ]);

        $user = new User();

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->password = $validated['password'];
        $user->role = 'participant';
        $user->participant_type = $validated['participant_type'];
        $user->identity_number = $validated['identity_number'] ?? null;
        $user->phone = $validated['phone'];
        $user->is_active = true;

        $user->save();

        return redirect()
            ->route('role.login', 'participant')
            ->with('success', 'Registrasi berhasil! Silakan masuk.');
    }

    public function showOrganizer()
    {
        return view('auth.register-organizer');
    }

    public function registerOrganizer(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'organization_name' => ['required', 'string', 'max:255'],
            'organization_type' => [
                'required',
                Rule::in(['internal', 'external'])
            ],
            'description' => ['required', 'string', 'max:2000'],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
        ]);

        DB::transaction(function () use ($validated) {

            $user = new User();

            $user->name = $validated['name'];
            $user->email = $validated['email'];
            $user->password = $validated['password'];
            $user->role = 'organizer';
            $user->phone = $validated['phone'];
            $user->is_active = true;

            $user->save();

            DB::table('organizer_profiles')->insert([
                'user_id' => $user->id,
                'organization_name' => $validated['organization_name'],
                'organization_type' => $validated['organization_type'],
                'description' => $validated['description'],
                'contact_person' => $validated['name'],
                'contact_phone' => $validated['phone'],
                'verification_status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()
            ->route('role.login', 'organizer')
            ->with('success', 'Registrasi berhasil! Menunggu verifikasi administrator.');
    }
}