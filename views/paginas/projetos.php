<?php


define('BASE_PATH', __DIR__);

// Configuração e classes
require_once __DIR__ . '/app/config/Conexao.php';
require_once __DIR__ . '/app/models/Projeto.php';
require_once __DIR__ . '/app/controllers/ProjetosController.php';


use app\Controllers\ProjetosController;



// Identifica a ação solicitada
$acao = $_GET['action'] ?? 'index';

// Instancia o controller
$controller = new ProjetosController();

// Executa a ação
switch ($acao) {

    case 'store':
        $controller->store();
        break;

    case 'create':
        $controller->create();
        break;

    default:
        $controller->index();
        break;
}


