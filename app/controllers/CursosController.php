<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Competencia;
use app\models\Curso;
use app\models\Experiencia;
use app\models\Formacao;
use app\models\Perfil;

class CursosController
{
    public function index(): void
    {
        $perfil = Perfil::buscarPrincipal();
        $cursos = Curso::listarTodos();
        $competencias = Competencia::listarTodos();
        $formacoes = Formacao::listarTodos();
        $experiencias = Experiencia::listarTodos();

        require __DIR__ . '/../../views/templates/sobre.php';
    }

    public function create(): void
    {
        require __DIR__ . '/../../views/create/curso.php';
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=sobre');
            exit;
        }

        $nome_curso = trim($_POST['nome_curso'] ?? '');
        $nome_instituicao = trim($_POST['nome_instituicao'] ?? '');
        $descricao_curso = trim($_POST['descricao_curso'] ?? '');
        $icone = trim($_POST['icone'] ?? '');
        $certificacao = trim($_POST['certificacao'] ?? '');

        $curso = new Curso(
            nome_curso: $nome_curso,
            nome_instituicao: $nome_instituicao,
            descricao_curso: $descricao_curso,
            icone: $icone,
            certificacao: $certificacao
        );

        $curso->atualizar();

        header('Location: index.php?action=sobre');
        exit;
    }
}