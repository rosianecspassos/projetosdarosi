<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Formacao;
use app\models\Perfil;

class FormacoesController
{
    public function index(): void
    {
        $perfil = Perfil::buscarPrincipal();
        $formacoes = $perfil !== null ? $perfil->getFormacoes() : Formacao::listarTodos();

        require __DIR__ . '/../../views/templates/home.php';
    }

    public function sobre(): void
    {
        $perfil = Perfil::buscarPrincipal();
        $formacoes = $perfil !== null ? $perfil->getFormacoes() : Formacao::listarTodos();

        require __DIR__ . '/../../views/templates/sobre.php';
    }

    public function create(): void
    {
        $id = isset($_GET['id']) && $_GET['id'] !== '' ? (int) $_GET['id'] : null;
        $formacao = null;

        if ($id !== null && method_exists(Formacao::class, 'buscarPorId')) {
            $formacao = Formacao::buscarPorId($id);
        }

        $id             = $formacao?->getId() ?? '';
        $nome_curso     = $formacao?->getNomeCurso() ?? '';
        $instituicao    = $formacao?->getInstituicao() ?? '';
        $nivel          = $formacao?->getNivel() ?? '';
        $especializacao = $formacao?->getEspecializacao() ?? '';

        require __DIR__ . '/../../views/create/formacao.php';
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /htdocs/site_pessoal/index.php?resource=formacoes');
            exit;
        }

        $id             = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : null;
        $nome_curso     = trim($_POST['nome_curso'] ?? '');
        $instituicao    = trim($_POST['instituicao'] ?? '');
        $nivel          = trim($_POST['nivel'] ?? '');
        $especializacao = trim($_POST['especializacao'] ?? '');

        if ($nome_curso === '' || $instituicao === '') {
            header('Location: /htdocs/site_pessoal/index.php?resource=formacoes&action=create');
            exit;
        }

        $perfil = Perfil::buscarPrincipal();
        $perfilId = $perfil?->getId();

        $formacao = new Formacao(
            $nome_curso,
            $instituicao,
            $nivel,
            $especializacao,
            $perfilId,
            $id
        );

        if (method_exists($formacao, 'salvar')) {
            $formacao->salvar();
        } elseif (method_exists($formacao, 'atualizar')) {
            $formacao->atualizar();
        }

        header('Location: /htdocs/site_pessoal/index.php?resource=perfil');
        exit;
    }
}
