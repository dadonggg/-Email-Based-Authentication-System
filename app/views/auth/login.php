<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link rel="stylesheet" href="public/assets/style.css">
</head>
<body>
    <div class="container">
        <h1>Login</h1>

        <?php if (!empty($error)): ?>
            <div class="alert error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="post" action="index.php?r=auth/login">
            <div class="form-row">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-row">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit">Login</button>
        </form>

        <div class="split">
            <a href="index.php?r=auth/google">Sign in with Google</a>
        </div>

        <div class="split">
            <a href="index.php?r=auth/register">Create an account</a>
        </div>
    </div>
</body>
</html>
