<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Idioma;
use app\models\Perfil;

class IdiomasController
{
    public function index(): void
    {
        $perfil = Perfil::buscarPrincipal();
        $idiomas = $perfil !== null ? $perfil->getIdiomas() : Idioma::listarTodos();

        require __DIR__ . '/../../views/templates/home.php';
    }

    public function sobre(): void
    {
        $perfil = Perfil::buscarPrincipal();
        $idiomas = $perfil !== null ? $perfil->getIdiomas() : Idioma::listarTodos();

        require __DIR__ . '/../../views/templates/sobre.php';
    }

    public function create(): void
    {
        $id = isset($_GET['id']) && $_GET['id'] !== '' ? (int) $_GET['id'] : null;
        $idioma = $id !== null ? Idioma::buscarPorId($id) : null;

        $id = $idioma?->getId() ?? '';
        $nome_idioma = $idioma?->getNomeIdioma() ?? '';
        $nivel_idioma = $idioma?->getNivelIdioma() ?? '';

        require __DIR__ . '/../../views/create/idioma.php';
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /htdocs/site_pessoal/index.php?resource=idiomas');
            exit;
        }

        $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : null;
        $nome_idioma = trim($_POST['nome_idioma'] ?? '');
        $nivel_idioma = (int) ($_POST['nivel_idioma'] ?? 0);

        $perfil = Perfil::buscarPrincipal();
        $perfilId = $perfil?->getId();

        $idioma = new Idioma(
            $nome_idioma,
            $nivel_idioma,
            $perfilId,
            $id
        );

        $idioma->salvar();

        header('Location: /htdocs/site_pessoal/index.php?resource=perfil');
        exit;
    }
}