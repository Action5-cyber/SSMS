<?php
// class_schedule.php

// Session storage simulation (In production, this links to your MySQL database)
session_start();

if (!isset($_SESSION['scheduled_classes'])) {
    $_SESSION['scheduled_classes'] = [
        [
            'id' => 1,
            'subject' => 'Building Tech',
            'topic' => 'Structural Masonry & Foundations',
            'teacher' => 'Mr. Ochieng',
            'date' => date('Y-m-d'),
            'time' => '14:00',
            'status' => 'Upcoming'
        ],
        [
            'id' => 2,
            'subject' => 'Mathematics',
            'topic' => 'Calculus & Calculus Applications',
            'teacher' => 'Dr. Kamau',
            'date' => date('Y-m-d', strtotime('+1 day')),
            'time' => '10:30',
            'status' => 'Scheduled'
        ]
    ];
}

// Handle Form Submission (Adding a new class)
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_class'])) {
    $newClass = [
        'id' => count($_SESSION['scheduled_classes']) + 1,
        'subject' => htmlspecialchars($_POST['subject']),
        'topic' => htmlspecialchars($_POST['topic']),
        'teacher' => htmlspecialchars($_POST['teacher']),
        'date' => $_POST['date'],
        'time' => $_POST['time'],
        'status' => 'Scheduled'
    ];
    
    $_SESSION['scheduled_classes'][] = $newClass;
    $message = "Class scheduled successfully!";
}

$userRole = $_GET['role'] ?? 'student'; // Switch between 'teacher' or 'student'
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Class Timetable | SSMS</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f4f6f9; margin: 0; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; background: #fff; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); overflow: hidden; }
        .header { background: #1e293b; color: #fff; padding: 20px; display: flex; justify-content: space-between; align-items: center; }
        .header h2 { margin: 0; font-size: 22px; }
        .content { padding: 25px; }
        
        .role-switcher { background: #e2e8f0; padding: 10px 15px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; }
        .role-btn { background: #2563eb; color: #fff; text-decoration: none; padding: 6px 12px; border-radius: 5px; font-size: 13px; font-weight: 600; }
        
        .card { background: #fafafa; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px; margin-bottom: 25px; }
        .card h3 { margin-top: 0; color: #1e293b; font-size: 18px; }
        
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; }
        .form-group { display: flex; flex-direction: column; gap: 5px; }
        label { font-size: 13px; font-weight: bold; color: #475569; }
        input, select { padding: 10px; border: 1px solid #cbd5e1; border-radius: 5px; font-size: 14px; outline: none; }
        input:focus, select:focus { border-color: #2563eb; }
        
        .btn-submit { background: #10b981; color: white; border: none; padding: 12px 20px; border-radius: 5px; font-weight: bold; cursor: pointer; margin-top: 15px; transition: background 0.2s; }
        .btn-submit:hover { background: #059669; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { text-align: left; padding: 12px 15px; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
        th { background: #f1f5f9; color: #475569; }
        tr:hover { background: #f8fafc; }
        
        .btn-join { background: #ef4444; color: white; text-decoration: none; padding: 6px 14px; border-radius: 20px; font-weight: bold; font-size: 12px; display: inline-flex; align-items: center; gap: 5px; animation: pulse 2s infinite; }
        .btn-join:hover { background: #dc2626; }

        .alert { background: #d1fae5; color: #065f46; padding: 10px 15px; border-radius: 5px; margin-bottom: 15px; font-weight: 500; }
        .nav-back { color: #94a3b8; text-decoration: none; font-size: 14px; }
        .nav-back:hover { color: #fff; }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
            100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>📅 SSMS Live Class Schedule</h2>
        <a href="dashboard.html" class="nav-back">← Back to Dashboard</a>
    </div>

    <div class="content">
        <!-- Role View Toggle -->
        <div class="role-switcher">
            <span><strong>Current View Mode:</strong> <?php echo ucfirst($userRole); ?></span>
            <a href="?role=<?php echo ($userRole === 'teacher') ? 'student' : 'teacher'; ?>" class="role-btn">
                Switch to <?php echo ($userRole === 'teacher') ? 'Student' : 'Teacher'; ?> View
            </a>
        </div>

        <?php if ($message): ?>
            <div class="alert"><?php echo $message; ?></div>
        <?php endif; ?>

        <!-- Teacher Only: Schedule Form -->
        <?php if ($userRole === 'teacher'): ?>
            <div class="card">
                <h3>➕ Schedule a New Live Session</h3>
                <form method="POST">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Subject</label>
                            <select name="subject" required>
                                <option value="Building Tech">Building Technology</option>
                                <option value="Mathematics">Mathematics</option>
                                <option value="Science">Science</option>
                                <option value="English">English & Literature</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Lesson Topic</label>
                            <input type="text" name="topic" placeholder="e.g. Concrete Mixing Methods" required>
                        </div>
                        <div class="form-group">
                            <label>Instructor Name</label>
                            <input type="text" name="teacher" value="Mr. Ochieng" required>
                        </div>
                        <div class="form-group">
                            <label>Date</label>
                            <input type="date" name="date" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Time</label>
                            <input type="time" name="time" value="10:00" required>
                        </div>
                    </div>
                    <button type="submit" name="add_class" class="btn-submit">Publish Live Session 🚀</button>
                </form>
            </div>
        <?php endif; ?>

        <!-- Schedule Table -->
        <div class="card">
            <h3>📋 Upcoming Live Classes</h3>
            <table>
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Topic</th>
                        <th>Teacher</th>
                        <th>Date & Time</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($_SESSION['scheduled_classes'] as $class): ?>
                        <tr>
                            <td><strong><?php echo $class['subject']; ?></strong></td>
                            <td><?php echo $class['topic']; ?></td>
                            <td><?php echo $class['teacher']; ?></td>
                            <td>📅 <?php echo $class['date']; ?> at ⏰ <?php echo $class['time']; ?></td>
                            <td>
                                <a href="virtual_classroom.php?role=<?php echo $userRole; ?>&subject=<?php echo urlencode($class['subject']); ?>" 
                                   class="btn-join" target="_blank">
                                   🔴 Join Class
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>