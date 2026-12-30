<?php
$error = $error ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Staff Login - Sales Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js"
            async defer></script>

    <style>
        body {
            background: #f3f5f9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            border: none;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        .login-title {
            font-weight: 700;
            color: #212529;
        }
    </style>
</head>

<body>

<div class="card login-card">
    <div class="card-body p-4 p-md-5">

        <div class="text-center mb-4">
            <h3 class="login-title">Staff Login</h3>
            <p class="text-muted">Sales Management System</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST"
              action="<?= BASE_URL ?>home.php?controller=logincontroller&action=authenticate">

            <div class="mb-3">
                <label for="staff_num" class="form-label">Staff ID</label>

                <input
                    type="text"
                    class="form-control"
                    id="staff_num"
                    name="staff_num"
                    placeholder="Enter Staff ID"
                    required
                    autofocus>
            </div>

            <div class="mb-3">
                <label for="staff_password" class="form-label">Password</label>

                <input
                    type="password"
                    class="form-control"
                    id="staff_password"
                    name="staff_password"
                    placeholder="Enter Password"
                    required>
            </div>

            <div class="mb-3">
                <div class="cf-turnstile"
                     data-sitekey="<?= htmlspecialchars(TURNSTILE_SITE_KEY) ?>"
                     data-theme="light">
                </div>
            </div>

            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-primary">
                    Login
                </button>
            </div>

        </form>

    </div>
</div>

</body>
</html>