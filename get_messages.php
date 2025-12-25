<?php
// Renvoie les messages stockés dans messages.json
$path = __DIR__ . '/messages.json';
if(!file_exists($path)){
    echo json_encode([]);
    exit;
}
$data = file_get_contents($path);
if(!$data){
    echo json_encode([]);
    exit;
}
$messages = json_decode($data, true);
if(!is_array($messages)) $messages = [];
// limiter à 500 derniers messages pour éviter de renvoyer trop
$messages = array_slice($messages, -500);
header('Content-Type: application/json; charset=utf-8');
echo json_encode($messages, JSON_UNESCAPED_UNICODE);
