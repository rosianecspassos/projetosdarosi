<?php

namespace app\controllers;

use app\models\Formacao;
use app\models\Perfil;

class FormacoesController
{
    public function create(): void
    {
        $perfil = Perfil::buscarPrincipal();
        $perfil_id = $perfil?->getId();

        require __DIR__ . '/../../views/create/formacao.php';
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=index');
            exit;
        }

        $nome_curso = trim($_POST['nome_curso'] ?? '');
        $instituicao = trim($_POST['instituicao'] ?? '');
        $nivel = trim($_POST['nivel'] ?? '');
        $especializacao = trim($_POST['especializacao'] ?? '');

        $perfilExistente = Perfil::buscarPrincipal();
        $perfil_id = $perfilExistente?->getId();

        $formacao = new Formacao(
            nome_curso: $nome_curso,
            instituicao: $instituicao,
            nivel: $nivel,
            especializacao: $especializacao,
            perfil_id: $perfil_id
        );

        $formacao->atualizar();

        header('Location: index.php?action=index');
        exit;
    }
}