<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Competencia;
use app\models\Experiencia;
use app\models\Formacao;
use app\models\Idioma;
use app\models\Perfil;
use app\models\RedeSocial;

class PerfilController
{
    private const FOTO_PADRAO = '/htdocs/site_pessoal/public/img/rosiane.jpeg';

    public function index(): void
    {
        $perfil = Perfil::buscarPrincipal();

        $nome = $perfil?->getNome() ?? '';
        $titulo = $perfil?->getTitulo() ?? '';
        $resumo = $perfil?->getResumo() ?? '';
        $fotoPerfil = $perfil?->getFotoPerfil() ?: self::FOTO_PADRAO;
        $email = $perfil?->getEmailContato() ?? '';
        $telefone = $perfil?->getTelefone() ?? '';

        $competencias = $perfil !== null ? $perfil->getCompetencias() : Competencia::listarTodos();
        $formacoes    = $perfil !== null ? $perfil->getFormacoes() : Formacao::listarTodos();
        $experiencias = $perfil !== null ? $perfil->getExperiencias() : Experiencia::listarTodos();
        $idiomas      = $perfil !== null ? $perfil->getIdiomas() : Idioma::listarTodos();
        $redesSociais = $perfil !== null ? $perfil->getRedesSociais() : RedeSocial::listarTodos();

        require __DIR__ . '/../../views/templates/home.php';
    }
public function create(): void
    {
        $perfil = Perfil::buscarPrincipal();

        $id = $perfil?->getId();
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
            header('Location: index.php?resource=perfil');
            exit;
        }

        $nome = trim($_POST['nome'] ?? '');
        $titulo = trim($_POST['titulo'] ?? '');
        $resumo = trim($_POST['resumo'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telefone = trim($_POST['telefone'] ?? '');

        $perfilExistente = Perfil::buscarPrincipal();
        $id = $perfilExistente?->getId();
        $caminhoFoto = $perfilExistente?->getFotoPerfil() ?: self::FOTO_PADRAO;

        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $extensao = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            $permitidas = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

            if (in_array($extensao, $permitidas, true)) {
                $diretorioDestino = __DIR__ . '/../../public/img';
                if (!is_dir($diretorioDestino)) {
                    mkdir($diretorioDestino, 0755, true);
                }

                $nomeArquivo = 'perfil_' . uniqid('', true) . '.' . $extensao;
                $destinoFisico = $diretorioDestino . '/' . $nomeArquivo;

                if (move_uploaded_file($_FILES['foto']['tmp_name'], $destinoFisico)) {
                    $caminhoFoto = '/htdocs/site_pessoal/public/img/' . $nomeArquivo;
                }
            }
        }

        $perfil = new Perfil(
            nome: $nome,
            titulo: $titulo,
            resumo: $resumo,
            fotoPerfil: $caminhoFoto,
            email: $email,
            telefone: $telefone,
            id: $id
        );

        $perfil->atualizar();

        header('Location: index.php?resource=perfil');
        exit;
    }
   
}