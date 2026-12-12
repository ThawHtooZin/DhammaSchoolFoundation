<?xml version="1.0" encoding="UTF-8"?>
<svg xmlns="http://www.w3.org/2000/svg" width="794" height="1123" viewBox="0 0 794 1123" role="img" aria-labelledby="title description">
    <title id="title">{{ $isMyanmar ? 'လှူဒါန်းမှုဂုဏ်ပြုလက်မှတ်' : 'Donation Certificate' }}</title>
    <desc id="description">{{ $certificate->donation->donor_name }} · {{ $certificate->issued_at->format('F j, Y') }}</desc>
    <rect width="794" height="1123" fill="#fffdf7" />
    <rect x="25" y="25" width="744" height="1073" fill="none" stroke="#b49a54" stroke-width="4" />
    <rect x="38" y="38" width="718" height="1047" fill="none" stroke="#d7c993" stroke-width="1.5" />
    <path d="M48 150V48h102 M644 48h102v102 M48 973v102h102 M644 1075h102V973" fill="none" stroke="#b49a54" stroke-width="7" />
    <path d="M58 142V58h84 M652 58h84v84 M58 981v84h84 M652 1065h84v-84" fill="none" stroke="#d7c993" stroke-width="2" />
    <image href="{{ $logoDataUri }}" x="341" y="75" width="112" height="112" preserveAspectRatio="xMidYMid meet" />
    <text x="397" y="225" text-anchor="middle" fill="#164d37" font-family="Arial, sans-serif" font-size="20" font-weight="700" letter-spacing="2">{{ $isMyanmar ? 'ဓမ္မစကူးလ်ဖောင်ဒေးရှင်း' : 'DHAMMA SCHOOL FOUNDATION' }}</text>
    <path d="M338 254h118" stroke="#b49a54" stroke-width="2" />
    <text x="397" y="311" text-anchor="middle" fill="#806b32" font-family="Georgia, serif" font-size="15" font-weight="700" letter-spacing="3">{{ $isMyanmar ? 'ကျေးဇူးတင်လွှာ' : 'WITH GRATITUDE' }}</text>
    <text x="397" y="382" text-anchor="middle" fill="#164d37" font-family="Georgia, 'Myanmar Text', 'Noto Sans Myanmar', serif" font-size="42">{{ $isMyanmar ? 'လှူဒါန်းမှုဂုဏ်ပြုလက်မှတ်' : 'Donation Certificate' }}</text>
    <text x="397" y="456" text-anchor="middle" fill="#555" font-family="Georgia, 'Myanmar Text', serif" font-size="21" font-style="italic">{{ $isMyanmar ? 'ဤဂုဏ်ပြုလက်မှတ်ကို' : 'This certificate is presented to' }}</text>
    <text x="397" y="535" text-anchor="middle" fill="#1b3d2d" font-family="Georgia, 'Myanmar Text', serif" font-size="40" textLength="620" lengthAdjust="spacingAndGlyphs">{{ $certificate->donation->donor_name }}</text>
    <path d="M122 555h550" stroke="#c9b36b" stroke-width="1.5" />
    @if ($isMyanmar)
        <text x="397" y="623" text-anchor="middle" fill="#4c514e" font-family="Arial, 'Myanmar Text', 'Noto Sans Myanmar', sans-serif" font-size="20">ဓမ္မပညာရေးနှင့် နောင်လာမည့် မျိုးဆက်များကို</text>
        <text x="397" y="659" text-anchor="middle" fill="#4c514e" font-family="Arial, 'Myanmar Text', 'Noto Sans Myanmar', sans-serif" font-size="20">ပံ့ပိုးကူညီလှူဒါန်းမှုအတွက် ဂုဏ်ပြုအပ်ပါသည်။</text>
        <text x="397" y="737" text-anchor="middle" fill="#4f554f" font-family="Arial, 'Myanmar Text', sans-serif" font-size="18">ထုတ်ပေးသည့်နေ့: {{ $certificate->issued_at->format('F j, Y') }}</text>
        <text x="397" y="783" text-anchor="middle" fill="#7d817c" font-family="Arial, 'Myanmar Text', sans-serif" font-size="15">လက်မှတ်အမှတ် {{ $certificate->certificate_number }}</text>
    @else
        <text x="397" y="623" text-anchor="middle" fill="#4c514e" font-family="Georgia, serif" font-size="20">In recognition of your generous contribution in support of</text>
        <text x="397" y="659" text-anchor="middle" fill="#4c514e" font-family="Georgia, serif" font-size="20">Dhamma education and future generations.</text>
        <text x="397" y="737" text-anchor="middle" fill="#4f554f" font-family="Arial, sans-serif" font-size="18">Issued on {{ $certificate->issued_at->format('F j, Y') }}</text>
        <text x="397" y="783" text-anchor="middle" fill="#7d817c" font-family="Arial, sans-serif" font-size="15">Certificate {{ $certificate->certificate_number }}</text>
    @endif
    <image href="{{ $signatureLeftDataUri }}" x="95" y="869" width="190" height="85" preserveAspectRatio="xMidYMid meet" />
    <image href="{{ $signatureCenterDataUri }}" x="302" y="869" width="190" height="85" preserveAspectRatio="xMidYMid meet" />
    <image href="{{ $signatureRightDataUri }}" x="509" y="869" width="190" height="85" preserveAspectRatio="xMidYMid meet" />
    <path d="M98 963h184 M305 963h184 M512 963h184" stroke="#a8a28e" stroke-width="1.5" />
    @if ($isMyanmar)
        <text x="190" y="993" text-anchor="middle" fill="#555b55" font-family="Arial, 'Myanmar Text', sans-serif" font-size="13">ဖောင်ဒေးရှင်းကိုယ်စားလှယ်</text>
        <text x="397" y="993" text-anchor="middle" fill="#555b55" font-family="Arial, 'Myanmar Text', sans-serif" font-size="13">တာဝန်ရှိသူ</text>
        <text x="604" y="993" text-anchor="middle" fill="#555b55" font-family="Arial, 'Myanmar Text', sans-serif" font-size="13">ဖောင်ဒေးရှင်းကိုယ်စားလှယ်</text>
    @else
        <text x="190" y="993" text-anchor="middle" fill="#555b55" font-family="Arial, sans-serif" font-size="13">Foundation Representative</text>
        <text x="397" y="993" text-anchor="middle" fill="#555b55" font-family="Arial, sans-serif" font-size="13">Authorized Signatory</text>
        <text x="604" y="993" text-anchor="middle" fill="#555b55" font-family="Arial, sans-serif" font-size="13">Foundation Representative</text>
    @endif
</svg>
