<?php
// Enregistre un message envoyé via POST dans messages.json
$path = __DIR__ . '/messages.json';
$name = isset($_POST['name']) ? trim($_POST['name']) : 'Anonyme';
$role = isset($_POST['role']) ? trim($_POST['role']) : 'User';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';
$adminPass = isset($_POST['adminPass']) ? $_POST['adminPass'] : '';
if($message === ''){
    echo json_encode(['success' => false, 'error' => 'Message vide']);
    exit;
}
if($role === 'Admin'){
    // Mot de passe admin (à changer si besoin)
    $expected = 'admin123';
    if($adminPass !== $expected){
        echo json_encode(['success' => false, 'error' => 'Mot de passe administrateur incorrect']);
        exit;
    }
}
$entry = [
    'name' => htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
    'role' => $role,
    'message' => htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
    'time' => date('Y-m-d H:i:s')
];
// lecture et écriture safe
$messages = [];
if(file_exists($path)){
    $contents = file_get_contents($path);
    $messages = json_decode($contents, true);
    if(!is_array($messages)) $messages = [];
}
$messages[] = $entry;
file_put_contents($path, json_encode($messages, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
header('Content-Type: application/json; charset=utf-8');
echo json_encode(['success' => true]);
