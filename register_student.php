<?php
// htdocs/SSMS/register_student.php
session_start();

// Redirect if already logged in
if (isset($_SESSION['student_id'])) {
    header("Location: student_dashboard.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $admNo    = trim($_POST['adm_no'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (empty($name) || empty($admNo) || empty($email) || empty($password)) {
        $error = "Please fill in all required fields.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } else {
        $dataDir = __DIR__ . '/data';
        if (!file_exists($dataDir)) {
            mkdir($dataDir, 0777, true);
        }

        $studentsFile = $dataDir . '/students.json';
        if (!file_exists($studentsFile)) {
            $studentsFile = file_exists(__DIR__ . '/students.json') ? __DIR__ . '/students.json' : $studentsFile;
        }

        $students = file_exists($studentsFile) ? json_decode(file_get_contents($studentsFile), true) : [];
        if (!is_array($students)) {
            $students = [];
        }

        // Check if Admission Number or Email already exists
        $exists = false;
        foreach ($students as $student) {
            $existingId = $student['id'] ?? $student['adm_no'] ?? '';
            $existingEmail = $student['email'] ?? '';

            if (strtolower($existingId) === strtolower($admNo)) {
                $error = "Admission Number / Student ID is already registered.";
                $exists = true;
                break;
            }
            if (!empty($email) && strtolower($existingEmail) === strtolower($email)) {
                $error = "Email address is already in use.";
                $exists = true;
                break;
            }
        }

        if (!$exists) {
            $newStudent = [
                'id'         => $admNo,
                'adm_no'     => $admNo,
                'name'       => $name,
                'email'      => $email,
                'password'   => password_hash($password, PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s')
            ];

            $students[] = $newStudent;

            if (file_put_contents($studentsFile, json_encode($students, JSON_PRETTY_PRINT))) {
                // Set flash message and redirect to login page
                $_SESSION['register_success'] = "Account created successfully! Please log in.";
                header("Location: student_login.php");
                exit;
            } else {
                $error = "Failed to save registration details. Please check file permissions.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration | SSMS</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, sans-serif; }
        body { background: #0f172a; color: #f8fafc; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        
        .register-card { background: #1e293b; width: 100%; max-width: 450px; padding: 30px; border-radius: 12px; border: 1px solid #334155; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.5); }
        .register-card h2 { margin-bottom: 8px; font-size: 1.5rem; text-align: center; color: #f8fafc; }
        .register-card p { text-align: center; color: #94a3b8; font-size: 0.9rem; margin-bottom: 25px; }

        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 0.85rem; color: #cbd5e1; margin-bottom: 6px; font-weight: 600; }
        .form-group input { width: 100%; padding: 11px 14px; border-radius: 6px; border: 1px solid #475569; background: #0f172a; color: white; font-size: 0.95rem; outline: none; }
        .form-group input:focus { border-color: #2563eb; }

        .btn-register { width: 100%; padding: 12px; background: #16a34a; color: white; border: none; border-radius: 6px; font-size: 1rem; font-weight: bold; cursor: pointer; margin-top: 10px; transition: background 0.2s; }
        .btn-register:hover { background: #15803d; }

        .alert-error { background: #ef444420; border: 1px solid #ef4444; color: #f87171; padding: 10px; border-radius: 6px; font-size: 0.85rem; margin-bottom: 18px; text-align: center; }

        .footer-link { text-align: center; margin-top: 20px; font-size: 0.9rem; color: #94a3b8; }
        .footer-link a { color: #38bdf8; text-decoration: none; font-weight: 600; }
        .footer-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="register-card">
    <h2>Create Student Account</h2>
    <p>Register to access examinations and portal tools</p>

    <?php if (!empty($error)): ?>
        <div class="alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form action="register_student.php" method="POST">
        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" placeholder="e.g. John Doe" required autofocus>
        </div>

        <div class="form-group">
            <label for="adm_no">Student ID / Admission No.</label>
            <input type="text" id="adm_no" name="adm_no" placeholder="e.g. STU-2026-005" required>
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="student@school.com" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="••••••••" required>
        </div>

        <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" placeholder="••••••••" required>
        </div>

        <button type="submit" class="btn-register">Create Account</button>
    </form>

    <div class="footer-link">
        Already registered? <a href="student_login.php">Log In Here</a>
    </div>
</div>

</body>
</html>