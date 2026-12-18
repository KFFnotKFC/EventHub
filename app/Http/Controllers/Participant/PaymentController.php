<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function store(Request $request, int $id)
    {
        $request->validate([
            'payment_proof' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:2048'
            ],
        ]);

        $path = null;

        try {

            $oldPath = DB::transaction(function () use ($request, $id, &$path) {

                $registration = Registration::query()
                    ->where('user_id', $request->user()->id)
                    ->lockForUpdate()
                    ->findOrFail($id);

                if ($registration->status !== 'pending_payment') {
                    throw ValidationException::withMessages([
                        'payment_proof' => 'Pendaftaran tidak dapat menerima pembayaran saat ini.'
                    ]);
                }

                $payment = $registration->payment()
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($payment->amount <= 0) {
                    throw ValidationException::withMessages([
                        'payment_proof' => 'Event gratis tidak membutuhkan pembayaran.'
                    ]);
                }

                $oldPath = $payment->payment_proof;

                $path = $request->file('payment_proof')
                    ->store('payment-proofs', 'local');

                if (!$path) {
                    throw ValidationException::withMessages([
                        'payment_proof' => 'Bukti pembayaran gagal disimpan.'
                    ]);
                }

                $payment->payment_proof = $path;
                $payment->status = 'pending';
                $payment->paid_at = now();
                $payment->verified_at = null;
                $payment->verified_by = null;
                $payment->verification_notes = null;
                $payment->save();

                $registration->status = 'pending_verification';
                $registration->save();

                return $oldPath;

            });

        } catch (\Throwable $e) {

            if ($path) {
                Storage::disk('local')->delete($path);
            }

            throw $e;
        }

        if ($oldPath && $oldPath !== $path) {
            Storage::disk('local')->delete($oldPath);
        }

        return redirect()
            ->route('participant.registrations.show', $id)
            ->with('success', 'Bukti pembayaran berhasil dikirim. Silakan tunggu verifikasi penyelenggara.');
    }
}