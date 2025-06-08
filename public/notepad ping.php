<?php
header('Content-Type: application/json');
echo json_encode(['message' => 'API OK', 'time' => date('H:i:s')]);
?>