<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <title>Certificate of Participation</title>

    <style>

        @page {
            size: A4 landscape;
            margin: 12mm;
        }

        body {
            font-family: "DejaVu Sans", sans-serif;
            color: #17243c;
            margin: 0;
            background: #fffef9;
        }

        .certificate {
            border: 5px solid #991b1b;
            padding: 7px;
        }

        .inner-border {
            border: 2px solid #b49a5d;
            padding: 24px 40px;
            text-align: center;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
            color: #991b1b;
            margin-bottom: 16px;
        }

        .title {
            font-family: "DejaVu Serif", serif;
            font-size: 30px;
            margin: 0;
            letter-spacing: 2px;
        }

        .subtitle {
            color: #92712d;
            font-size: 16px;
            margin: 8px 0 20px;
            letter-spacing: 3px;
        }

        .recipient {
            font-family: "DejaVu Serif", serif;
            color: #991b1b;
            font-size: 32px;
            font-weight: bold;
            margin: 12px 0;
        }

        .separator {
            border: 0;
            border-top: 1px solid #b49a5d;
            width: 65%;
            margin: 15px auto;
        }

        .event-name {
            font-size: 24px;
            font-weight: bold;
            margin: 12px 0;
        }

        .description {
            font-size: 14px;
            line-height: 1.7;
        }

        .signature-table {
            width: 100%;
            margin-top: 30px;
            font-size: 13px;
        }

        .signature-line {
            width: 75%;
            border-top: 1px solid #64748b;
            margin: 10px auto;
        }

        .certificate-number {
            font-size: 10px;
            color: #64748b;
            margin-top: 24px;
        }

    </style>

</head>

<body>

    <div class="certificate">

        <div class="inner-border">

            <div class="brand">
                EventHub.
            </div>

            <h1 class="title">
                CERTIFICATE
            </h1>

            <div class="subtitle">
                OF PARTICIPATION
            </div>

            <div class="description">
                Sertifikat ini diberikan kepada
            </div>

            <div class="recipient">
                {{ $certificate->registration->user->name }}
            </div>

            <hr class="separator">

            <div class="description">
                Atas partisipasi dan kehadirannya dalam kegiatan
            </div>

            <div class="event-name">
                {{ $certificate->registration->event->title }}
            </div>

            <div class="description">

                Yang diselenggarakan pada
                {{ $certificate->registration->event->start_date->translatedFormat('d F Y') }}

                <br>

                {{ $certificate->registration->event->location }}

            </div>

            <table class="signature-table">

                <tr>

                    <td width="50%">

                        Penyelenggara

                        <div class="signature-line"></div>

                        <strong>

                            {{ $certificate->registration->event->organizer->organizerProfile->organization_name ?? 'Event Organizer' }}

                        </strong>

                    </td>

                    <td width="50%">

                        Diterbitkan Pada

                        <div class="signature-line"></div>

                        <strong>
                            {{ $certificate->issued_at->locale('id')->translatedFormat('d F Y') }}
                        </strong>

                    </td>

                </tr>

            </table>

            <div class="certificate-number">

                Nomor Sertifikat:
                {{ $certificate->certificate_number }}

                | Diterbitkan melalui EventHub

            </div>

        </div>

    </div>

</body>

</html>