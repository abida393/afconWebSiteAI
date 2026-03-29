<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #c1272d 0%, #daa520 100%); padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
        .header h1 { color: white; margin: 0; font-size: 24px; }
        .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; border: 1px solid #eee; }
        .button { display: inline-block; padding: 12px 24px; background-color: #006233; color: white; text-decoration: none; border-radius: 50px; font-weight: bold; margin-top: 20px; }
        .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #888; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Thank You!</h1>
        </div>
        <div class="content">
            <h2>Thanks for Visiting</h2>
            <p>We're thrilled to have you here. Thanks for exploring <strong>Atlas Go</strong> and showing interest in AFCON 2025.</p>
            
            <p>Stay tuned for more updates as we get closer to the biggest football event in Africa!</p>

            <center>
                <a href="{{ route('dashboard') }}" class="button">Visit Your Dashboard</a>
            </center>
        </div>
        <div class="footer">
            <p>&copy; 2025 Atlas Go. All rights reserved.</p>
            <p>Morocco 2025 - The Roar of Africa</p>
        </div>
    </div>
</body>
</html>
