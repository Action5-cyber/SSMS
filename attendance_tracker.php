<?php
// attendance_tracker.php
session_start();

// Initialize mock attendance database
if (!isset($_SESSION['attendance_logs'])) {
    $_SESSION['attendance_logs'] = [
        [
            'student_name' => 'John Doe',
            'admission_no' => 'BT/2026/001',
            'subject' => 'Building Tech',
            'topic' => 'Structural Masonry & Foundations',
            'join_time' => '2026-08-13 14:02:10',
            'status' => 'Present'
        ],
        [
            'student_name' => 'Mary Wanjiku',
            'admission_no' => 'BT/2026/004',
            'subject' => 'Building Tech',
            'topic' => 'Structural Masonry & Foundations',
            'join_time' => '2026-08-13 14:05:45',
            'status' => 'Late'
        ]
    ];
}

// AJAX endpoint to record attendance when joining class
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] === 'log_attendance') {
    header('Content-Type: application/json');
    
    $studentName = trim($_POST['student_name'] ?? 'Guest Student');
    $admNo = trim($_POST['admission_no'] ?? 'N/A');
    $subject = trim($_POST['subject'] ?? 'General');
    
    $logEntry = [
        'student_name' => htmlspecialchars($studentName),
        'admission_no' => htmlspecialchars($admNo),
        'subject' => htmlspecialchars($subject),
        'topic' => 'Live Online Session',
        'join_time' => date('Y-m-d H:i:s'),
        'status' => 'Present'
    ];
    
    $_SESSION['attendance_logs'][] = $logEntry;
    echo json_encode(["status" => "success", "message" => "Attendance logged!"]);
    exit;
}

$userRole = $_GET['role'] ?? 'teacher';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Class Attendance | SSMS</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f4f6f9; margin: 0; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; background: #fff; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); overflow: hidden; }
        .header { background: #1e293b; color: #fff; padding: 20px; display: flex; justify-content: space-between; align-items: center; }
        .header h2 { margin: 0; font-size: 22px; }
        .content { padding: 25px; }
        
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 25px; }
        .stat-card { background: #f8fafc; border: 1px solid #e2e8f0; padding: 15px; border-radius: 8px; text-align: center; }
        .stat-card h4 { margin: 0; color: #64748b; font-size: 13px; text-transform: uppercase; }
        .stat-card p { margin: 8px 0 0 0; font-size: 24px; font-weight: bold; color: #0f172a; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { text-align: left; padding: 12px 15px; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
        th { background: #f1f5f9; color: #475569; }
        tr:hover { background: #f8fafc; }

        .status-present { background: #d1fae5; color: #065f46; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .status-late { background: #fef3c7; color: #92400e; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; }

        .btn-print { background: #2563eb; color: #fff; border: none; padding: 8px 16px; border-radius: 5px; font-size: 13px; font-weight: 600; cursor: pointer; }
        .btn-print:hover { background: #1d4ed8; }
        .nav-back { color: #94a3b8; text-decoration: none; font-size: 14px; }
        .nav-back:hover { color: #fff; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>📊 Live Class Attendance Records</h2>
        <a href="class_schedule.php" class="nav-back">← Back to Timetable</a>
    </div>

    <div class="content">
        <!-- Quick Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <h4>Total Attendees Logged</h4>
                <p><?php echo count($_SESSION['attendance_logs']); ?></p>
            </div>
            <div class="stat-card">
                <h4>Active Subject</h4>
                <p>Building Tech</p>
            </div>
            <div class="stat-card">
                <h4>Attendance Rate</h4>
                <p>94%</p>
            </div>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <h3 style="margin: 0; color: #1e293b;">📋 Student Attendance Log</h3>
            <button class="btn-print" onclick="window.print()">🖨️ Export / Print Report</button>
        </div>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Student Name</th>
                    <th>Admission No.</th>
                    <th>Subject</th>
                    <th>Joined At</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['attendance_logs'] as $index => $log): ?>
                    <tr>
                        <td><?php echo $index + 1; ?></td>
                        <td><strong><?php echo $log['student_name']; ?></strong></td>
                        <td><code><?php echo $log['admission_no']; ?></code></td>
                        <td><?php echo $log['subject']; ?></td>
                        <td>🕒 <?php echo $log['join_time']; ?></td>
                        <td>
                            <span class="<?php echo ($log['status'] === 'Present') ? 'status-present' : 'status-late'; ?>">
                                <?php echo $log['status']; ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>