<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заповедник</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background-image: url('/images/slide_00005.jpg');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background: rgba(10, 30, 5, 0.7);
            z-index: 0;
        }
        .auth-card {
            position: relative;
            z-index: 1;
            background: rgba(255,255,255,0.97);
            border-radius: 16px;
            padding: 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .auth-logo {
            text-align: center;
            margin-bottom: 28px;
        }
        .auth-logo a {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            color: #1a3a0f;
            text-decoration: none;
        }
        .auth-logo p {
            color: #666;
            font-size: 13px;
            margin: 4px 0 0;
        }
        .divider {
            width: 50px;
            height: 3px;
            background: #4a7c2f;
            margin: 8px auto 0;
        }
        .form-label {
            font-size: 13px;
            font-weight: 500;
            color: #333;
            margin-bottom: 6px;
        }
        .form-control {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 14px;
            transition: border-color 0.2s;
        }
        .form-control:focus {
            border-color: #4a7c2f;
            box-shadow: 0 0 0 3px rgba(74,124,47,0.15);
        }
        .btn-auth {
            background: #2d5a1b;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 11px;
            font-size: 15px;
            width: 100%;
            cursor: pointer;
            transition: background 0.2s;
            font-family: 'Inter', sans-serif;
        }
        .btn-auth:hover { background: #1a3a0f; }
        .auth-link {
            color: #4a7c2f;
            font-size: 13px;
            text-decoration: none;
        }
        .auth-link:hover { text-decoration: underline; color: #1a3a0f; }
        .invalid-feedback { font-size: 12px; }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="auth-logo">
            <a href="/">🌿 Заповедник</a>
            <div class="divider"></div>
            <p>Природа под защитой</p>
        </div>
        {{ $slot }}
    </div>
</body>
</html>