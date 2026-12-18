<?php

namespace App\Http\Controllers\Organizer;

use App\Models\Certificate;
use Illuminate\Validation\ValidationException;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    // Menampilkan peserta suatu event
    public function index(Request $request, int $eventId)
    {
        $event = Event::query()
            ->where('organizer_id', $request->user()->id)
            ->findOrFail($eventId);

        $registrations = Registration::with([
            'user',
            'payment'
        ])
        ->where('event_id', $event->id)
        ->where('status', 'confirmed')
        ->latest()
        ->get();

        return view('organizer.registrations.index', compact(
            'event',
            'registrations'
        ));
    }

    // Memperbarui status kehadiran
    public function attendance(Request $request, int $id)
    {
        $validated = $request->validate([
            'attendance_status' => 'required|in:present,absent,pending',
        ]);

        DB::transaction(function () use ($request, $validated, $id) {

            $registration = Registration::query()
                ->whereHas('event', function ($query) use ($request) {
                    $query->where('organizer_id', $request->user()->id);
                })
                ->findOrFail($id);

            $event = Event::query()
                ->where('organizer_id', $request->user()->id)
                ->lockForUpdate()
                ->findOrFail($registration->event_id);

            $registration = Registration::query()
                ->lockForUpdate()
                ->findOrFail($id);

            abort_unless(
                $registration->status === 'confirmed',
                403,
                'Pendaftaran belum terkonfirmasi.'
            );

            abort_unless(
                $event->status === 'published'
                && now()->gte($event->start_date),
                403,
                'Presensi belum dibuka atau event sudah selesai.'
            );

            abort_if(
                $validated['attendance_status'] === 'absent'
                && now()->lt($event->end_date),
                403,
                'Status tidak hadir hanya dapat ditetapkan setelah kegiatan berakhir.'
            );

            $registration->attendance_status =
                $validated['attendance_status'];

            $registration->save();

        });

        return back()->with(
            'success',
            'Status kehadiran peserta berhasil diperbarui.'
        );
    }
    // Menyelesaikan event dan menerbitkan sertifikat
public function complete(Request $request, int $eventId)
{
    $issued = DB::transaction(function () use ($request, $eventId) {

        $event = Event::query()
            ->where('organizer_id', $request->user()->id)
            ->lockForUpdate()
            ->findOrFail($eventId);

        if (
            $event->status !== 'published'
            || now()->lt($event->end_date)
        ) {
            throw ValidationException::withMessages([
                'completion' => 'Event belum dapat diselesaikan.'
            ]);
        }

        $registrations = Registration::query()
            ->where('event_id', $event->id)
            ->lockForUpdate()
            ->get();

        if ($registrations->contains('status', 'pending_verification')) {
            throw ValidationException::withMessages([
                'completion' => 'Selesaikan verifikasi pembayaran peserta terlebih dahulu.'
            ]);
        }

        $confirmed = $registrations->where('status', 'confirmed');

        if ($confirmed->contains('attendance_status', 'pending')) {
            throw ValidationException::withMessages([
                'completion' => 'Selesaikan seluruh presensi peserta terlebih dahulu.'
            ]);
        }

        // Tutup pendaftaran yang belum menyelesaikan pembayaran
        foreach ($registrations->where('status', 'pending_payment') as $registration) {
            $registration->status = 'cancelled';
            $registration->save();
        }

        $issued = 0;

        if ($event->has_certificate) {

            $present = $confirmed->where(
                'attendance_status',
                'present'
            );

            foreach ($present as $registration) {

                $certificate = Certificate::firstOrCreate(
                    [
                        'registration_id' => $registration->id,
                    ],
                    [
                        'certificate_number' =>
                            'EH-CERT-' . now()->format('Y') . '-' .
                            str_pad($registration->id, 6, '0', STR_PAD_LEFT),

                        'issued_at' => now(),
                    ]
                );

                if ($certificate->wasRecentlyCreated) {
                    $issued++;
                }
            }
        }

        $event->status = 'completed';
        $event->save();

        return $issued;

    });

    return back()->with(
        'success',
        'Event berhasil diselesaikan. ' .
        $issued . ' sertifikat berhasil diterbitkan.'
    );
}
}