<?php

namespace App\Http\Controllers;

use App\Enums\DonationStatus;
use App\Models\DonationCertificate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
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

        return $this->certificateSvgResponse($certificate, $this->requestedLanguage($request, $certificate));
    }

    public function download(Request $request, DonationCertificate $certificate): Response
    {
        $certificate->load('donation');
        if ($certificate->donation->status !== DonationStatus::Approved) {
            throw new NotFoundHttpException;
        }

        $language = $this->requestedLanguage($request, $certificate);
        $svg = view('certificates.donation-image', $this->artworkData($certificate, $language))->render();
        $filename = Str::slug('donation-certificate-'.$certificate->certificate_number.'-'.$language).'.jpg';

        return response()->view('certificates.download-jpeg', [
            'svgDataUri' => 'data:image/svg+xml;base64,'.base64_encode($svg),
            'filename' => $filename,
        ])->header('Content-Disposition', 'inline');
    }

    private function requestedLanguage(Request $request, DonationCertificate $certificate): string
    {
        $language = $request->query('language', $certificate->donation->language);
        abort_unless(in_array($language, ['my', 'en'], true), 404);

        return $language;
    }

    private function certificateSvgResponse(DonationCertificate $certificate, string $language): Response
    {
        $svg = view('certificates.donation-image', $this->artworkData($certificate, $language))->render();

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml; charset=UTF-8',
            'Content-Disposition' => 'inline',
            'Cache-Control' => 'private, max-age=300',
        ]);
    }

    /** @return array<string, mixed> */
    private function artworkData(DonationCertificate $certificate, string $language): array
    {
        $imageDataUri = static function (string $path, string $mimeType): string {
            $contents = file_get_contents(public_path($path));
            abort_unless(is_string($contents), 404);

            return 'data:'.$mimeType.';base64,'.base64_encode($contents);
        };
        $issueDate = $certificate->issued_at->copy()->timezone('Asia/Yangon');
        $a = intdiv(14 - $issueDate->month, 12);
        $gregorianYear = $issueDate->year + 4800 - $a;
        $gregorianMonth = $issueDate->month + 12 * $a - 3;
        $julianDayNumber = $issueDate->day
            + intdiv(153 * $gregorianMonth + 2, 5)
            + 365 * $gregorianYear
            + intdiv($gregorianYear, 4)
            - intdiv($gregorianYear, 100)
            + intdiv($gregorianYear, 400)
            - 32045;
        // Myanmar year calculation follows the modern solar-year constants
        // published in Cool Emerald's Myanmar Calendar algorithm.
        $solarYear = 1577917828 / 4320000;
        $myanmarYear = (int) floor(($julianDayNumber - 0.5 - 1954168.050623) / $solarYear);
        $sasanaYear = $myanmarYear + 1182;
        $asMyanmarNumerals = static fn (int|string $value): string => strtr((string) $value, [
            '0' => '၀', '1' => '၁', '2' => '၂', '3' => '၃', '4' => '၄',
            '5' => '၅', '6' => '၆', '7' => '၇', '8' => '၈', '9' => '၉',
        ]);

        return [
            'certificate' => $certificate,
            'isMyanmar' => $language === 'my',
            'sasanaYear' => $asMyanmarNumerals($sasanaYear),
            'myanmarYear' => $asMyanmarNumerals($myanmarYear),
            'sasanaYearEn' => (string) $sasanaYear,
            'myanmarYearEn' => (string) $myanmarYear,
            'issueDate' => $issueDate->format('F j, Y'),
            'issueDateMyanmar' => $asMyanmarNumerals($issueDate->format('d-m-Y')),
            'logoDataUri' => $imageDataUri('images/dhammaschoollogo.png', 'image/png'),
            'signatureLeftDataUri' => $imageDataUri('images/certificates/signature-left.jpg', 'image/jpeg'),
            'signatureCenterDataUri' => $imageDataUri('images/certificates/signature-center.jpg', 'image/jpeg'),
            'signatureRightDataUri' => $imageDataUri('images/certificates/signature-right.jpg', 'image/jpeg'),
        ];
    }
}
