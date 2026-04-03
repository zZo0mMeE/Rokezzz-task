<?php
error_reporting(E_ALL ^ E_DEPRECATED);
header('Content-Type: application/json');

$csvFile = __DIR__ . '/notes.csv';
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = trim(str_replace('/index.php', '', $path), '/');

if ($method === 'GET' && $path === 'notes') {
    getNotes($csvFile);
} elseif ($method === 'POST' && $path === 'notes') {
    createNote($csvFile);
} elseif ($method === 'DELETE' && preg_match('/^note\/(\d+)$/', $path, $m)) {
    deleteNote($csvFile, (int)$m[1]);
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Not found']);
}

function getNotes($csvFile) {
    $notes = [];
    if (file_exists($csvFile)) {
        $file = fopen($csvFile, 'r');
        fgetcsv($file, 0, ',', '"');
        while ($row = fgetcsv($file, 0, ',', '"')) {
            if (!empty($row[0])) {
                $notes[] = ['id' => (int)$row[0], 'text' => $row[1], 'date' => $row[2]];
            }
        }
        fclose($file);
    }
    echo json_encode($notes);
}

function createNote($csvFile) {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data || empty($data['text'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Text is required']);
        return;
    }
    
    $notes = [];
    $maxId = 0;
    if (file_exists($csvFile)) {
        $file = fopen($csvFile, 'r');
        fgetcsv($file, 0, ',', '"');
        while ($row = fgetcsv($file, 0, ',', '"')) {
            if (!empty($row[0])) {
                $maxId = max($maxId, (int)$row[0]);
                $notes[] = $row;
            }
        }
        fclose($file);
    }
    
    $id = $maxId + 1;
    $date = date('Y-m-d H:i:s');
    $notes[] = [$id, $data['text'], $date];
    
    $file = fopen($csvFile, 'w');
    fputcsv($file, ['id', 'text', 'date'], ',', '"');
    foreach ($notes as $note) {
        fputcsv($file, $note, ',', '"');
    }
    fclose($file);
    
    http_response_code(201);
    echo json_encode(['id' => $id, 'text' => $data['text'], 'date' => $date]);
}

function deleteNote($csvFile, $id) {
    if (!file_exists($csvFile)) {
        http_response_code(404);
        echo json_encode(['error' => 'Note not found']);
        return;
    }
    
    $notes = [];
    $found = false;
    $file = fopen($csvFile, 'r');
    fgetcsv($file, 0, ',', '"');
    while ($row = fgetcsv($file, 0, ',', '"')) {
        if (!empty($row[0])) {
            if ((int)$row[0] === $id) {
                $found = true;
            } else {
                $notes[] = $row;
            }
        }
    }
    fclose($file);
    
    if (!$found) {
        http_response_code(404);
        echo json_encode(['error' => 'Note not found']);
        return;
    }
    
    $file = fopen($csvFile, 'w');
    fputcsv($file, ['id', 'text', 'date'], ',', '"');
    foreach ($notes as $note) {
        fputcsv($file, $note, ',', '"');
    }
    fclose($file);
    
    echo json_encode(['message' => 'Note deleted']);
}

