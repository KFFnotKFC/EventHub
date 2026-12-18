<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Event;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\Certificate;
use App\Models\OrganizerProfile;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $stats = [];
        $recommendedEvents = collect();
        $pendingOrganizers = 0;
        $pendingPayments = 0;

        // DASHBOARD ADMINISTRATOR

        if ($user->role === 'admin') {

            $banner = [
                'title' => 'Dashboard Administrator',
                'description' => 'Kelola kegiatan, penyelenggara, dan aktivitas EventHub.',
                'color' => '#991b1b',
            ];

            $stats = [
                [
                    'Total Event',
                    'bi-calendar-event',
                    Event::count()
                ],
                [
                    'Pengajuan Event',
                    'bi-hourglass-split',
                    Event::where('status', 'pending')->count()
                ],
                [
                    'Total Pengguna',
                    'bi-people',
                    User::count()
                ],
                [
                    'Pembayaran Terverifikasi',
                    'bi-wallet2',
                    Payment::where('status', 'verified')->count()
                ],
            ];

            $pendingOrganizers = OrganizerProfile::where(
                'verification_status',
                'pending'
            )->count();

        // DASHBOARD PENYELENGGARA

        } elseif ($user->role === 'organizer') {

            $banner = [
                'title' => 'Dashboard Penyelenggara',
                'description' => 'Kelola kegiatan, peserta, pembayaran, dan sertifikat.',
                'color' => '#1d4ed8',
            ];

            $events = Event::where(
                'organizer_id',
                $user->id
            );

            $registrations = Registration::whereHas(
                'event',
                function ($query) use ($user) {
                    $query->where('organizer_id', $user->id);
                }
            );

            $stats = [
                [
                    'Event Saya',
                    'bi-calendar-check',
                    (clone $events)->count()
                ],
                [
                    'Menunggu Persetujuan',
                    'bi-hourglass',
                    (clone $events)->where('status', 'pending')->count()
                ],
                [
                    'Total Pendaftaran Terkonfirmasi',
                    'bi-people',
                    (clone $registrations)->where('status', 'confirmed')->count()
                ],
                [
                    'Event Selesai',
                    'bi-check-circle',
                    (clone $events)->where('status', 'completed')->count()
                ],
            ];

            $pendingPayments = (clone $registrations)
                ->where('status', 'pending_verification')
                ->count();

        // DASHBOARD PESERTA

        } else {

            $participantType = $user->participant_type ?? 'umum';

            $profiles = [

                'mahasiswa' => [
                    'title' => 'Kembangkan Potensimu!',
                    'description' => 'Temukan workshop, seminar, dan kegiatan untuk mengembangkan kompetensi.',
                    'color' => '#b91c1c',
                    'activity_label' => 'Kegiatan Diikuti',
                    'recommendation_title' => 'Event untuk Mahasiswa',
                ],

                'dosen' => [
                    'title' => 'Pengembangan Profesional',
                    'description' => 'Jelajahi kegiatan akademik, seminar, dan pelatihan pengembangan profesional.',
                    'color' => '#1e3a8a',
                    'activity_label' => 'Kegiatan Profesional Diikuti',
                    'recommendation_title' => 'Event untuk Dosen',
                ],

                'staff' => [
                    'title' => 'Tingkatkan Kompetensi Anda',
                    'description' => 'Temukan pelatihan dan kegiatan kampus untuk mendukung pengembangan kompetensi.',
                    'color' => '#166534',
                    'activity_label' => 'Kegiatan Pelatihan Diikuti',
                    'recommendation_title' => 'Event untuk Staff',
                ],

                'umum' => [
                    'title' => 'Jelajahi Pengalaman Baru',
                    'description' => 'Temukan berbagai kegiatan kampus yang terbuka untuk masyarakat umum.',
                    'color' => '#6d28d9',
                    'activity_label' => 'Kegiatan Diikuti',
                    'recommendation_title' => 'Event untuk Umum',
                ],

            ];

            $banner = $profiles[$participantType]
                ?? $profiles['umum'];

            $registrations = Registration::where(
                'user_id',
                $user->id
            );

            $certificateCount = Certificate::whereHas(
                'registration',
                function ($query) use ($user) {

                    $query->where('user_id', $user->id)
                        ->where('status', 'confirmed')
                        ->where('attendance_status', 'present')
                        ->whereHas('event', function ($event) {

                            $event->where('status', 'completed')
                                ->where('has_certificate', true);

                        });
                }
            )->count();

            $stats = [
                [
                    'Event Terdaftar',
                    'bi-calendar-event',
                    (clone $registrations)
                        ->where('status', '!=', 'cancelled')
                        ->count()
                ],
                [
                    'Tiket Terkonfirmasi',
                    'bi-ticket-perforated',
                    (clone $registrations)
                        ->where('status', 'confirmed')
                        ->count()
                ],
                [
                    'Sertifikat Saya',
                    'bi-award',
                    $certificateCount
                ],
                [
                    $banner['activity_label'],
                    'bi-journal-bookmark',
                    (clone $registrations)
                        ->where('status', 'confirmed')
                        ->where('attendance_status', 'present')
                        ->whereHas('event', function ($query) {
                            $query->where('status', 'completed');
                        })
                        ->count()
                ],
            ];

            $recommendedEvents = Event::with('category')
                ->where('status', 'published')
                ->where('registration_deadline', '>', now())
                ->where('start_date', '>', now())
                ->whereHas('audiences', function ($query) use ($participantType) {

                    $query->where(
                        'participant_type',
                        $participantType
                    );

                })
                ->whereDoesntHave('registrations', function ($query) use ($user) {

                    $query->where('user_id', $user->id);

                })
                ->orderBy('start_date')
                ->limit(3)
                ->get();
        }

        return view('dashboard.index', compact(
            'user',
            'banner',
            'stats',
            'recommendedEvents',
            'pendingOrganizers',
            'pendingPayments'
        ));
    }
}