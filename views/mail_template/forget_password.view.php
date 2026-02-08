<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Password Recovery</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f8; font-family:Arial, sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f6f8; padding:20px;">
    <tr>
        <td align="center">
            <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:8px; overflow:hidden;">

                <!-- Header -->
                <tr>
                    <td style="background:#dc3545; color:#ffffff; padding:20px; text-align:center;">
                        <h2 style="margin:0;">Password Recovery</h2>
                    </td>
                </tr>

                <!-- Body -->
                <tr>
                    <td style="padding:30px; color:#333333;">
                        <p style="font-size:16px; margin:0 0 15px;">
                            Hello <strong>{{username}}</strong>,
                        </p>

                        <p style="font-size:15px; margin:0 0 15px; line-height:1.6;">
                            We received a request to reset your password. Click the button below to create a new password.
                        </p>

                        <p style="text-align:center; margin:30px 0;">
                            <a href="{{reset_link}}"
                               style="background:#dc3545; color:#ffffff; text-decoration:none; padding:12px 25px; border-radius:5px; display:inline-block; font-size:16px;">
                                Reset Password
                            </a>
                        </p>

                        <p style="font-size:14px; color:#666666; line-height:1.6;">
                            If you did not request a password reset, please ignore this email.
                            This link will expire in <strong>24 hours</strong>.
                        </p>

                        <p style="font-size:14px; color:#666666; margin-top:25px;">
                            Thanks,<br>
                            <strong>Your Company Name</strong>
                        </p>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td style="background:#f1f1f1; padding:15px; text-align:center; font-size:12px; color:#777777;">
                        © 2026 Your Company. All rights reserved.
                    </td>
                </tr>

            </table>
        </td>
    </tr>
</table>

</body>
</html>
