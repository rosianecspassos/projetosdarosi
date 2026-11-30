<?php

require_once __DIR__ . '/app/config/Conexao.php';

try {

    $pdo = Conexao::getInstancia();

    echo "Conexão realizada com sucesso!";

} catch (PDOException $e) {

    echo "Erro: " . $e->getMessage();

}