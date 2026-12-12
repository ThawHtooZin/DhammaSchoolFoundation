<!doctype html>
@php($isMyanmar = $certificate->donation->language === 'my')
<html lang="{{ $isMyanmar ? 'my' : 'en' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Donation Certificate · {{ $certificate->certificate_number }}</title>
    <style>
        :root { color-scheme: light; --green: #164d37; --gold: #b49a54; --ink: #252b27; }
        * { box-sizing: border-box; }
        body { margin: 0; background: #f0f1ed; color: var(--ink); font-family: Georgia, 'Times New Roman', serif; }
        body:lang(my) { font-family: 'Myanmar Text', 'Noto Sans Myanmar', sans-serif; }
        .actions { display: flex; justify-content: center; gap: .75rem; padding: 1.25rem; }
        .actions button, .actions a { border: 0; border-radius: .65rem; background: var(--green); color: white; cursor: pointer; font: 600 1rem Arial, sans-serif; padding: .85rem 1.3rem; text-decoration: none; }
        .paper { position: relative; display: flex; flex-direction: column; align-items: center; width: min(900px, calc(100% - 2rem)); min-height: 1120px; margin: 0 auto 2rem; padding: 4.5rem 4rem 3.5rem; overflow: hidden; background: #fffdf7; text-align: center; box-shadow: 0 18px 60px #243a2b24; }
        .paper::before, .paper::after { position: absolute; content: ''; pointer-events: none; }
        .paper::before { inset: 20px; border: 3px solid var(--gold); }
        .paper::after { inset: 29px; border: 1px solid #d7c993; }
        .corner { position: absolute; z-index: 1; width: 90px; height: 90px; border-color: var(--gold); opacity: .9; }
        .corner.tl { top: 22px; left: 22px; border-top: 7px double; border-left: 7px double; border-radius: 34px 0 0; }
        .corner.tr { top: 22px; right: 22px; border-top: 7px double; border-right: 7px double; border-radius: 0 34px 0 0; }
        .corner.bl { bottom: 22px; left: 22px; border-bottom: 7px double; border-left: 7px double; border-radius: 0 0 0 34px; }
        .corner.br { right: 22px; bottom: 22px; border-right: 7px double; border-bottom: 7px double; border-radius: 0 0 34px; }
        .content { position: relative; z-index: 2; display: flex; width: 100%; flex: 1; flex-direction: column; align-items: center; }
        .logo { width: 112px; height: 112px; object-fit: contain; }
        .foundation { margin: 1.15rem 0 0; color: var(--green); font: 600 1.2rem Arial, sans-serif; letter-spacing: .14em; text-transform: uppercase; }
        .rule { width: 86px; height: 2px; margin: 1.4rem auto; background: var(--gold); }
        h1 { margin: .25rem 0 0; color: var(--green); font-size: clamp(2.4rem, 6vw, 3.5rem); font-weight: 500; letter-spacing: .06em; }
        .eyebrow { margin: .7rem 0 0; color: #806b32; font: 600 .9rem Arial, sans-serif; letter-spacing: .24em; text-transform: uppercase; }
        .intro { margin: 3rem 0 .5rem; color: #555; font-size: 1.1rem; font-style: italic; }
        .donor { max-width: 100%; margin: .4rem 0 1.1rem; padding: 0 1rem .45rem; border-bottom: 1px solid #c9b36b; color: #1b3d2d; font-size: clamp(2rem, 5vw, 3.25rem); overflow-wrap: anywhere; }
        .message { max-width: 570px; margin: .2rem auto 0; color: #4c514e; font-size: 1.12rem; line-height: 1.8; }
        .date { margin: 2.3rem 0 0; color: #4f554f; font: 1rem Arial, sans-serif; }
        .date strong { color: var(--green); }
        .certificate-number { margin: .8rem 0 0; color: #7d817c; font: .8rem Arial, sans-serif; letter-spacing: .07em; }
        .signatures { display: grid; grid-template-columns: repeat(3, 1fr); width: 100%; gap: 1.3rem; margin-top: auto; padding-top: 4.5rem; }
        .signature { display: flex; min-width: 0; flex-direction: column; align-items: center; }
        .signature img { width: 100%; max-width: 180px; height: 72px; object-fit: contain; mix-blend-mode: multiply; }
        .signature-line { width: 90%; margin-top: .2rem; border-top: 1px solid #a8a28e; }
        .signature-label { margin-top: .65rem; color: #555b55; font: 600 .78rem Arial, sans-serif; letter-spacing: .04em; }
        @media (max-width: 600px) { .paper { min-height: 1000px; padding: 3.5rem 2rem 2.5rem; } .signatures { gap: .3rem; } .signature img { height: 56px; } .signature-label { font-size: .62rem; } }
        body.embedded { height: 100vh; overflow: hidden; background: #fff; }
        .embedded .paper { width: 100%; height: 100vh; min-height: 0; margin: 0; padding: 1.75rem 2rem 1.25rem; box-shadow: none; }
        .embedded .paper::before { inset: 10px; }
        .embedded .paper::after { inset: 17px; }
        .embedded .corner { width: 48px; height: 48px; }
        .embedded .corner.tl { top: 11px; left: 11px; border-width: 4px; }
        .embedded .corner.tr { top: 11px; right: 11px; border-width: 4px; }
        .embedded .corner.bl { bottom: 11px; left: 11px; border-width: 4px; }
        .embedded .corner.br { right: 11px; bottom: 11px; border-width: 4px; }
        .embedded .logo { width: 68px; height: 68px; }
        .embedded .foundation { margin: .25rem 0 0; font-size: .8rem; letter-spacing: .08em; }
        .embedded .rule { width: 58px; margin: .45rem auto; }
        .embedded .eyebrow { margin: .15rem 0 0; font-size: .7rem; }
        .embedded h1 { font-size: clamp(1.35rem, 3.5vh, 2rem); line-height: 1.25; }
        .embedded .intro { margin: .45rem 0 .2rem; font-size: .9rem; }
        .embedded .donor { margin: .25rem 0 .45rem; padding-bottom: .2rem; font-size: clamp(1.3rem, 3.5vh, 2rem); }
        .embedded .message { max-width: 540px; font-size: .82rem; line-height: 1.45; }
        .embedded .date { margin: .7rem 0 0; font-size: .78rem; }
        .embedded .certificate-number { margin: .35rem 0 0; font-size: .67rem; }
        .embedded .signatures { gap: .35rem; padding-top: .6rem; }
        .embedded .signature img { height: 44px; }
        .embedded .signature-label { margin-top: .25rem; font-size: .58rem; }
        @page { size: A4 portrait; margin: 0; }
        @media print { body { background: white; print-color-adjust: exact; -webkit-print-color-adjust: exact; } .actions { display: none; } .paper { width: 210mm; height: 297mm; min-height: 0; margin: 0; padding: 20mm 18mm 17mm; box-shadow: none; } }
    </style>
</head>
<body class="{{ $embedded ? 'embedded' : '' }}">
    @unless($embedded)
        <nav class="actions" aria-label="Certificate actions"><a href="{{ $downloadUrl }}">Download certificate</a></nav>
    @endunless
    <main class="paper">
        <span class="corner tl" aria-hidden="true"></span><span class="corner tr" aria-hidden="true"></span>
        <span class="corner bl" aria-hidden="true"></span><span class="corner br" aria-hidden="true"></span>
        <section class="content">
            <img class="logo" src="{{ asset('images/dhammaschoollogo.png') }}" alt="Dhamma School Foundation">
            <p class="foundation">{{ $isMyanmar ? 'ဓမ္မစကူးလ်ဖောင်ဒေးရှင်း' : 'Dhamma School Foundation' }}</p>
            <div class="rule" aria-hidden="true"></div>
            <p class="eyebrow">{{ $isMyanmar ? 'ကျေးဇူးတင်လွှာ' : 'With gratitude' }}</p>
            <h1>{{ $isMyanmar ? 'လှူဒါန်းမှုဂုဏ်ပြုလက်မှတ်' : 'Donation Certificate' }}</h1>
            <p class="intro">{{ $isMyanmar ? 'ဤဂုဏ်ပြုလက်မှတ်ကို' : 'This certificate is presented to' }}</p>
            <p class="donor">{{ $certificate->donation->donor_name }}</p>
            <p class="message">{{ $isMyanmar ? 'ဓမ္မပညာရေးနှင့် နောင်လာမည့် မျိုးဆက်များကို ပံ့ပိုးကူညီလှူဒါန်းမှုအတွက် ဂုဏ်ပြုအပ်ပါသည်။' : 'In recognition of your generous contribution in support of Dhamma education and future generations.' }}</p>
            <p class="date">{{ $isMyanmar ? 'ထုတ်ပေးသည့်နေ့' : 'Issued on' }} <strong>{{ $certificate->issued_at->format('F j, Y') }}</strong></p>
            <p class="certificate-number">{{ $isMyanmar ? 'လက်မှတ်အမှတ်' : 'Certificate' }} {{ $certificate->certificate_number }}</p>
            <div class="signatures" aria-label="Foundation signatures">
                <div class="signature"><img src="{{ asset('images/certificates/signature-left.jpg') }}" alt=""><span class="signature-line"></span><span class="signature-label">{{ $isMyanmar ? 'ဖောင်ဒေးရှင်းကိုယ်စားလှယ်' : 'Foundation Representative' }}</span></div>
                <div class="signature"><img src="{{ asset('images/certificates/signature-center.jpg') }}" alt=""><span class="signature-line"></span><span class="signature-label">{{ $isMyanmar ? 'တာဝန်ရှိသူ' : 'Authorized Signatory' }}</span></div>
                <div class="signature"><img src="{{ asset('images/certificates/signature-right.jpg') }}" alt=""><span class="signature-line"></span><span class="signature-label">{{ $isMyanmar ? 'ဖောင်ဒေးရှင်းကိုယ်စားလှယ်' : 'Foundation Representative' }}</span></div>
            </div>
        </section>
    </main>
</body>
</html>
