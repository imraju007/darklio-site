<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
</head>
<body style="margin:0; padding:0; font-family: Arial, sans-serif; background-color: #f4f6f8;">

<!-- Container -->
<div style="display:flex; justify-content:center; align-items:center; min-height:100vh; padding:20px;">
    <div style="background:#ffffff; padding:40px; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.1); width:100%; max-width:400px;">

        <!-- Header -->
        <h2 style="text-align:center; margin:0 0 20px; color:#333;">Create Your Account</h2>
        <p style="text-align:center; color:#666; font-size:14px; margin:0 0 30px;">Join us today! It’s free and easy.</p>

        <div style="display:flex; justify-content:center; align-items:center; height:100vh;">
            <a href="{{create_link}}"
               style="display:inline-block; background:linear-gradient(90deg, #4f46e5, #ec4899);
              color:#fff; text-decoration:none; padding:15px 30px; border-radius:8px;
              font-size:18px; font-weight:bold; box-shadow:0 4px 10px rgba(0,0,0,0.15);
              transition: transform 0.2s, box-shadow 0.2s;">
                Create Account
            </a>
        </div>

        <!-- Footer -->
        <p style="font-size:14px; color:#666666; text-align:center; margin-top:25px;"> Thanks,<br> <strong>{{company_name}} Team</strong> </p>

    </div>
</div>

</body>
</html>
