<?php
require_once 'config.php';
require_once __DIR__ . '/../includes/auth_class.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['email'])) {
    http_response_code(403);
    echo "Acesso negado.";
    exit;
}

$allowedColumns = ['id_produto', 'EAN13', 'Referencia', 'Descricao', 'Categoria', 'SubCategoria', 'Marca', 'a_venda', 'quantidade_minima'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mapping = $_POST['mapping'] ?? [];
    if (!is_array($mapping) || empty($mapping)) {
        echo "Mapeamento inválido.";
        exit;
    }

    if (!isset($_FILES['csvFile']) || $_FILES['csvFile']['error'] !== UPLOAD_ERR_OK) {
        echo "Erro no upload do arquivo.";
        exit;
    }

    $fileTmp = $_FILES['csvFile']['tmp_name'];
    $handle = fopen($fileTmp, 'r');
    if ($handle === false) {
        echo "Erro ao abrir o arquivo.";
        exit;
    }

    $columns = fgetcsv($handle, 1000, ',');

    $validMapping = [];
    foreach ($mapping as $dbColumn => $csvColumn) {
        if (in_array($dbColumn, $allowedColumns, true)) {
            $validMapping[$dbColumn] = $csvColumn;
        }
    }

    if (empty($validMapping)) {
        fclose($handle);
        echo "Nenhuma coluna válida no mapeamento.";
        exit;
    }

    $escapedColumns = array_map(function ($col) {
        return '`' . str_replace('`', '``', $col) . '`';
    }, array_keys($validMapping));

    $placeholders = implode(', ', array_fill(0, count($validMapping), '?'));
    $sql = "INSERT INTO nome_tabela (" . implode(', ', $escapedColumns) . ") VALUES ($placeholders)";
    $stmt = $pdo->prepare($sql);

    while (($data = fgetcsv($handle, 1000, ',')) !== false) {
        $insertData = [];
        foreach ($validMapping as $dbColumn => $csvColumn) {
            $index = array_search($csvColumn, $columns);
            $insertData[] = $index !== false ? $data[$index] : null;
        }
        $stmt->execute($insertData);
    }
    fclose($handle);

    echo "Dados importados com sucesso!";
}
?>