<?php

namespace App\Http\Controllers;

use App\Enums\DonationStatus;
use App\Models\DonationCertificate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class DonationCertificateController extends Controller
{
    public function show(Request $request, DonationCertificate $certificate)
    {
        $certificate->load('donation');
        if ($certificate->donation->status !== DonationStatus::Approved) {
            throw new NotFoundHttpException;
        }

        return response()->view('certificates.donation', [
            'certificate' => $certificate,
            'embedded' => $request->boolean('embed'),
            'isMyanmar' => $certificate->donation->language === 'my',
            'downloadUrl' => URL::temporarySignedRoute(
                'certificates.donations.download',
                now()->addDays(90),
                ['certificate' => $certificate->id],
            ),
        ]);
    }

    public function download(DonationCertificate $certificate): Response
    {
        $certificate->load('donation');
        if ($certificate->donation->status !== DonationStatus::Approved) {
            throw new NotFoundHttpException;
        }

        $imageDataUri = static function (string $path, string $mimeType): string {
            $contents = file_get_contents(public_path($path));
            abort_unless(is_string($contents), 404);

            return 'data:'.$mimeType.';base64,'.base64_encode($contents);
        };
        $filename = Str::slug('donation-certificate-'.$certificate->certificate_number);
        $response = response()->view('certificates.donation-svg', [
            'certificate' => $certificate,
            'isMyanmar' => $certificate->donation->language === 'my',
            'logoDataUri' => $imageDataUri('images/dhammaschoollogo.png', 'image/png'),
            'signatureLeftDataUri' => $imageDataUri('images/certificates/signature-left.jpg', 'image/jpeg'),
            'signatureCenterDataUri' => $imageDataUri('images/certificates/signature-center.jpg', 'image/jpeg'),
            'signatureRightDataUri' => $imageDataUri('images/certificates/signature-right.jpg', 'image/jpeg'),
        ]);

        return $response
            ->header('Content-Type', 'image/svg+xml; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="'.$filename.'.svg"');
    }
}
