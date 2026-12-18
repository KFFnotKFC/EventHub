<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    private function availableCertificates(Request $request)
    {
        return Certificate::with([
            'registration.user',
            'registration.event.organizer.organizerProfile'
        ])
        ->whereHas('registration', function ($query) use ($request) {

            $query->where('user_id', $request->user()->id)
                ->where('status', 'confirmed')
                ->where('attendance_status', 'present')
                ->whereHas('event', function ($event) {

                    $event->where('status', 'completed')
                        ->where('has_certificate', true);

                });

        });
    }

    // Menampilkan sertifikat milik peserta
    public function index(Request $request)
    {
        $certificates = $this->availableCertificates($request)
            ->latest('issued_at')
            ->get();

        return view('participant.certificates.index', compact(
            'certificates'
        ));
    }

    // Mengunduh sertifikat PDF
    public function download(Request $request, int $id)
    {
        $certificate = $this->availableCertificates($request)
            ->findOrFail($id);

        $pdf = Pdf::loadView(
            'participant.certificates.pdf',
            compact('certificate')
        )->setPaper('a4', 'landscape');

        return $pdf->download(
            $certificate->certificate_number . '.pdf'
        );
    }
}