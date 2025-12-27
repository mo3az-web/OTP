<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>OTP Verification</title>
</head>
<body style="margin:0;padding:0;background:linear-gradient(135deg, #7c3aed, #4338ca, #4f46e5);font-family:Arial,Helvetica,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td align="center" style="padding:40px 0;">

            <table width="100%" max-width="480" cellpadding="0" cellspacing="0"
                   style="background:#ffffff;border-radius:16px;padding:32px;box-shadow:0 10px 25px rgba(0,0,0,0.15);">

                <!-- Logo / Title -->
                <tr>
                    <td align="center" style="padding-bottom:20px;">
                        <h2 style="margin:0;color:#4f46e5;">Laravel OTP</h2>
                    </td>
                </tr>

                <!-- Message -->
                <tr>
                    <td style="color:#374151;font-size:15px;line-height:1.6;padding-bottom:20px;text-align:center;">
                        Hi there 👋,<br><br>
                        Use the verification code below to complete your sign-in.
                        This code will expire in <strong>10 minutes</strong>.
                    </td>
                </tr>

                <!-- OTP Code -->
                <tr>
                    <td align="center" style="padding:24px 0;">
                        <div style="
                            display:inline-block;
                            padding:14px 28px;
                            font-size:28px;
                            font-weight:bold;
                            letter-spacing:6px;
                            color:#ffffff;
                            background: linear-gradient(90deg, #7c3aed, #4f46e5);
                            border-radius:12px;
                        ">
                            {{ $otp }}
                        </div>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td style="color:#6b7280;font-size:13px;line-height:1.5;text-align:center;">
                        If you didn’t request this code, you can safely ignore this email.<br><br>
                        Thanks,<br>
                        <strong>Laravel OTP Team</strong>
                    </td>
                </tr>

            </table>

        </td>
    </tr>
</table>

</body>
</html>
