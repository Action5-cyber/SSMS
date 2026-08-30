<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Exam Paper - SSMS Admin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-container { max-width: 600px; margin: 40px auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); font-family: sans-serif; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 6px; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-submit { background: #27ae60; color: white; border: none; padding: 12px 20px; font-size: 1rem; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>

    <div class="form-container">
        <h2>Upload Exam Paper (Document)</h2>
        <p>Upload PDF, DOCX, or images directly from your PC for students to attempt.</p>
        <hr><br>

        <!-- enctype="multipart/form-data" is required for file uploads -->
        <form action="save_exam_paper.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="exam_id">Exam Code / ID:</label>
                <input type="text" id="exam_id" name="exam_id" value="EXAM-<?= rand(100, 999) ?>" required>
            </div>

            <div class="form-group">
                <label for="exam_title">Exam Title:</label>
                <input type="text" id="exam_title" name="exam_title" placeholder="e.g. Building Technology End of Term Exam" required>
            </div>

            <div class="form-group">
                <label for="instructions">Instructions for Students:</label>
                <textarea id="instructions" name="instructions" rows="3" placeholder="e.g. Answer all questions on paper and submit within 2 hours."></textarea>
            </div>

            <div class="form-group">
                <label for="exam_file">Select Exam Document from PC (PDF, DOCX, PNG, JPG):</label>
                <input type="file" id="exam_file" name="exam_file" accept=".pdf,.doc,.docx,.png,.jpg,.jpeg" required>
            </div>

            <button type="submit" class="btn-submit">Upload & Publish Exam</button>
            <a href="admin_dashboard.php" style="margin-left: 15px; color:#555; text-decoration:none;">Cancel</a>
        </form>
    </div>

</body>
</html>