<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $examId    = $_POST['exam_id'] ?? 'EXAM-000';
    $examTitle = $_POST['exam_title'] ?? 'Untitled Exam';
    $duration  = $_POST['duration'] ?? '30';

    $newExam = [
        'exam_id'    => $examId,
        'title'      => $examTitle,
        'duration'   => $duration,
        'created_at' => date('Y-m-d H:i:s'),
        'questions'  => [
            [
                'id' => 1,
                'text' => $_POST['q1_text'],
                'options' => [
                    'A' => $_POST['q1_optA'],
                    'B' => $_POST['q1_optB'],
                    'C' => $_POST['q1_optC']
                ],
                'correct' => $_POST['q1_correct']
            ],
            [
                'id' => 2,
                'text' => $_POST['q2_text'],
                'options' => [
                    'A' => $_POST['q2_optA'],
                    'B' => $_POST['q2_optB'],
                    'C' => $_POST['q2_optC']
                ],
                'correct' => $_POST['q2_correct']
            ]
        ]
    ];

    $dataFile = __DIR__ . '/data/exams.json';
    $exams = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : [];

    // Save exam indexed by Exam ID
    $exams[$examId] = $newExam;
    file_put_contents($dataFile, JSON_PRETTY_PRINT ? json_encode($exams, JSON_PRETTY_PRINT) : json_encode($exams));

    header('Location: admin_upload_exam.php?status=success');
    exit;
}
?>