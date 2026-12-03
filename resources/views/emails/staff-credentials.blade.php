<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Staff Account</title>
</head>
<body style="margin: 0; padding: 0; background: #f3f4f6; font-family: Arial, Helvetica, sans-serif; color: #1f2937;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background: #f3f4f6; padding: 30px 15px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width: 520px; background: #ffffff; border-radius: 10px; overflow: hidden;">
                    <tr>
                        <td style="background: #2563eb; color: #ffffff; padding: 22px 28px;">
                            <h2 style="margin: 0; font-size: 20px;">Registrar Queuing System</h2>
                            <p style="margin: 4px 0 0; font-size: 13px; opacity: 0.9;">Staff Account Created</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 28px;">
                            <p style="margin: 0 0 14px; font-size: 15px;">Hello <strong>{{ $staffName }}</strong>,</p>
                            <p style="margin: 0 0 20px; font-size: 14px; line-height: 1.6;">
                                A staff account has been created for you. Use the credentials below to sign in. You are assigned to <strong>Window {{ $windowNumber }}</strong>.
                            </p>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; margin-bottom: 22px;">
                                <tr>
                                    <td style="padding: 14px 18px; font-size: 13px; color: #6b7280; width: 90px;">Email</td>
                                    <td style="padding: 14px 18px; font-size: 14px; font-weight: bold;">{{ $staffEmail }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 0 18px 14px; font-size: 13px; color: #6b7280;">Password</td>
                                    <td style="padding: 0 18px 14px; font-size: 14px; font-weight: bold; font-family: 'Courier New', monospace;">{{ $plainPassword }}</td>
                                </tr>
                            </table>

                            <p style="margin: 0 0 22px; text-align: center;">
                                <a href="{{ $loginUrl }}" style="display: inline-block; background: #2563eb; color: #ffffff; text-decoration: none; padding: 12px 26px; border-radius: 6px; font-weight: bold; font-size: 14px;">Sign In</a>
                            </p>

                            <p style="margin: 0; font-size: 12px; color: #6b7280; line-height: 1.6;">
                                For your security, please do not share these credentials with anyone. If you did not expect this email, please contact your administrator.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>