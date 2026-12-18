<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EventController extends Controller
{
    // Menampilkan pengajuan event
    public function index()
    {
        $events = Event::with([
            'category',
            'organizer.organizerProfile',
            'audiences'
        ])
            ->where('status', '!=', 'draft')
            ->orderByRaw(
                "CASE WHEN status = 'pending' THEN 0 ELSE 1 END"
            )
            ->latest()
            ->get();

        return view('admin.events.index', compact('events'));
    }

    // Memproses persetujuan event
    public function review(Request $request, int $id)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:approved,revision,rejected'
            ],

            'admin_notes' => [
                'required_if:status,revision,rejected',
                'nullable',
                'string',
                'max:2000'
            ],
        ]);

        DB::transaction(function () use (
            $request,
            $id,
            $validated
        ) {

            $event = Event::lockForUpdate()->findOrFail($id);

            abort_unless(
                $event->status === 'pending',
                403,
                'Event sudah diproses atau belum diajukan.'
            );

            if ($validated['status'] === 'approved') {

                abort_if(
                    $event->registration_deadline->isPast(),
                    422,
                    'Batas pendaftaran sudah terlewati.'
                );

                abort_unless(
                    $event->organizer?->is_active
                    && $event->organizer?->organizerProfile?->verification_status
                        === 'verified',
                    403,
                    'Penyelenggara belum terverifikasi atau tidak aktif.'
                );
            }

            $event->status = $validated['status'];

            $event->admin_notes =
                $validated['admin_notes'] ?? null;

            $event->reviewed_by = $request->user()->id;

            $event->reviewed_at = now();

            $event->save();
        });

        return back()->with(
            'success',
            'Pengajuan event berhasil diproses.'
        );
    }

    // Mempublikasikan event yang sudah disetujui
    public function publish(int $id)
    {
        DB::transaction(function () use ($id) {

            $event = Event::lockForUpdate()->findOrFail($id);

            abort_unless(
                $event->status === 'approved',
                403,
                'Hanya event yang disetujui dapat dipublikasikan.'
            );

            abort_if(
                $event->registration_deadline->isPast(),
                422,
                'Batas pendaftaran sudah terlewati.'
            );

            abort_unless(
                $event->organizer?->is_active
                && $event->organizer?->organizerProfile?->verification_status
                    === 'verified',
                403,
                'Penyelenggara tidak aktif atau belum terverifikasi.'
            );

            $event->status = 'published';

            $event->published_at = now();

            $event->save();
        });

        return back()->with(
            'success',
            'Event berhasil dipublikasikan.'
        );
    }
}
