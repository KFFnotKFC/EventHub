<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    // Menampilkan daftar pembayaran
    public function index(Request $request)
    {
        $registrations = Registration::with([
            'event',
            'user',
            'payment'
        ])
        ->whereHas('event', function ($query) use ($request) {
            $query->where('organizer_id', $request->user()->id);
        })
        ->whereHas('payment')
        ->latest()
        ->get();

        return view('organizer.payments.index', compact('registrations'));
    }

    // Mengunduh bukti pembayaran
    public function proof(Request $request, int $id)
    {
        $registration = Registration::with('payment')
            ->whereHas('event', function ($query) use ($request) {
                $query->where('organizer_id', $request->user()->id);
            })
            ->findOrFail($id);

        $path = $registration->payment?->payment_proof;

        abort_unless(
            $path && Storage::disk('local')->exists($path),
            404
        );

        return Storage::disk('local')->download($path);
    }

    // Menyetujui atau menolak pembayaran
    public function review(Request $request, int $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:verified,rejected',
            'verification_notes' => 'nullable|required_if:status,rejected|string|max:1000',
        ]);

        DB::transaction(function () use ($request, $validated, $id) {

            $registration = Registration::query()
                ->whereHas('event', function ($query) use ($request) {
                    $query->where('organizer_id', $request->user()->id);
                })
                ->lockForUpdate()
                ->findOrFail($id);

            $payment = $registration->payment()
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $registration->status === 'pending_verification'
                && $payment->status === 'pending'
                && $payment->payment_proof
                && Storage::disk('local')->exists($payment->payment_proof),
                403,
                'Pembayaran tidak dapat diverifikasi.'
            );

            $payment->status = $validated['status'];
            $payment->verification_notes =
                $validated['verification_notes'] ?? null;
            $payment->verified_by = $request->user()->id;
            $payment->verified_at = now();
            $payment->save();

            if ($validated['status'] === 'verified') {
                $registration->status = 'confirmed';
            } else {
                $registration->status = 'pending_payment';
            }

            $registration->save();

        });

        return back()->with(
            'success',
            $validated['status'] === 'verified'
                ? 'Pembayaran berhasil diverifikasi.'
                : 'Pembayaran ditolak. Peserta dapat mengirim ulang bukti pembayaran.'
        );
    }
}