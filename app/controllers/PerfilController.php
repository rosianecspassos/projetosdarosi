<?php

namespace app\controllers;

use app\models\Perfil;

class PerfilController
{
    public function index(): void
    {
        $perfil = Perfil::buscarPrincipal();

        $nome = $perfil?->getNome() ?? '';
        $titulo = $perfil?->getTitulo() ?? '';
        $resumo = $perfil?->getResumo() ?? '';
        $fotoPerfil = $perfil?->getFotoPerfil() ?: 'default.jpg';
        $email = $perfil?->getEmailContato() ?? '';
        $telefone = $perfil?->getTelefone() ?? '';

        $competencias = $perfil?->getCompetencias(3) ?? [];
        $formacoes = $perfil?->getFormacoes() ?? [];
        $experiencias = $perfil?->getExperiencias() ?? [];

        require __DIR__ . '/../../views/templates/home.php';
    }

    public function create(): void
    {
        $perfil = Perfil::buscarPrincipal();

        $nome = $perfil?->getNome() ?? '';
        $titulo = $perfil?->getTitulo() ?? '';
        $resumo = $perfil?->getResumo() ?? '';
        $fotoPerfil = $perfil?->getFotoPerfil() ?? '';
        $email = $perfil?->getEmailContato() ?? '';
        $telefone = $perfil?->getTelefone() ?? '';

        require __DIR__ . '/../../views/create/perfil.php';
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=index');
            exit;
        }

        $nome = trim($_POST['nome'] ?? '');
        $titulo = trim($_POST['titulo'] ?? '');
        $resumo = trim($_POST['resumo'] ?? '');
        $foto = trim($_POST['foto'] ?? 'default.jpg');
        $email = trim($_POST['email'] ?? '');
        $telefone = trim($_POST['telefone'] ?? '');

        $perfilExistente = Perfil::buscarPrincipal();
        $id = $perfilExistente?->getId();

        $perfil = new Perfil(
            nome: $nome,
            titulo: $titulo,
            resumo: $resumo,
          fotoPerfil: $foto !== '' ? $foto : '/htdocs/site_pessoal/public/img/rosiane.jpeg',
            email: $email,
            telefone: $telefone,
            id: $id
        );

        $perfil->atualizar();

        header('Location: index.php?action=index');
        exit;
    }
}