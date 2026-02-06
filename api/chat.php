<?php
// Start session to maintain basic state if needed in future (e.g. user name, history context)
session_start();

// Validations
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Get raw POST data
$input = json_decode(file_get_contents('php://input'), true);
$userMessage = $input['message'] ?? '';

if (empty(trim($userMessage))) {
    echo json_encode(['response' => 'Por favor, escribe un mensaje.']);
    exit;
}

// Autoload-ish (Manual include since we are keeping it pure and simple)
require_once __DIR__ . '/../src/BotLogic.php';
$faqs = require __DIR__ . '/../config/faqs.php';

// Instantiate Logic
$bot = new Chat\BotLogic($faqs);
$response = $bot->findAnswer($userMessage);

// Simulate "thinking" delay for realism (optional)
usleep(500000); // 0.5 seconds

// Return JSON
header('Content-Type: application/json; charset=utf-8');
echo json_encode(['response' => $response, 'status' => 'success']);