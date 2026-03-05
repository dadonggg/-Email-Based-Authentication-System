<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home</title>
    <link rel="stylesheet" href="public/assets/style.css">
</head>
<body>
    <div class="container">
        <h1>Home</h1>

        <div class="alert success">Welcome, <?= htmlspecialchars($user['fullname'] ?? '') ?></div>

        <div class="split">
            <a href="index.php?r=home/logout">Logout</a>
        </div>
    </div>
</body>
</html>
