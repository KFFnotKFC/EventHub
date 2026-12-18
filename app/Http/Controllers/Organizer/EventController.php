<?php

namespace App\Http\Controllers\Organizer;

use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EventController extends Controller
{
    // READ: Menampilkan daftar event milik penyelenggara
    public function index(Request $request)
    {
        $events = Event::with('category')
            ->where('organizer_id', $request->user()->id)
            ->latest()
            ->paginate(9);

        return view('organizer.events.index', compact('events'));
    }

    // Menampilkan formulir pembuatan event
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('organizer.events.create', compact('categories'));
    }

    // CREATE: Menyimpan event baru
    public function store(Request $request)
{
    $data = $this->validateEvent($request);
    unset($data['poster']);

    $posterPath = null;

    if ($request->hasFile('poster')) {
        $posterPath = $request->file('poster')
            ->store('posters', 'public');

        if (!$posterPath) {
            return back()->withInput()->withErrors([
                'poster' => 'Poster gagal disimpan.'
            ]);
        }
    }

    $data['poster'] = $posterPath;

    try {

        DB::transaction(function () use ($request, $data) {

            $audiences = $data['audiences'];
            unset($data['audiences']);

            $event = new Event($data);

            $event->organizer_id = $request->user()->id;
            $event->status = 'draft';

            $event->save();

            foreach ($audiences as $audience) {
                $event->audiences()->create([
                    'participant_type' => $audience,
                ]);
            }
        });

    } catch (\Throwable $e) {

        if ($posterPath) {
            Storage::disk('public')->delete($posterPath);
        }

        throw $e;
    }

    return redirect()
        ->route('organizer.events.index')
        ->with('success', 'Event berhasil dibuat sebagai draft.');
}

    // READ: Menampilkan detail event
    public function show(Request $request, int $id)
    {
        $event = $this->ownedEvent($request, $id);

        $event->load(['category', 'audiences']);

        return view('organizer.events.show', compact('event'));
    }

    // Menampilkan formulir edit
    public function edit(Request $request, int $id)
    {
        $event = $this->ownedEvent($request, $id);

        abort_unless(
            in_array($event->status, ['draft', 'revision']),
            403,
            'Event tidak dapat diedit.'
        );

        $event->load('audiences');

        $categories = Category::orderBy('name')->get();

        return view(
            'organizer.events.edit',
            compact('event', 'categories')
        );
    }

    // UPDATE: Memperbarui event
    public function update(Request $request, int $id)
{
    $data = $this->validateEvent($request);

    unset($data['poster']);

    $newPoster = null;
    $oldPoster = null;

    try {

        DB::transaction(function () use (
            $request,
            $id,
            $data,
            &$newPoster,
            &$oldPoster
        ) {

            $event = Event::where(
                'organizer_id',
                $request->user()->id
            )->lockForUpdate()->findOrFail($id);

            abort_unless(
                in_array($event->status, ['draft', 'revision']),
                403,
                'Event tidak dapat diedit.'
            );

            $audiences = $data['audiences'];
            unset($data['audiences']);

            if ($request->hasFile('poster')) {

                $oldPoster = $event->poster;

                $newPoster = $request->file('poster')
                    ->store('posters', 'public');

                if (!$newPoster) {
                    throw new \RuntimeException('Poster gagal disimpan.');
                }

                $data['poster'] = $newPoster;
            }

            $event->update($data);

            $event->audiences()->delete();

            foreach ($audiences as $audience) {

                $event->audiences()->create([
                    'participant_type' => $audience,
                ]);

            }
        });

    } catch (\Throwable $e) {

        if ($newPoster) {
            Storage::disk('public')->delete($newPoster);
        }

        throw $e;
    }

    if ($newPoster && $oldPoster) {
        Storage::disk('public')->delete($oldPoster);
    }

    return redirect()
        ->route('organizer.events.index')
        ->with('success', 'Event berhasil diperbarui.');
}

    // DELETE: Menghapus draft event
    public function destroy(Request $request, int $id)
    {
        DB::transaction(function () use ($request, $id) {

            $event = Event::where('organizer_id', $request->user()->id)
                ->lockForUpdate()
                ->findOrFail($id);

            abort_unless(
                $event->status === 'draft',
                403,
                'Hanya draft event yang dapat dihapus.'
            );

            $event->delete();
        });

        return redirect()
            ->route('organizer.events.index')
            ->with('success', 'Event berhasil dihapus.');
    }

    // Mengirim pengajuan event kepada admin
    public function submit(Request $request, int $id)
    {
        DB::transaction(function () use ($request, $id) {

            $event = Event::where('organizer_id', $request->user()->id)
                ->lockForUpdate()
                ->findOrFail($id);

            abort_unless(
                in_array($event->status, ['draft', 'revision']),
                403,
                'Event tidak dapat diajukan.'
            );

            abort_if(
                $event->registration_deadline->isPast(),
                422,
                'Batas pendaftaran sudah terlewati.'
            );

            abort_unless(
                $event->audiences()->exists(),
                422,
                'Target peserta belum ditentukan.'
            );

            $event->status = 'pending';
            $event->reviewed_by = null;
            $event->reviewed_at = null;

            $event->save();
        });

        return redirect()
            ->route('organizer.events.index')
            ->with('success', 'Event berhasil diajukan kepada administrator.');
    }

    // Memastikan event dimiliki penyelenggara yang login
    private function ownedEvent(Request $request, int $id): Event
    {
        return Event::where('organizer_id', $request->user()->id)
            ->findOrFail($id);
    }

    // Validasi data event
    private function validateEvent(Request $request): array
    {
        $data = $request->validate([
            'poster' => [
    'nullable',
    'image',
    'mimes:jpg,jpeg,png,webp',
    'max:2048'
],
            'category_id' => ['required', 'exists:categories,id'],

            'title' => ['required', 'string', 'max:255'],

            'description' => ['required', 'string', 'max:10000'],

            'location' => ['required', 'string', 'max:255'],

            'start_date' => ['required', 'date', 'after:now'],

            'end_date' => ['required', 'date', 'after:start_date'],

            'registration_deadline' => [
                'required',
                'date',
                'after:now',
                'before_or_equal:start_date'
            ],

            'quota' => ['required', 'integer', 'min:1', 'max:100000'],

            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],

            'has_certificate' => ['nullable', 'boolean'],

            'audiences' => ['required', 'array', 'min:1'],

            'audiences.*' => [
                'required',
                'distinct',
                'in:mahasiswa,dosen,staff,umum'
            ],
        ]);

        $data['has_certificate'] = $request->boolean('has_certificate');

        return $data;
    }
}
