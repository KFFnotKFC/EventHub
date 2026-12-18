<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Category;
use Illuminate\Http\Request;

class EventController extends Controller
{
    // Menampilkan halaman katalog
    public function index()
    {
        $categories = Category::orderBy('name')->get();

        return view('participant.events.index', compact('categories'));
    }

    // Mengambil data event melalui AJAX dan JSON
    public function data(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'exists:categories,id'],
            'price' => ['nullable', 'in:free,paid'],
        ]);

        $query = $this->availableEvents($request)
            ->with('category');

        // Pencarian event
        if (!empty($validated['search'])) {

            $search = $validated['search'];

            $query->where(function ($q) use ($search) {

                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%')
                  ->orWhere('location', 'like', '%' . $search . '%');

            });
        }

        // Filter kategori
        if (!empty($validated['category'])) {

            $query->where(
                'category_id',
                $validated['category']
            );
        }

        // Filter harga
        if (($validated['price'] ?? null) === 'free') {

            $query->where('price', 0);

        } elseif (($validated['price'] ?? null) === 'paid') {

            $query->where('price', '>', 0);

        }

        $events = $query
            ->orderBy('start_date')
            ->get()
            ->map(function ($event) {

                return [
                    'id' => $event->id,

                    'title' => $event->title,

                    'category' => $event->category->name ?? 'Event',

                    'location' => $event->location,

                    'start_date' => $event->start_date
                        ->format('d/m/Y H:i'),

                    'quota' => $event->quota,

                    'price' => $event->price,

                    'price_label' => $event->price == 0
                        ? 'Gratis'
                        : 'Rp ' . number_format($event->price, 0, ',', '.'),

                    'has_certificate' => $event->has_certificate,

                    'poster' => $event->poster
                        ? asset('storage/' . $event->poster)
                        : null,

                    'detail_url' => route(
                        'participant.events.show',
                        $event->id
                    ),
                ];

            });

        return response()->json([
            'success' => true,
            'total' => $events->count(),
            'events' => $events,
        ]);
    }

    // Menampilkan detail event yang dapat diakses peserta
    public function show(Request $request, int $id)
{
    $event = $this->availableEvents($request)
        ->with([
            'category',
            'organizer.organizerProfile',
            'audiences'
        ])
        ->findOrFail($id);

    $registration = $event->registrations()
        ->where('user_id', $request->user()->id)
        ->first();

    $remaining = max(
        0,
        $event->quota - $event->registrations()
            ->whereIn('status', [
                'pending_payment',
                'pending_verification',
                'confirmed'
            ])
            ->count()
    );

    return view('participant.events.show', compact(
        'event',
        'registration',
        'remaining'
    ));
}

    // Membatasi event berdasarkan kategori peserta
    private function availableEvents(Request $request)
    {
        $participantType = $request->user()->participant_type;

        return Event::query()

            ->where('status', 'published')

            ->where('registration_deadline', '>', now())

            ->whereHas('audiences', function ($query) use ($participantType) {

                $query->where(
                    'participant_type',
                    $participantType
                );

            });
    }
}
