<?php
$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['students'])) {
    file_put_contents(__DIR__ . '/students.json', json_encode($data['students'], JSON_PRETTY_PRINT));
}
if (isset($data['marks'])) {
    file_put_contents(__DIR__ . '/marks.json', json_encode($data['marks'], JSON_PRETTY_PRINT));
}

echo json_encode(['status' => 'synced']);