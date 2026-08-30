<?php
// principal_meetings.php
session_start();

// Initialize mock executive meetings storage
if (!isset($_SESSION['principal_meetings'])) {
    $_SESSION['principal_meetings'] = [
        [
            'id' => 1,
            'title' => 'Term 3 Curriculum & Exam Review',
            'target_group' => 'Teachers',
            'date' => date('Y-m-d'),
            'time' => '15:00',
            'room_code' => 'SSMS_Principal_Teachers_Term3'
        ],
        [
            'id' => 2,
            'title' => 'Campus Safety & Facility Maintenance',
            'target_group' => 'Workers (Support Staff)',
            'date' => date('Y-m-d', strtotime('+1 day')),
            'time' => '09:00',
            'room_code' => 'SSMS_Principal_Workers_Safety'
        ],
        [
            'id' => 3,
            'title' => 'General Staff Welfare & Development',
            'target_group' => 'Teachers & Workers',
            'date' => date('Y-m-d', strtotime('+2 days')),
            'time' => '11:30',
            'room_code' => 'SSMS_Principal_AllStaff'
        ],
        [
            'id' => 4,
            'title' => 'PTA Strategy & Academic Progress',
            'target_group' => 'Parents & Guardians',
            'date' => date('Y-m-d', strtotime('+3 days')),
            'time' => '14:00',
            'room_code' => 'SSMS_Principal_Parents_PTA'
        ]
    ];
}

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['schedule_meeting'])) {
    $title = htmlspecialchars($_POST['title']);
    $group = htmlspecialchars($_POST['target_group']);
    $date = $_POST['date'];
    $time = $_POST['time'];
    $roomCode = "SSMS_Principal_" . preg_replace('/[^A-Za-z0-9]/', '', $group) . "_" . time();

    $_SESSION['principal_meetings'][] = [
        'id' => count($_SESSION['principal_meetings']) + 1,
        'title' => $title,
        'target_group' => $group,
        'date' => $date,
        'time' => $time,
        'room_code' => $roomCode
    ];
    $message = "Executive meeting successfully scheduled!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Principal Executive Boardroom | SSMS</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f4f6f9; margin: 0; padding: 20px; }
        .container { max-width: 1050px; margin: 0 auto; background: #fff; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); overflow: hidden; }
        .header { background: #0f172a; color: #fff; padding: 22px 30px; display: flex; justify-content: space-between; align-items: center; }
        .header h2 { margin: 0; font-size: 22px; display: flex; align-items: center; gap: 10px; }
        .content { padding: 25px 30px; }
        
        .grid-layout { display: grid; grid-template-columns: 1fr 1.5fr; gap: 25px; }
        @media (max-width: 850px) { .grid-layout { grid-template-columns: 1fr; } }

        .card { background: #fafafa; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px; }
        .card h3 { margin-top: 0; color: #0f172a; font-size: 17px; border-bottom: 2px solid #cbd5e1; padding-bottom: 10px; }

        .form-group { margin-bottom: 15px; display: flex; flex-direction: column; gap: 6px; }
        label { font-size: 13px; font-weight: bold; color: #334155; }
        input, select, textarea { padding: 10px; border: 1px solid #cbd5e1; border-radius: 5px; font-size: 14px; outline: none; }
        input:focus, select:focus { border-color: #2563eb; }

        .btn-schedule { background: #2563eb; color: #fff; border: none; padding: 12px; border-radius: 5px; font-weight: bold; cursor: pointer; transition: background 0.2s; width: 100%; }
        .btn-schedule:hover { background: #1d4ed8; }

        .btn-instant { background: #059669; color: #fff; text-decoration: none; padding: 10px 16px; border-radius: 5px; font-weight: bold; font-size: 13px; display: inline-flex; align-items: center; gap: 6px; }
        .btn-instant:hover { background: #047857; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { text-align: left; padding: 12px 10px; border-bottom: 1px solid #e2e8f0; font-size: 13px; }
        th { background: #f1f5f9; color: #475569; }

        .badge-group { padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: bold; display: inline-block; }
        .bg-teachers { background: #e0f2fe; color: #0369a1; }
        .bg-workers { background: #fef3c7; color: #92400e; }
        .bg-allstaff { background: #fae8ff; color: #86198f; }
        .bg-parents { background: #dcfce7; color: #166534; }

        .btn-join { background: #dc2626; color: white; text-decoration: none; padding: 6px 12px; border-radius: 16px; font-weight: bold; font-size: 12px; }
        .btn-join:hover { background: #b91c1c; }

        .alert { background: #d1fae5; color: #065f46; padding: 10px 15px; border-radius: 5px; margin-bottom: 20px; font-weight: 500; }
        .nav-back { color: #94a3b8; text-decoration: none; font-size: 14px; }
        .nav-back:hover { color: #fff; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>🏛️ Principal Executive Boardroom</h2>
        <a href="dashboard.html" class="nav-back">← Back to Dashboard</a>
    </div>

    <div class="content">
        <?php if ($message): ?>
            <div class="alert"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="grid-layout">
            <!-- Left Column: Schedule Meeting Form -->
            <div class="card">
                <h3>📅 Call Executive Meeting</h3>
                <form method="POST">
                    <div class="form-group">
                        <label>Meeting Title / Agenda</label>
                        <input type="text" name="title" placeholder="e.g. End of Term Briefing" required>
                    </div>

                    <div class="form-group">
                        <label>Who are you meeting with?</label>
                        <select name="target_group" required>
                            <option value="Teachers">Teachers Only</option>
                            <option value="Workers (Support Staff)">Workers / Support Staff</option>
                            <option value="Teachers & Workers">Teachers AND Workers (All Staff)</option>
                            <option value="Parents & Guardians">Parents & Guardians (PTA)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Date</label>
                        <input type="date" name="date" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Time</label>
                        <input type="time" name="time" value="10:00" required>
                    </div>

                    <button type="submit" name="schedule_meeting" class="btn-schedule">
                        📢 Send Invite & Schedule Meeting
                    </button>
                </form>
            </div>

            <!-- Right Column: Scheduled Meetings Table -->
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <h3 style="margin: 0; border: none;">📋 Scheduled Meetings</h3>
                    <a href="virtual_classroom.php?role=teacher&subject=Principal_Executive_Room&name=Principal" 
                       class="btn-instant" target="_blank">
                       ⚡ Start Instant Meeting
                    </a>
                </div>

                <table>
                    <thead>
                        <tr>
        
                        <th>Agenda</th>
                            <th>Participant Group</th>
                            <th>Date & Time</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['principal_meetings'] as $meeting): ?>
                            <?php 
                                $badgeClass = "bg-teachers";
                                if (strpos($meeting['target_group'], 'Workers') !== false && strpos($meeting['target_group'], 'Teachers') === false) {
                                    $badgeClass = "bg-workers";
                                } elseif (strpos($meeting['target_group'], '&') !== false) {
                                    $badgeClass = "bg-allstaff";
                                } elseif (strpos($meeting['target_group'], 'Parents') !== false) {
                                    $badgeClass = "bg-parents";
                                }
                            ?>
                            <tr>
                                <td><strong><?php echo $meeting['title']; ?></strong></td>
                                <td>
                                    <span class="badge-group <?php echo $badgeClass; ?>">
                                        <?php echo $meeting['target_group']; ?>
                                    </span>
                                </td>
                                <td>📅 <?php echo $meeting['date']; ?><br>⏰ <?php echo $meeting['time']; ?></td>
                                <td>
                                    <a href="virtual_classroom.php?role=teacher&subject=<?php echo urlencode($meeting['room_code']); ?>&name=Principal" 
                                       class="btn-join" target="_blank">
                                       🔴 Enter Room
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>