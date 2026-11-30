<?php

namespace app\controllers;

use app\models\Perfil;
use app\models\Projeto;

class ProjetosController
{
    public function index(): void
    {
        $projetos = Projeto::listarTodos();

        require __DIR__ . '/../../views/templates/projetos.php';
    }

    public function create(): void
    {
        $perfil = Perfil::buscarPrincipal();
        $perfil_id = $perfil?->getId();

        require __DIR__ . '/../../views/create/projeto.php';
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=projetos');
            exit;
        }

        $nome_projeto = trim($_POST['nome_projeto'] ?? '');
        $imagem = trim($_POST['imagem'] ?? 'default.jpg');
        $url_github = trim($_POST['url_github'] ?? '');
        $url_projeto = trim($_POST['url_projeto'] ?? '');
        $descricao_projeto = trim($_POST['descricao_projeto'] ?? '');

        $perfilExistente = Perfil::buscarPrincipal();
        $perfil_id = $perfilExistente?->getId();

        $projeto = new Projeto(
            nome_projeto: $nome_projeto,
            imagem: $imagem !== '' ? $imagem : 'default.jpg',
            url_github: $url_github,
            url_projeto: $url_projeto,
            descricao_projeto: $descricao_projeto,
            perfil_id: $perfil_id
        );

        $projeto->atualizar();

        header('Location: index.php?action=projetos');
        exit;
    }
}