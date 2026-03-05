<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    <link rel="stylesheet" href="public/assets/style.css">
</head>
<body>
    <div class="container">
        <h1>Register</h1>

        <?php if (!empty($error)): ?>
            <div class="alert error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="post" action="index.php?r=auth/register">
            <div class="form-row">
                <label>Full Name</label>
                <input type="text" name="fullname" required>
            </div>
            <div class="form-row">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-row">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit">Create account</button>
        </form>

        <div class="split">
            <a href="index.php?r=auth/login">Back to Login</a>
        </div>
    </div>
</body>
</html>
