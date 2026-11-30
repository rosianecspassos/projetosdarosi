<?php

declare(strict_types=1);

define('BASE_PATH', __DIR__);

require_once BASE_PATH . '/app/config/Conexao.php';
require_once BASE_PATH . '/app/models/Perfil.php';
require_once BASE_PATH . '/app/models/Competencia.php';
require_once BASE_PATH . '/app/models/Curso.php';
require_once BASE_PATH . '/app/models/Formacao.php';
require_once BASE_PATH . '/app/models/Experiencia.php';
require_once BASE_PATH . '/app/models/Projeto.php';
require_once BASE_PATH . '/app/controllers/PerfilController.php';
require_once BASE_PATH . '/app/controllers/CompetenciasController.php';
require_once BASE_PATH . '/app/controllers/CursosController.php';
require_once BASE_PATH . '/app/controllers/ProjetosController.php';

use app\controllers\CompetenciasController;
use app\controllers\CursosController;
use app\controllers\PerfilController;
use app\controllers\ProjetosController;

$recurso = $_GET['resource'] ?? 'perfil';
$acao = $_GET['action'] ?? 'index';

switch ($recurso) {
    case 'sobre':
    case 'cursos':
        $controller = new CursosController();
        match ($acao) {
            'create' => $controller->create(),
            'store' => $controller->store(),
            'index', 'sobre' => $controller->index(),
            default => $controller->index(),
        };
        break;

    case 'competencias':
        $controller = new CompetenciasController();
        match ($acao) {
            'create' => $controller->create(),
            'store' => $controller->store(),
            default => $controller->create(),
        };
        break;

    case 'projetos':
        $controller = new ProjetosController();
        match ($acao) {
            'create' => $controller->create(),
            'store' => $controller->store(),
            'index' => $controller->index(),
            default => $controller->index(),
        };
        break;

    case 'perfil':
    default:
        $controller = new PerfilController();
        match ($acao) {
            'create' => $controller->create(),
            'store' => $controller->store(),
            'sobre' => (new CursosController())->index(),
            'index' => $controller->index(),
            default => $controller->index(),
        };
        break;
}