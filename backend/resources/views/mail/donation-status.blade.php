<!doctype html>
<html lang="{{ $locale ?? 'en' }}">
<body style="font-family:Arial,sans-serif;color:#26352c;line-height:1.6">
    <h1 style="color:#164d37;font-size:22px">{{ $greeting }}</h1>
    <p>{{ $body }}</p>
    @if($reason)<p>{{ $reason }}</p>@endif
    @if($slipUrl)<p><a href="{{ $slipUrl }}" style="display:inline-block;background:#164d37;color:white;padding:12px 18px;border-radius:8px;text-decoration:none">View payment slip</a></p>@endif
    @if($certificateDownloadUrls)
        @foreach($certificateDownloadUrls as $language => $url)
            <p><a href="{{ $url }}" style="display:inline-block;background:#164d37;color:white;padding:12px 18px;border-radius:8px;text-decoration:none">{{ $language === 'my' ? 'မြန်မာ ဂုဏ်ပြုလက်မှတ် (JPG)' : 'English certificate (JPG)' }}</a></p>
        @endforeach
    @elseif($certificateUrl)
        <p><a href="{{ $certificateUrl }}" style="display:inline-block;background:#164d37;color:white;padding:12px 18px;border-radius:8px;text-decoration:none">{{ $certificateLabel }}</a></p>
    @endif
    <p>{{ $thanks }}</p>
</body>
</html>
