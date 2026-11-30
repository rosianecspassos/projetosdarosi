<?php

namespace app\controllers;

use app\models\Competencia;
use app\models\Perfil;

class CompetenciasController
{
    public function create(): void
    {
        $perfil = Perfil::buscarPrincipal();
        $perfil_id = $perfil?->getId();

        require __DIR__ . '/../../views/create/competencia.php';
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=index');
            exit;
        }

        $titulo_competencia = trim($_POST['titulo_competencia'] ?? '');
        $nivel_competencia = trim($_POST['nivel_competencia'] ?? '');

        $perfilExistente = Perfil::buscarPrincipal();
        $perfil_id = $perfilExistente?->getId();

        $competencia = new Competencia(
            titulo_competencia: $titulo_competencia,
            nivel_competencia: $nivel_competencia,
            perfil_id: $perfil_id
        );

        $competencia->atualizar();

        header('Location: index.php?action=index');
        exit;
    }
}