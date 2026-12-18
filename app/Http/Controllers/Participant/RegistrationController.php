<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class RegistrationController extends Controller
{
    // Menampilkan daftar pendaftaran peserta
    public function index(Request $request)
    {
        $registrations = Registration::with([
            'event.category',
            'payment'
        ])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view(
            'participant.registrations.index',
            compact('registrations')
        );
    }

    // Mendaftarkan peserta ke event
    public function store(Request $request, int $eventId)
    {
        $registration = DB::transaction(function () use (
            $request,
            $eventId
        ) {

            $user = $request->user();

            $event = Event::lockForUpdate()
                ->findOrFail($eventId);

            // Event harus sudah dipublikasikan
            if ($event->status !== 'published') {

                throw ValidationException::withMessages([
                    'registration' => 'Event belum tersedia.'
                ]);
            }

            // Periksa batas pendaftaran
            if ($event->registration_deadline->lte(now())) {

                throw ValidationException::withMessages([
                    'registration' => 'Pendaftaran event telah ditutup.'
                ]);
            }

            // Periksa kategori peserta
            $eligible = $event->audiences()

                ->where(
                    'participant_type',
                    $user->participant_type
                )
                ->exists();

            if (!$eligible) {

                throw ValidationException::withMessages([
                    'registration' => 'Kategori peserta Anda tidak sesuai.'
                ]);
            }

            // Mencegah pendaftaran ganda
            $alreadyRegistered = Registration::where(
                'event_id',
                $event->id
            )
                ->where('user_id', $user->id)
                ->exists();

            if ($alreadyRegistered) {

                throw ValidationException::withMessages([
                    'registration' => 'Anda sudah terdaftar pada event ini.'
                ]);
            }

            // Hitung jumlah pendaftaran aktif
            $registeredCount = Registration::where(
                'event_id',
                $event->id
            )
                ->whereIn('status', [
                    'pending_payment',
                    'pending_verification',
                    'confirmed'
                ])
                ->count();

            // Periksa kuota
            if ($registeredCount >= $event->quota) {

                throw ValidationException::withMessages([
                    'registration' => 'Kuota event sudah penuh.'
                ]);
            }

            // Tentukan status berdasarkan harga tiket
            $isFree = $event->price == 0;

            $registration = Registration::create([

                'event_id' => $event->id,

                'user_id' => $user->id,

                'registration_code' => 'EH-' . Str::uuid(),

                'status' => $isFree
                    ? 'confirmed'
                    : 'pending_payment',

                'attendance_status' => 'pending',

                'registered_at' => now(),

            ]);

            // Event berbayar membutuhkan data pembayaran
            if (!$isFree) {

                $registration->payment()->create([

                    'amount' => $event->price,

                    'status' => 'pending',

                ]);
            }

            return $registration;

        });

        $message = $registration->status === 'confirmed'
            ? 'Pendaftaran berhasil! Tiket Anda sudah tersedia.'
            : 'Pendaftaran berhasil! Silakan selesaikan pembayaran.';

        return redirect()

            ->route('participant.registrations.index')

            ->with('success', $message);
    }

    // Menampilkan detail tiket milik peserta
    public function show(Request $request, int $id)
    {
        $registration = Registration::with([
            'event.category',
            'event.organizer.organizerProfile',
            'payment',
            'user'
        ])
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        return view(
            'participant.registrations.show',
            compact('registration')
        );
    }
}
