<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>New Website Inquiry</title>
</head>
<body style="font-family: Arial, sans-serif; color: #111827; line-height: 1.6;">
    <h2 style="margin-bottom: 16px; color: #0F172A; border-bottom: 2px solid #0099CC; padding-bottom: 8px;">New Contact Inquiry — WeMailers Pvt. Ltd.</h2>

    <table cellpadding="6" cellspacing="0" border="0" style="border-collapse: collapse; width: 100%; max-width: 600px;">
        <tr>
            <td style="font-weight: bold; width: 160px;">Name:</td>
            <td>{{ $inquiry['name'] }}</td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Email:</td>
            <td>{{ $inquiry['email'] }}</td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Company:</td>
            <td>{{ $inquiry['company'] ?: 'Not provided' }}</td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Service Interest:</td>
            <td>{{ $inquiry['service_interest'] }}</td>
        </tr>
    </table>

    <h3 style="margin-top: 24px; margin-bottom: 8px; color: #0099CC;">Message</h3>
    <p style="white-space: pre-line; background-color: #F8FAFC; border-left: 3px solid #0099CC; padding: 14px; border-radius: 6px;">
        {{ $inquiry['message'] }}
    </p>
</body>
</html>
