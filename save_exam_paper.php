<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $examId       = $_POST['exam_id'] ?? 'EXAM-000';
    $examTitle    = $_POST['exam_title'] ?? 'Untitled Exam';
    $instructions = $_POST['instructions'] ?? '';

    // Create target directory for uploaded exam documents
    $uploadDir = __DIR__ . '/uploads/exam_papers/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    if (isset($_FILES['exam_file']) && $_FILES['exam_file']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['exam_file']['tmp_name'];
        $fileName    = $_FILES['exam_file']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        // Sanitize file name
        $newFileName = 'paper_' . time() . '_' . rand(100, 999) . '.' . $fileExtension;
        $destPath    = $uploadDir . $newFileName;

        if (move_uploaded_file($fileTmpPath, $destPath)) {
            // Store metadata into JSON
            $dataFile = __DIR__ . '/data/exams.json';
            $exams = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : [];

            $exams[$examId] = [
                'exam_id'      => $examId,
                'title'        => $examTitle,
                'instructions' => $instructions,
                'file_url'     => 'uploads/exam_papers/' . $newFileName,
                'file_name'    => $fileName,
                'uploaded_at'  => date('Y-m-d H:i:s')
            ];

            file_put_contents($dataFile, json_encode($exams, JSON_PRETTY_PRINT));

            echo "<script>alert('Exam Paper Uploaded Successfully!'); window.location.href='take_exam.php';</script>";
            exit;
        }
    }

    echo "<script>alert('Error uploading file. Please try again.'); window.history.back();</script>";
}
?>