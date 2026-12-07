<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Portfolio Inquiry</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f8fafc; color: #0f172a; margin: 0; padding: 24px;">
    <div style="max-width: 640px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden;">
        <div style="background: #0f172a; color: #ffffff; padding: 20px 24px;">
            <h2 style="margin: 0; font-size: 20px;">New Portfolio Direct Inquiry</h2>
            <p style="margin: 6px 0 0; font-size: 13px; color: #94a3b8;">Received from bolaeshaq.infinitsmart.com</p>
        </div>

        <div style="padding: 24px;">
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
                <tr>
                    <td style="padding: 8px 0; font-weight: bold; width: 140px; color: #475569;">Client Name:</td>
                    <td style="padding: 8px 0;">{{ $inquiry['name'] }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; font-weight: bold; color: #475569;">Work Email:</td>
                    <td style="padding: 8px 0;"><a href="mailto:{{ $inquiry['email'] }}" style="color: #0284c7;">{{ $inquiry['email'] }}</a></td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; font-weight: bold; color: #475569;">Subject / Scope:</td>
                    <td style="padding: 8px 0;">{{ !empty($inquiry['subject']) ? $inquiry['subject'] : 'General Technical Inquiry' }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; font-weight: bold; color: #475569;">Submitted At:</td>
                    <td style="padding: 8px 0;">{{ now()->setTimezone('Africa/Cairo')->format('Y-m-d h:i A') }} (Cairo)</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; font-weight: bold; color: #475569;">IP Address:</td>
                    <td style="padding: 8px 0;">{{ $inquiry['ip'] ?? 'N/A' }}</td>
                </tr>
            </table>

            <div style="background: #f1f5f9; border-left: 4px solid #0284c7; padding: 16px; border-radius: 6px;">
                <div style="font-weight: bold; margin-bottom: 8px; color: #0f172a;">Message / Technical Requirements:</div>
                <div style="white-space: pre-line; line-height: 1.6; color: #334155;">{{ $inquiry['message'] }}</div>
            </div>

            <p style="margin-top: 20px; font-size: 13px; color: #64748b;">
                Tip: You can reply directly to this email to respond to <strong>{{ $inquiry['name'] }}</strong>.
            </p>
        </div>
    </div>
</body>
</html>
