<svg xmlns="http://www.w3.org/2000/svg" width="794" height="1123" viewBox="0 0 794 1123" preserveAspectRatio="xMidYMid meet" role="img" aria-labelledby="title description">
    <title id="title">{{ $isMyanmar ? 'အလှူရှင် ဂုဏ်ပြုလွှာ' : 'Donor Recognition Certificate' }}</title>
    <desc id="description">{{ $certificate->donation->donor_name }} · {{ $issueDate }}</desc>
    <defs>
        <pattern id="ornament" width="32" height="32" patternUnits="userSpaceOnUse">
            <rect width="32" height="32" fill="#e9dfb8" />
            <path d="M16 32C16 24 7 23 7 16c0-5 4-8 8-6 4 2 2 7-2 6m3 16c0-8 9-9 9-16 0-5-4-8-8-6-4 2-2 7 2 6M0 16c8 0 9-9 16-9 5 0 8 4 6 8-2 4-7 2-6-2M32 16c-8 0-9-9-16-9-5 0-8 4-6 8 2 4 7 2 6-2" fill="none" stroke="#987b32" stroke-width="1.7" />
            <circle cx="16" cy="16" r="2" fill="#987b32" />
        </pattern>
    </defs>
    <rect width="794" height="1123" fill="#fffdf8" />
    <rect x="13" y="13" width="768" height="1097" fill="url(#ornament)" stroke="#80672c" stroke-width="2" />
    <rect x="43" y="43" width="708" height="1037" fill="#fffdf8" stroke="#8f7534" stroke-width="2" />
    <rect x="51" y="51" width="692" height="1021" fill="none" stroke="#c5ad65" stroke-width="1.4" />
    <path d="M52 177V52h125M617 52h125v125M52 946v125h125M617 1071h125V946" fill="none" stroke="#8f7534" stroke-width="4" />
    <circle cx="52" cy="52" r="11" fill="#c5ad65" stroke="#80672c" stroke-width="2" />
    <circle cx="742" cy="52" r="11" fill="#c5ad65" stroke="#80672c" stroke-width="2" />
    <circle cx="52" cy="1071" r="11" fill="#c5ad65" stroke="#80672c" stroke-width="2" />
    <circle cx="742" cy="1071" r="11" fill="#c5ad65" stroke="#80672c" stroke-width="2" />

    <text x="66" y="82" text-anchor="start" fill="#181511" font-family="'Myanmar Text','Noto Sans Myanmar',sans-serif" font-size="14" font-weight="700">{{ $isMyanmar ? 'သာသနာသက္ကရာဇ်' : 'Sasana Era' }} {{ $isMyanmar ? $sasanaYear : $sasanaYearEn }}</text>
    <text x="728" y="82" text-anchor="end" fill="#181511" font-family="'Myanmar Text','Noto Sans Myanmar',sans-serif" font-size="14" font-weight="700">{{ $isMyanmar ? 'မြန်မာသက္ကရာဇ်' : 'Myanmar Era' }} {{ $isMyanmar ? $myanmarYear : $myanmarYearEn }}</text>

    <image href="{{ $logoDataUri }}" x="288" y="93" width="218" height="205" preserveAspectRatio="xMidYMid meet" />
    @if ($isMyanmar)
        <text x="400" y="366" text-anchor="middle" fill="#302416" font-family="'Myanmar Text','Noto Sans Myanmar',sans-serif" font-size="31" font-weight="700">ဓမ္မစကူးလ်ဖောင်ဒေးရှင်း(ဗဟို)</text>
        <text x="397" y="363" text-anchor="middle" fill="#d4b44f" stroke="#74352d" stroke-width="1.4" paint-order="stroke fill" font-family="'Myanmar Text','Noto Sans Myanmar',sans-serif" font-size="31" font-weight="700">ဓမ္မစကူးလ်ဖောင်ဒေးရှင်း(ဗဟို)</text>
        <text x="400" y="417" text-anchor="middle" fill="#302416" font-family="'Myanmar Text','Noto Sans Myanmar',sans-serif" font-size="34" font-weight="700">မွန်မြတ်ဖြူစင် ကုသိုလ်ရှင် ဂုဏ်ပြုလွှာ</text>
        <text x="397" y="414" text-anchor="middle" fill="#d4b44f" stroke="#74352d" stroke-width="1.4" paint-order="stroke fill" font-family="'Myanmar Text','Noto Sans Myanmar',sans-serif" font-size="34" font-weight="700">မွန်မြတ်ဖြူစင် ကုသိုလ်ရှင် ဂုဏ်ပြုလွှာ</text>
        <text x="397" y="460" text-anchor="middle" fill="#201b16" font-family="'Myanmar Text','Noto Sans Myanmar',sans-serif" font-size="14" font-weight="600">
            <tspan x="397" dy="0">ဓမ္မစကူးလ်ဖောင်ဒေးရှင်း၏ ရည်မှန်းချက်ဖြစ်သော ဗုဒ္ဓသာသနာတော်နှင့်</tspan>
            <tspan x="397" dy="21">နိုင်ငံတော် အတွက် သားကောင်းရတနာ၊ သမီးကောင်းရတနာများ ပေါ်ထွန်းလာပြီး</tspan>
            <tspan x="397" dy="21">ငြိမ်းချမ်းသာယာသော လူ့အဖွဲ့အစည်းတစ်ရပ် ဖြစ်ပေါ်လာရေးနှင့် ရန်ကုန်တိုင်း</tspan>
            <tspan x="397" dy="21">ဒေသကြီးအတွင်းရှိ ဓမ္မစကူးလ်ကျောင်း များ အရည်အသွေး ပြည့်မီ၍ရေရှည်</tspan>
            <tspan x="397" dy="21">တည်တံ့ဖွံ့ဖြိုးတိုးတက်လာစေရေးအတွက် ဆောင်ရွက်မည့် လုပ်ငန်းစဉ်များတွင်</tspan>
            <tspan x="397" dy="21">လိုအပ်ရာ အသုံးပြုနိုင်ရန် ပါရမီဖြည့် လှူဒါန်းပေးပါသော ဖော်ပြပါ အလှူရှင်များအား</tspan>
            <tspan x="397" dy="21">ရန်ကုန်တိုင်းဒေသကြီးဓမ္မစကူးလ် ကော်မတီ၏ “မွန်မြတ်ဖြူစင် ကုသိုလ်ရှင်" အဖြစ်</tspan>
            <tspan x="397" dy="21">ထာဝရမှတ်တမ်းတင်ဂုဏ်ပြုအပ်ပါသည်။</tspan>
        </text>
        <text x="83" y="682" text-anchor="start" fill="#201b16" font-family="'Myanmar Text','Noto Sans Myanmar',sans-serif" font-size="18">အလှူရှင်အမည် —</text>
        <text x="397" y="682" text-anchor="middle" fill="#17120e" font-family="'Myanmar Text','Noto Sans Myanmar',sans-serif" font-size="19" font-weight="700">{{ $certificate->donation->donor_name }}</text>
        <path d="M300 693h365" stroke="#4d4638" stroke-width="1.2" />
        <text x="83" y="738" text-anchor="start" fill="#201b16" font-family="'Myanmar Text','Noto Sans Myanmar',sans-serif" font-size="18">နေရပ် —</text>
        <path d="M184 743h480" stroke="#4d4638" stroke-width="1.2" />
        <text x="83" y="790" text-anchor="start" fill="#201b16" font-family="'Myanmar Text','Noto Sans Myanmar',sans-serif" font-size="18">ရက်စွဲ — {{ $issueDateMyanmar }}</text>
    @else
        <text x="400" y="366" text-anchor="middle" fill="#302416" font-family="Georgia,serif" font-size="30" font-weight="700">DHAMMA SCHOOL FOUNDATION</text>
        <text x="397" y="363" text-anchor="middle" fill="#d4b44f" stroke="#74352d" stroke-width="1.4" paint-order="stroke fill" font-family="Georgia,serif" font-size="30" font-weight="700">DHAMMA SCHOOL FOUNDATION</text>
        <text x="400" y="417" text-anchor="middle" fill="#302416" font-family="Georgia,serif" font-size="34" font-weight="700">DONOR RECOGNITION</text>
        <text x="397" y="414" text-anchor="middle" fill="#d4b44f" stroke="#74352d" stroke-width="1.4" paint-order="stroke fill" font-family="Georgia,serif" font-size="34" font-weight="700">DONOR RECOGNITION</text>
        <text x="397" y="480" text-anchor="middle" fill="#201b16" font-family="Georgia,serif" font-size="18" font-weight="600">In recognition of your generous support for</text>
        <text x="397" y="514" text-anchor="middle" fill="#201b16" font-family="Georgia,serif" font-size="18" font-weight="600">Dhamma education and future generations.</text>
        <text x="83" y="590" text-anchor="start" fill="#201b16" font-family="Georgia,serif" font-size="18">Donor name —</text>
        <text x="397" y="590" text-anchor="middle" fill="#17120e" font-family="Georgia,serif" font-size="19" font-weight="700">{{ $certificate->donation->donor_name }}</text>
        <path d="M300 601h365" stroke="#4d4638" stroke-width="1.2" />
        <text x="83" y="650" text-anchor="start" fill="#201b16" font-family="Georgia,serif" font-size="18">Location —</text>
        <path d="M184 655h480" stroke="#4d4638" stroke-width="1.2" />
        <text x="83" y="710" text-anchor="start" fill="#201b16" font-family="Georgia,serif" font-size="18">Date — {{ $issueDate }}</text>
    @endif

    <image href="{{ $signatureLeftDataUri }}" x="91" y="{{ $isMyanmar ? 917 : 873 }}" width="178" height="76" preserveAspectRatio="xMidYMid meet" />
    <image href="{{ $signatureCenterDataUri }}" x="308" y="{{ $isMyanmar ? 917 : 873 }}" width="178" height="76" preserveAspectRatio="xMidYMid meet" />
    <image href="{{ $signatureRightDataUri }}" x="525" y="{{ $isMyanmar ? 917 : 873 }}" width="178" height="76" preserveAspectRatio="xMidYMid meet" />
    <path d="M91 {{ $isMyanmar ? 998 : 954 }}h178 M308 {{ $isMyanmar ? 998 : 954 }}h178 M525 {{ $isMyanmar ? 998 : 954 }}h178" stroke="#28231b" stroke-width="1.5" />
    @if ($isMyanmar)
        <text x="180" y="1030" text-anchor="middle" fill="#201b16" font-family="'Myanmar Text','Noto Sans Myanmar',sans-serif" font-size="13" font-weight="600">အဖွဲ့အစည်းကိုယ်စား</text>
        <text x="397" y="1030" text-anchor="middle" fill="#201b16" font-family="'Myanmar Text','Noto Sans Myanmar',sans-serif" font-size="13" font-weight="600">တာဝန်ရှိသူ</text>
        <text x="614" y="1030" text-anchor="middle" fill="#201b16" font-family="'Myanmar Text','Noto Sans Myanmar',sans-serif" font-size="13" font-weight="600">အဖွဲ့အစည်းကိုယ်စား</text>
    @else
        <text x="180" y="986" text-anchor="middle" fill="#201b16" font-family="Georgia,serif" font-size="13" font-weight="600">Foundation Representative</text>
        <text x="397" y="986" text-anchor="middle" fill="#201b16" font-family="Georgia,serif" font-size="13" font-weight="600">Authorized Signatory</text>
        <text x="614" y="986" text-anchor="middle" fill="#201b16" font-family="Georgia,serif" font-size="13" font-weight="600">Foundation Representative</text>
    @endif
</svg>
