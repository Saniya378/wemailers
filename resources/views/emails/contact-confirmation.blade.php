<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Inquiry Received — WeMailers Pvt. Ltd.</title>
</head>
<body style="margin: 0; padding: 24px; background-color: #F5F5F5; font-family: Arial, sans-serif; color: #111827; line-height: 1.6;">
    <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #E5E7EB;">
        <tr>
            <td style="background-color: #111827; padding: 24px 32px; color: #ffffff; border-bottom: 3px solid #B91C1C;">
                <p style="margin: 0; font-size: 18px; font-weight: bold;">WeMailers Pvt. Ltd.</p>
                <p style="margin: 4px 0 0; font-size: 12px; color: #FCA5A5; text-transform: uppercase; letter-spacing: 1px;">Marketing That Connects</p>
            </td>
        </tr>
        <tr>
            <td style="padding: 32px;">
                <h1 style="margin: 0 0 16px; font-size: 20px; color: #111827;">Thank you for contacting WeMailers, {{ $inquiry['name'] }}.</h1>
                <p style="margin: 0 0 16px; font-size: 15px; color: #374151;">
                    We have received your inquiry regarding <strong>{{ $inquiry['service_interest'] }}</strong>. Our team will review your project details and follow up with next steps.
                </p>

                <div style="background-color: #F5F5F5; border-left: 3px solid #B91C1C; border-radius: 8px; padding: 16px; margin-top: 20px;">
                    <p style="margin: 0 0 8px; font-size: 12px; font-weight: bold; text-transform: uppercase; color: #B91C1C;">Summary of Your Inquiry</p>
                    <p style="margin: 0 0 6px; font-size: 14px;"><strong>Service Interest:</strong> {{ $inquiry['service_interest'] }}</p>
                    @if (! empty($inquiry['company']))
                        <p style="margin: 0 0 6px; font-size: 14px;"><strong>Company:</strong> {{ $inquiry['company'] }}</p>
                    @endif
                    <p style="margin: 0; font-size: 14px; white-space: pre-line;"><strong>Message:</strong> {{ $inquiry['message'] }}</p>
                </div>

                <p style="margin: 24px 0 0; font-size: 13px; color: #6B7280;">
                    WeMailers Pvt. Ltd. &bull; <a href="https://wemailers.com" style="color: #B91C1C; text-decoration: none;">https://wemailers.com</a>
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
