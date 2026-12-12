@extends('admin.layouts.app')
@section('title', 'School Register')
@section('page-title', 'School Register Details')
@section('content')
    <div class="page-heading screen-only">
        <div><h1>{{ $submission->school_name }}</h1><p>Submitted {{ $submission->created_at->format('Y-m-d H:i') }}</p></div>
        <div class="actions"><a class="button" href="{{ route('admin.school-registers.index') }}">Back to school registers</a><button class="button button-primary" type="button" onclick="window.print()">Print both pages</button></div>
    </div>
    <article class="paper-page application-sheet" aria-label="School application">
        <header class="document-intro"><p>သို့</p><p class="document-title">မေတ္တာကျောင်း မှတ်ပုံတင်လျှောက်လွှာ (ပုံစံ)</p><p>သဒ္ဓါတရားနှင့် အသိပညာတိုးပွားစေရန်</p><p>ဓမ္မပညာရေးအောင်မြင်စွာ သင်ကြားနိုင်ရန်</p></header>
        <p class="document-date">နေ့စွဲ <span>{{ $submission->application_date->format('Y-m-d') }}</span></p>
        <div class="application-copy">
            <p>အကြောင်းအရာ ။ ။ {{ $submission->academic_year }} ပညာသင်နှစ်တွင် မှတ်ပုံတင်ထားသော မေတ္တာကျောင်းများစာရင်း။</p>
            <p>အထက်ပါအကြောင်းအရာနှင့်ပတ်သက်၍ <u>{{ $submission->school_name }}</u> ကျောင်းသည်</p>
            <p>@if ($submission->village)<u>{{ $submission->village }}</u> ကျေးရွာ၊ @endif<u>{{ $submission->township }}</u> မြို့နယ်၊ <u>{{ $submission->state_region }}</u> တိုင်း/ပြည်နယ်</p>
            <p><u>{{ $submission->established_year }}</u> ခုနှစ်မှ စတင်၍ အတန်း <u>{{ $submission->class_count }}</u> တန်း၊ ကျောင်းသား/ကျောင်းသူ စုစုပေါင်း <u>{{ $submission->student_count }}</u> ဦးရှိ၍ ဖွင့်လှစ်ထားသော မေတ္တာကျောင်း ဖြစ်ပါသည်။</p>
        </div>
        <div class="signature-details">
            <div><span>{{ $submission->signatory_role ?: 'ကျောင်းတာဝန်ခံ' }}</span></div>
            <div class="signature-row"><img src="{{ route('admin.school-registers.signature', $submission) }}" alt="လက်မှတ်ပုံ"><span>လက်မှတ်</span></div>
            <div><span>{{ $submission->signatory_name }}</span><span>ကျောင်းတာဝန်ခံ အမည်</span></div>
            <div><span>{{ $submission->signatory_role }}</span><span>ကျောင်းတာဝန်ခံ ရာထူး</span></div>
            <div><span>{{ $submission->school_address }}</span><span>လိပ်စာ</span></div>
            <div><span>{{ $submission->phone }}</span><span>ဖုန်းနံပါတ်</span></div>
        </div>
    </article>
    <article class="paper-page register-sheet" aria-label="Class register">
        <h2>2026 - 2027 အတန်းစဉ်လိုက် ကျောင်းသား / ကျောင်းသူစာရင်း</h2><p class="register-school">{{ $submission->school_name }}</p>
        <table class="register-table">
            <thead><tr><th rowspan="2">စဉ်</th><th rowspan="2">အတန်း</th><th colspan="3">ကျောင်းသားဦးရေ</th><th rowspan="2">ဆရာအမည်</th><th rowspan="2">သင်တန်းဆင်း ဆရာဖြစ် / မဖြစ်</th><th rowspan="2">မှတ်ချက်</th></tr><tr><th>ကျား</th><th>မ</th><th>ပေါင်း</th></tr></thead>
            <tbody>@foreach ($submission->rows as $row)<tr><td>{{ $loop->iteration }}</td><td>{{ $row->class_name }}</td><td>{{ $row->male_student_count }}</td><td>{{ $row->female_student_count }}</td><td>{{ $row->total_student_count }}</td><td>{{ $row->teacher_name }}</td><td>{{ $row->teacher_training_status }}</td><td>{{ $row->remarks }}</td></tr>@endforeach</tbody>
        </table>
        <div class="register-approval"><p>လက်မှတ် <span>{{ $submission->signatory_name }}</span></p><p>အမည် <span>{{ $submission->signatory_name }}</span></p><p>ရက်စွဲ <span>{{ $submission->application_date->format('Y-m-d') }}</span></p><p>မေတ္တာကျောင်းကျောင်းကော်မတီ <span>{{ $submission->signatory_role }}</span></p><p>ရာထူး <span>{{ $submission->signatory_role }}</span></p></div>
    </article>
@endsection
@push('styles')
<style>
.paper-page{margin:0 auto 28px;padding:34px 42px;max-width:1100px;background:#fff;color:#111;border:1px solid #e5e7eb}.document-intro{font-size:17px;line-height:2.1}.document-intro p{margin:0 0 10px}.document-title{font-weight:700}.document-date{text-align:right;margin:24px 0 28px}.document-date span{display:inline-block;min-width:180px;border-bottom:1px dotted #333;text-align:center}.application-copy{font-size:17px;line-height:2.2}.application-copy p{margin:15px 0}.application-copy u{padding:0 8px;text-decoration-style:dotted;text-underline-offset:5px}.signature-details{display:grid;gap:10px;width:min(440px,100%);margin:58px 0 0 auto;font-size:15px}.signature-details>div{display:grid;grid-template-columns:minmax(0,1fr) 120px;align-items:center;min-height:32px;gap:14px}.signature-details>div>span:last-child{text-align:right}.signature-row img{height:42px;width:112px;object-fit:contain}.register-sheet h2{text-align:center;font-size:19px;margin:0 0 10px}.register-school{text-align:center;margin:0 0 24px}.register-table{table-layout:fixed;text-align:center;border:1px solid #333}.register-table th,.register-table td{border:1px solid #333;padding:8px 5px;background:#fff;color:#111;font-size:12px;letter-spacing:normal;text-transform:none;vertical-align:middle}.register-table th{font-weight:600}.register-table tbody td{height:44px;overflow-wrap:anywhere}.register-approval{width:38%;margin:48px 0 0 auto;display:grid;gap:12px}.register-approval p{display:grid;grid-template-columns:1fr 1.5fr;margin:0}.register-approval span{border-bottom:1px dotted #333;min-height:22px}
@page application{size:A4 portrait;margin:14mm}@page register{size:A4 landscape;margin:10mm}
@media print{body{background:#fff!important;color:#111!important}.admin-shell{display:block!important}.admin-sidebar,.admin-topbar,.screen-only{display:none!important}.admin-main,.admin-content{width:100%!important;max-width:none!important;margin:0!important;padding:0!important}.paper-page{max-width:none!important;width:100%!important;margin:0!important;padding:0!important;border:0!important;box-shadow:none!important;break-inside:avoid}.application-sheet{page:application;break-after:page;page-break-after:always}.register-sheet{page:register;break-before:page;page-break-before:always}.application-copy{font-size:15px}.document-intro{font-size:15px}.signature-details{margin-top:38px}.register-table th,.register-table td{font-size:10px;padding:6px 3px}.register-table tbody td{height:38px}.register-approval{margin-top:28px}}
</style>
@endpush
