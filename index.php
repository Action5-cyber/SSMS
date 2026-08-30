<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart School Management System (SSMS)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="navbar">
        <h1>Smart School Management System (SSMS)</h1>
        <div>
            <a href="login.html" class="btn" style="background:#e74c3c; font-size:0.85rem; padding: 6px 12px;">Logout</a>
        </div>
    </div>

    <div class="container">
        <h2>System Portals & Dashboards</h2>
        
        <div class="card-grid">
            
            <!-- Student Module -->
            <div class="card">
                <h3>Student Portal</h3>
                <p>Access virtual classrooms, complete assignments, view lesson schedules, and attempt exams.</p>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <a href="take_exam.php" class="btn">Take Exam</a>
                    <a href="virtual_classroom.php" class="btn" style="background:#9b59b6;">Virtual Class</a>
                    <a href="reportcard.php" class="btn" style="background:#f39c12;">Report Card</a>
                </div>
            </div>

            <!-- Management & Admin Panel -->
            <div class="card">
                <h3>Admin & Management Panel</h3>
                <p>Manage students, teachers, subject allocations, system settings, and proctoring security logs.</p>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <a href="admin.html" class="btn btn-admin">Admin Home</a>
                    <a href="admin_dashboard.php" class="btn btn-admin">Proctor Logs</a>
                    <a href="students.html" class="btn btn-admin" style="background:#16a085;">Students</a>
                    <a href="teachers.html" class="btn btn-admin" style="background:#8e44ad;">Teachers</a>
                </div>
            </div>

            <!-- Attendance & Communications -->
            <div class="card">
                <h3>Attendance & SMS Tools</h3>
                <p>Track daily attendance, send automated SMS updates to parents, and view log reports.</p>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <a href="attendance.html" class="btn" style="background:#e67e22;">Attendance</a>
                    <a href="send_sms.php" class="btn" style="background:#2c3e50;">Send SMS</a>
                </div>
            </div>

        </div>
    </div>

</body>
</html>