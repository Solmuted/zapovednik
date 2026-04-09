<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; background:#f5f5f5; margin:0; padding:0; }
        .container { max-width:600px; margin:40px auto; background:#fff; border-radius:12px; overflow:hidden; }
        .header { background:#1a3a0f; padding:32px; text-align:center; }
        .header h1 { color:#fff; font-size:24px; margin:0; }
        .header p { color:#a8d878; font-size:13px; margin:8px 0 0; }
        .body { padding:32px; }
        .body h2 { color:#1a3a0f; font-size:22px; margin-bottom:12px; }
        .body p { color:#555; font-size:15px; line-height:1.7; }
        .btn { display:inline-block; background:#2d5a1b; color:#fff; padding:12px 28px; border-radius:8px; text-decoration:none; font-size:14px; margin-top:20px; }
        .footer { background:#f8f6f0; padding:20px; text-align:center; font-size:12px; color:#999; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🌿 Заповедник</h1>
            <p>Новости заповедника</p>
        </div>
        <div class="body">
            <h2>{{ $news->title }}</h2>
            <p>{{ Str::limit(strip_tags($news->content), 300) }}</p>
            <a href="{{ url('/news/' . $news->id) }}" class="btn">Читать полностью</a>
        </div>
        <div class="footer">
            Вы получили это письмо, так как подписаны на рассылку заповедника.
        </div>
    </div>
</body>
</html>