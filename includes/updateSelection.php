<?php
// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     if (session_status() === PHP_SESSION_NONE) { session_start(); }
//     if (!isset($_SESSION['email'])) {
//         http_response_code(403);
//         echo json_encode(['success' => false, 'error' => 'Acesso negado.']);
//         exit;
//     }
//
//     $allowedTypes = ['categoria', 'subcategoria'];
//     $ean = $_POST['ean'] ?? '';
//     $type = $_POST['type'] ?? '';
//     $value = $_POST['value'] ?? '';
//
//     if (!in_array($type, $allowedTypes, true)) {
//         echo json_encode(['success' => false, 'error' => 'Tipo inválido.']);
//         exit;
//     }
//
//     $query = $pdo->prepare("UPDATE produtos SET `$type` = :value WHERE ean = :ean");
//     $query->execute([
//         ':value' => $value,
//         ':ean' => $ean
//     ]);
//
//     echo json_encode(['success' => true]);
//     exit;
// }
