<?php
require_once __DIR__ . '/../includes/storage.php';

if (sdma_current_admin()) {
    header('Location: index.php');
    exit;
}

$flash = sdma_pull_flash();
$error = '';
$mode = sdma_admin_count() === 0 ? 'create' : 'login';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create_admin') {
        $displayName = trim($_POST['display_name'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($displayName === '' || $username === '' || $password === '') {
            $error = 'Please complete all required fields.';
        } elseif ($password !== $confirmPassword) {
            $error = 'Passwords do not match.';
        } else {
            $result = sdma_seed_admin($username, $password, $displayName);
            if ($result['ok']) {
                sdma_login_admin($result['admin']);
                sdma_set_flash('success', 'Admin credential created successfully.');
                header('Location: index.php');
                exit;
            }

            $error = $result['message'] ?? 'Unable to create the admin credential.';
        }
    }

    if ($action === 'login_admin') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $error = 'Enter your username and password.';
        } else {
            $admin = sdma_authenticate_admin($username, $password);
            if ($admin) {
                sdma_login_admin($admin);
                sdma_set_flash('success', 'Welcome back, ' . $admin['display_name'] . '.');
                header('Location: index.php');
                exit;
            }

            $error = 'Invalid login credentials.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | Sarah Doe Memorial Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            background: radial-gradient(circle at top, rgba(212,175,55,0.15), transparent 30%), linear-gradient(135deg, #07152d 0%, #0b1e3f 45%, #10284f 100%);
            min-height: 100vh;
        }
        .auth-shell {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 48px 0;
        }
        .auth-card {
            background: rgba(255,255,255,0.96);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 30px 80px rgba(0,0,0,0.25);
        }
        .auth-aside {
            background: linear-gradient(160deg, #0b1e3f 0%, #16386d 100%);
            color: #fff;
            padding: 40px;
        }
        .auth-form {
            padding: 40px;
        }
        .auth-badge {
            letter-spacing: 0.12em;
            text-transform: uppercase;
            font-size: 0.78rem;
        }
    </style>
</head>
<body>
    <div class="auth-shell">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-10 col-xl-8">
                    <div class="auth-card row g-0">
                        <div class="col-lg-5 auth-aside d-flex flex-column justify-content-between">
                            <div>
                                <span class="badge bg-light text-dark auth-badge mb-3">Admin Access</span>
                                <h1 class="display-6 fw-bold mb-3">Sarah Doe Memorial Academy</h1>
                                <p class="mb-4">Manage news, gallery uploads, and job vacancies from one secure dashboard.</p>
                            </div>
                            <div>
                                <p class="mb-1 opacity-75">Storage helper</p>
                                <p class="mb-0">File-backed admin credentials and content storage</p>
                            </div>
                        </div>
                        <div class="col-lg-7 auth-form">
                            <h2 class="section-title text-start mb-2"><?php echo $mode === 'create' ? 'Create Admin Credential' : 'Admin Login'; ?></h2>
                            <p class="text-muted mb-4"><?php echo $mode === 'create' ? 'Set up the first admin account to unlock the dashboard.' : 'Sign in to continue managing site content.'; ?></p>

                            <?php if ($flash): ?>
                                <div class="alert alert-<?php echo htmlspecialchars($flash['type']); ?>"><?php echo htmlspecialchars($flash['message']); ?></div>
                            <?php endif; ?>

                            <?php if ($error !== ''): ?>
                                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                            <?php endif; ?>

                            <?php if ($mode === 'create'): ?>
                                <form method="post" class="row g-3">
                                    <input type="hidden" name="action" value="create_admin">
                                    <div class="col-md-6">
                                        <label class="form-label">Display Name</label>
                                        <input type="text" name="display_name" class="form-control" placeholder="School Admin" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Username</label>
                                        <input type="text" name="username" class="form-control" placeholder="admin@sdma.org" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Password</label>
                                        <input type="password" name="password" class="form-control" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Confirm Password</label>
                                        <input type="password" name="confirm_password" class="form-control" required>
                                    </div>
                                    <div class="col-12 d-grid">
                                        <button type="submit" class="btn btn-gold btn-lg">Create Credential</button>
                                    </div>
                                </form>
                            <?php else: ?>
                                <form method="post" class="row g-3">
                                    <input type="hidden" name="action" value="login_admin">
                                    <div class="col-12">
                                        <label class="form-label">Username</label>
                                        <input type="text" name="username" class="form-control" placeholder="Admin username" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Password</label>
                                        <input type="password" name="password" class="form-control" required>
                                    </div>
                                    <div class="col-12 d-grid">
                                        <button type="submit" class="btn btn-gold btn-lg">Sign In</button>
                                    </div>
                                </form>
                            <?php endif; ?>

                            <div class="mt-4 text-center">
                                <a href="../index.php" class="text-decoration-none">Return to site</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
