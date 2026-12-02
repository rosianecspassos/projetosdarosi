<?php

namespace app\controllers;

use app\models\Experiencia;
use app\models\Perfil;

class ExperienciasController
{
    public function create(): void
    {
        $perfil = Perfil::buscarPrincipal();
        $perfil_id = $perfil?->getId();

        require __DIR__ . '/../../views/create/experiencia.php';
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=index');
            exit;
        }

        $cargo = trim($_POST['cargo'] ?? '');
        $empresa = trim($_POST['empresa'] ?? '');
        $periodo = trim($_POST['periodo'] ?? '');
        $descricao_cargo = trim($_POST['descricao_cargo'] ?? '');

        if ($cargo === '' || $periodo === '') {
            header('Location: index.php?action=index');
            exit;
        }

        $perfilExistente = Perfil::buscarPrincipal();
        $perfil_id = $perfilExistente?->getId();

        $experiencia = new Experiencia(
            cargo: $cargo,
            empresa: $empresa,
            periodo: $periodo,
            descricao_cargo: $descricao_cargo,
            perfil_id: $perfil_id
        );

        $experiencia->atualizar();

        header('Location: index.php?action=index');
        exit;
    }
}