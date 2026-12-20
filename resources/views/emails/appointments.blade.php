{{-- <x-mail::message>
# Introduction {{ $name }}

The body of your message.

<x-mail::button:url="''">
Button Text
</x-mail::button:url=>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message> --}}


<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تأكيد حجز الموعد الطبي</title>
</head>
<body style="margin:0; padding:24px 12px; background-color:#f1f5f9; color:#1e293b; font-family:Tahoma,Arial,sans-serif; direction:rtl;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px; border-collapse:separate; border-spacing:0; background-color:#ffffff; border:1px solid #e2e8f0; border-radius:16px; overflow:hidden;">
                    <tr>
                        <td align="center" style="padding:28px 24px; background-color:#ecfeff; border-bottom:1px solid #cffafe;">
                            <img src="{{ $message->embed(public_path('Dashboard/img/brand/favicon.png')) }}" width="64" height="64" alt="شعار المستشفى" style="display:block; width:64px; height:64px; border:0; border-radius:14px;">
                            <p style="margin:12px 0 0; color:#0f766e; font-size:17px; font-weight:bold;">إدارة المستشفيات والخدمات الطبية</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px 28px 12px;">
                            <p style="margin:0 0 12px; color:#0f766e; font-size:14px; font-weight:bold;">تم تأكيد الموعد</p>
                            <h1 style="margin:0 0 12px; color:#0f172a; font-size:24px; line-height:1.5;">مرحباً {{ $appointment->name }}</h1>
                            <p style="margin:0; color:#475569; font-size:15px; line-height:1.9;">يسعدنا إبلاغك بأنه تم تأكيد حجز موعدك الطبي. نرجو مراجعة تفاصيل الموعد التالية:</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:16px 28px 8px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse; background-color:#f0fdfa; border:1px solid #ccfbf1; border-radius:12px;">
                                <tr>
                                    <td align="center" style="padding:18px 16px;">
                                        <p style="margin:0 0 8px; color:#0f766e; font-size:13px; font-weight:bold;">تاريخ ووقت الموعد</p>
                                        <p dir="ltr" style="margin:0; color:#134e4a; font-size:19px; font-weight:bold;">
                                            {{ \Carbon\Carbon::parse($appointment->appointment)->format('d/m/Y') }}
                                            &nbsp;|&nbsp;
                                            {{ \Carbon\Carbon::parse($appointment->appointment)->format('h:i A') }}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 28px 28px;">
                            <h2 style="margin:0 0 12px; color:#0f172a; font-size:16px;">تفاصيل الحجز</h2>
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse; font-size:14px;">
                                <tr>
                                    <td style="padding:11px 12px; color:#64748b; border-bottom:1px solid #e2e8f0;">اسم المريض</td>
                                    <td style="padding:11px 12px; color:#1e293b; font-weight:bold; border-bottom:1px solid #e2e8f0;">{{ $appointment->name }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:11px 12px; color:#64748b; border-bottom:1px solid #e2e8f0;">اسم الطبيب</td>
                                    <td style="padding:11px 12px; color:#1e293b; font-weight:bold; border-bottom:1px solid #e2e8f0;">{{ $appointment->doctor?->name ?? 'غير محدد' }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:11px 12px; color:#64748b; border-bottom:1px solid #e2e8f0;">القسم</td>
                                    <td style="padding:11px 12px; color:#1e293b; border-bottom:1px solid #e2e8f0;">{{ $appointment->section?->name ?? 'غير محدد' }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:11px 12px; color:#64748b; border-bottom:1px solid #e2e8f0;">البريد الإلكتروني</td>
                                    <td dir="ltr" align="right" style="padding:11px 12px; color:#1e293b; border-bottom:1px solid #e2e8f0;">{{ $appointment->email }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:11px 12px; color:#64748b; border-bottom:1px solid #e2e8f0;">رقم الهاتف</td>
                                    <td dir="ltr" align="right" style="padding:11px 12px; color:#1e293b; border-bottom:1px solid #e2e8f0;">{{ $appointment->phone }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:11px 12px; color:#64748b;">حالة الحجز</td>
                                    <td style="padding:11px 12px; color:#0f766e; font-weight:bold;">مؤكد</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:18px 24px; background-color:#f8fafc; border-top:1px solid #e2e8f0;">
                            <p style="margin:0 0 6px; color:#475569; font-size:13px; line-height:1.8;">نتمنى لك دوام الصحة والعافية.</p>
                            <p style="margin:0; color:#94a3b8; font-size:12px;">يرجى الاحتفاظ بهذه الرسالة للرجوع إلى تفاصيل موعدك.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
