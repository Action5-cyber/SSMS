<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Exam - SSMS Admin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-container { max-width: 750px; margin: 30px auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 5px; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .question-box { background: #f8f9fa; padding: 15px; border-left: 4px solid #3498db; margin-bottom: 15px; }
    </style>
</head>
<body>

    <div class="form-container">
        <h2>Create & Upload New Exam</h2>
        <p>Fill in the exam details and questions for student deployment:</p>
        <hr><br>

        <form action="save_exam.php" method="POST">
            <div class="form-group">
                <label for="exam_id">Exam ID / Code:</label>
                <input type="text" id="exam_id" name="exam_id" value="EXAM-<?= rand(100, 999) ?>" required>
            </div>

            <div class="form-group">
                <label for="exam_title">Exam Title:</label>
                <input type="text" id="exam_title" name="exam_title" placeholder="e.g. Building Technology Mid-Term" required>
            </div>

            <div class="form-group">
                <label for="duration">Duration (Minutes):</label>
                <input type="number" id="duration" name="duration" value="30" required>
            </div>

            <h3>Questions</h3>
            
            <!-- Question 1 -->
            <div class="question-box">
                <div class="form-group">
                    <label>Question 1:</label>
                    <input type="text" name="q1_text" placeholder="Enter question..." required>
                </div>
                <div class="form-group">
                    <input type="text" name="q1_optA" placeholder="Option A" required>
                    <input type="text" name="q1_optB" placeholder="Option B" style="margin-top:5px;" required>
                    <input type="text" name="q1_optC" placeholder="Option C" style="margin-top:5px;" required>
                </div>
                <div class="form-group">
                    <label>Correct Option:</label>
                    <select name="q1_correct">
                        <option value="A">Option A</option>
                        <option value="B">Option B</option>
                        <option value="C">Option C</option>
                    </select>
                </div>
            </div>

            <!-- Question 2 -->
            <div class="question-box">
                <div class="form-group">
                    <label>Question 2:</label>
                    <input type="text" name="q2_text" placeholder="Enter question..." required>
                </div>
                <div class="form-group">
                    <input type="text" name="q2_optA" placeholder="Option A" required>
                    <input type="text" name="q2_optB" placeholder="Option B" style="margin-top:5px;" required>
                    <input type="text" name="q2_optC" placeholder="Option C" style="margin-top:5px;" required>
                </div>
                <div class="form-group">
                    <label>Correct Option:</label>
                    <select name="q2_correct">
                        <option value="A">Option A</option>
                        <option value="B">Option B</option>
                        <option value="C">Option C</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn" style="background:#27ae60; color:white; padding:10px 20px; border:none; border-radius:4px; cursor:pointer;">Publish Exam</button>
            <a href="admin_dashboard.php" style="margin-left: 10px; color:#555;">Cancel</a>
        </form>
    </div>

</body>
</html>