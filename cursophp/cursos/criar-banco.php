<?php
$caminhoPasta = __DIR__ . '/var/data';
if (!is_dir($caminhoPasta)) {
    mkdir($caminhoPasta, 0777, true);
}

$pdo = new PDO('sqlite:' . $caminhoPasta . '/banco.sqlite');
$pdo->exec("CREATE TABLE IF NOT EXISTS teste_conexao (id INTEGER PRIMARY KEY);");
echo "Banco forçado e criado com sucesso em: " . $caminhoPasta;