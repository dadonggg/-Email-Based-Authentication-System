<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>OTP Verification</title>
    <link rel="stylesheet" href="public/assets/style.css">
</head>
<body>
    <div class="container">
        <h1>OTP Verification</h1>

        <?php if (!empty($error)): ?>
            <div class="alert error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="post" action="index.php?r=auth/otp">
            <div class="form-row">
                <label>Enter OTP (6 digits)</label>
                <input type="text" name="otp" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required>
            </div>
            <button type="submit">Verify OTP</button>
        </form>

        <div class="split">
            <a href="index.php?r=auth/login">Back to Login</a>
        </div>
    </div>
</body>
</html>
