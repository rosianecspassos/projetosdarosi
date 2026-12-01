<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Idioma;
use app\models\Perfil;

class IdiomasController
{
    public function create(): void
    {
        $perfil = Perfil::buscarPrincipal();
        $perfil_id = $perfil?->getId();

        require __DIR__ . '/../../views/create/idioma.php';
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php');
            exit;
        }

        $idiomaNome = trim($_POST['idioma'] ?? '');
        $nivel = (int) ($_POST['nivel'] ?? 0);

        $perfil = Perfil::buscarPrincipal();
        $perfil_id = $perfil?->getId();

        $idioma = new Idioma(
            idioma: $idiomaNome,
            nivel: $nivel,
            perfil_id: $perfil_id
        );

        $idioma->salvar();

        header('Location: index.php');
        exit;
    }
}