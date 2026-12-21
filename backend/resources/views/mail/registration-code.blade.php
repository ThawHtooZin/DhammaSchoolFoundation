<!doctype html>
<html lang="{{ $locale }}">
<body style="margin:0;padding:24px 12px;font-family:Arial,'Noto Sans Myanmar','Myanmar Text',sans-serif;color:#26352c;background:#ffffff;">
    <table role="presentation" cellpadding="0" cellspacing="0" style="width:100%;max-width:560px;margin:0 auto;">
        <tr>
            <td style="padding:16px 0;">
                <h1 style="margin:0 0 20px;color:#164d37;font-size:26px;line-height:1.5;">{{ $subject }}</h1>
                <p style="margin:0 0 20px;padding:18px 12px;background:#eaf4ed;border-radius:8px;color:#164d37;font-size:40px;font-weight:700;line-height:1.3;text-align:center;">{{ $code }}</p>
                <p style="margin:0 0 16px;font-size:22px;line-height:1.6;">{{ $expiry }}</p>
                <p style="margin:0;font-size:20px;line-height:1.6;">{{ $ignore }}</p>
            </td>
        </tr>
    </table>
</body>
</html>
