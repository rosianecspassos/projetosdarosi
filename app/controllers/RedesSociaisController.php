<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Perfil;
use app\models\RedeSocial;

class RedesSociaisController
{
    public function create(): void
    {
        $perfil = Perfil::buscarPrincipal();
        $perfil_id = $perfil?->getId();

        require __DIR__ . '/../../views/create/rede_social.php';
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php');
            exit;
        }

        $nome = trim($_POST['nome'] ?? '');
        $url = trim($_POST['url'] ?? '');
        $icone = trim($_POST['icone'] ?? '');

        $perfil = Perfil::buscarPrincipal();
        $perfil_id = $perfil?->getId();

        $rede = new RedeSocial(
            nome: $nome,
            url: $url,
            icone: $icone,
            perfil_id: $perfil_id
        );

        $rede->salvar();

        header('Location: index.php');
        exit;
    }
}