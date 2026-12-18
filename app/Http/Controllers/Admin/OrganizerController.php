<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrganizerController extends Controller
{
    public function index()
    {
        $organizers = DB::table('organizer_profiles')
            ->join(
                'users',
                'organizer_profiles.user_id',
                '=',
                'users.id'
            )
            ->select(
                'organizer_profiles.*',
                'users.email',
                'users.name'
            )
            ->where('users.role', 'organizer')
            ->orderByRaw(
                "CASE WHEN verification_status = 'pending' THEN 0 ELSE 1 END"
            )
            ->latest('organizer_profiles.created_at')
            ->get();

        return view(
            'admin.organizers.index',
            compact('organizers')
        );
    }

    public function verify(Request $request, int $id)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:verified,rejected'],
        ]);

        $updated = DB::table('organizer_profiles')
            ->where('id', $id)
            ->where('verification_status', 'pending')
            ->update([
                'verification_status' => $validated['status'],
                'updated_at' => now(),
            ]);

        if (!$updated) {
            return back()->with(
                'error',
                'Pengajuan tidak ditemukan atau sudah diproses.'
            );
        }

        $message = $validated['status'] === 'verified'
            ? 'Penyelenggara berhasil disetujui.'
            : 'Penyelenggara berhasil ditolak.';

        return back()->with('success', $message);
    }
}