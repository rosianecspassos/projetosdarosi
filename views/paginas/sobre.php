<?php


define('BASE_PATH', __DIR__);

// Configuração e classes
require_once __DIR__ . '/app/config/Conexao.php';
require_once __DIR__ . '/app/models/Competencia.php';
require_once __DIR__ . '/app/controllers/CompetenciasController.php';
require_once __DIR__ . '/app/models/Curso.php';
require_once __DIR__ . '/app/controllers/CursosController.php';


use app\Controllers\CompetenciasController;

use app\controllers\CursosController;

// Identifica a ação solicitada
$acao = $_GET['action'] ?? 'index';

// Instancia o controller
$controller = new CompetenciasController();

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


// Identifica a ação solicitada
$acao = $_GET['action'] ?? 'index';

// Instancia o controller
$controller2 = new CursosController();

// Executa a ação
switch ($acao) {

    case 'store':
        $controller2->store();
        break;

    case 'create':
        $controller2->create();
        break;

    default:
        $controller2->index();
        break;
}

