<?php

declare(strict_types=1);

namespace app\models;

use app\config\Conexao;
use PDO;

class Perfil
{
    private ?int $id;
    private string $nome;
    private string $titulo;
    private string $resumo;
    private string $fotoPerfil;
    private string $email;
    private string $telefone;

    public function __construct(
        string $nome,
        string $titulo,
        string $resumo,
        string $fotoPerfil,
        string $email,
        string $telefone,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->nome = $nome;
        $this->titulo = $titulo;
        $this->resumo = $resumo;
        $this->fotoPerfil = $fotoPerfil;
        $this->email = $email;
        $this->telefone = $telefone;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function getResumo(): string
    {
        return $this->resumo;
    }

    public function getFotoPerfil(): string
    {
        return $this->fotoPerfil;
    }

    public function getEmailContato(): string
    {
        return $this->email;
    }

    public function getTelefone(): string
    {
        return $this->telefone;
    }

    public function atualizar(): bool
    {
        $pdo = Conexao::getInstancia();

        if ($this->id !== null) {
            $sql = "UPDATE perfis
                    SET nome = :nome,
                        titulo = :titulo,
                        resumo = :resumo,
                        fotoPerfil = :fotoPerfil,
                        email = :email,
                        telefone = :telefone
                    WHERE id = :id";
            $stmt = $pdo->prepare($sql);

            return $stmt->execute([
                ':nome' => $this->nome,
                ':titulo' => $this->titulo,
                ':resumo' => $this->resumo,
                ':fotoPerfil' => $this->fotoPerfil,
                ':email' => $this->email,
                ':telefone' => $this->telefone,
                ':id' => $this->id,
            ]);
        }

        $sql = "INSERT INTO perfis (nome, titulo, resumo, fotoPerfil, email, telefone)
                VALUES (:nome, :titulo, :resumo, :fotoPerfil, :email, :telefone)";
        $stmt = $pdo->prepare($sql);
        $ok = $stmt->execute([
            ':nome' => $this->nome,
            ':titulo' => $this->titulo,
            ':resumo' => $this->resumo,
            ':fotoPerfil' => $this->fotoPerfil,
            ':email' => $this->email,
            ':telefone' => $this->telefone,
        ]);

        if ($ok) {
            $this->id = (int) $pdo->lastInsertId();
        }

        return $ok;
    }

    public static function buscarPrincipal(): ?self
    {
        $pdo = Conexao::getInstancia();

        $stmt = $pdo->query("SELECT * FROM perfis LIMIT 1");
        $dados = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$dados) {
            return null;
        }

        return new self(
            (string) ($dados['nome'] ?? ''),
            (string) ($dados['titulo'] ?? ''),
            (string) ($dados['resumo'] ?? ''),
            (string) ($dados['fotoPerfil'] ?? ''),
            (string) ($dados['email'] ?? ''),
            (string) ($dados['telefone'] ?? ''),
            isset($dados['id']) ? (int) $dados['id'] : null
        );
    }

    /** @return Formacao[] */
    public function getFormacoes(): array
    {
        if ($this->id === null) {
            return [];
        }

        $pdo = Conexao::getInstancia();
        $stmt = $pdo->prepare("SELECT * FROM formacoes WHERE perfil_id = :perfil_id ORDER BY id DESC");
        $stmt->execute([':perfil_id' => $this->id]);
        $linhas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $formacoes = [];
        foreach ($linhas as $dados) {
            $formacoes[] = new Formacao(
                (string) ($dados['nome_curso'] ?? ''),
                (string) ($dados['instituicao'] ?? ''),
                (string) ($dados['nivel'] ?? ''),
                (string) ($dados['especializacao'] ?? ''),
                isset($dados['perfil_id']) ? (int) $dados['perfil_id'] : null,
                isset($dados['id']) ? (int) $dados['id'] : null
            );
        }

        return $formacoes;
    }

    /** @return Experiencia[] */
    public function getExperiencias(): array
    {
        if ($this->id === null) {
            return [];
        }

        $pdo = Conexao::getInstancia();
        $stmt = $pdo->prepare("SELECT * FROM experiencias WHERE perfil_id = :perfil_id ORDER BY id DESC");
        $stmt->execute([':perfil_id' => $this->id]);
        $linhas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $experiencias = [];
        foreach ($linhas as $dados) {
            $experiencias[] = new Experiencia(
                (string) ($dados['cargo'] ?? ''),
                (string) ($dados['empresa'] ?? ''),
                (string) ($dados['periodo'] ?? ''),
                (string) ($dados['descricao_cargo'] ?? ''),
                isset($dados['perfil_id']) ? (int) $dados['perfil_id'] : null,
                isset($dados['id']) ? (int) $dados['id'] : null
            );
        }

        return $experiencias;
    }

    /** @return Competencia[] */
    public function getCompetencias(?int $limite = null): array
    {
        if ($this->id === null) {
            return [];
        }

        $pdo = Conexao::getInstancia();
        $sql = "SELECT * FROM competencias WHERE perfil_id = :perfil_id ORDER BY id ASC";
        if ($limite !== null) {
            $sql .= " LIMIT :limite";
        }

        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':perfil_id', $this->id, PDO::PARAM_INT);

        if ($limite !== null) {
            $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        }

        $stmt->execute();
        $linhas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $competencias = [];
        foreach ($linhas as $dados) {
            $competencias[] = new Competencia(
                (string) ($dados['titulo_competencia'] ?? ''),
                (string) ($dados['nivel_competencia'] ?? ''),
                isset($dados['perfil_id']) ? (int) $dados['perfil_id'] : null,
                isset($dados['id']) ? (int) $dados['id'] : null
            );
        }

        return $competencias;
    }

    /** @return Idioma[] */
    public function getIdiomas(): array
    {
        if ($this->id === null) {
            return [];
        }

        $pdo = Conexao::getInstancia();
        $stmt = $pdo->prepare("SELECT * FROM idiomas WHERE perfil_id = :perfil_id ORDER BY id ASC");
        $stmt->execute([':perfil_id' => $this->id]);
        $linhas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $idiomas = [];
        foreach ($linhas as $dados) {
            $idiomas[] = new Idioma(
                (string) ($dados['idioma'] ?? ''),
                isset($dados['nivel']) ? (int) $dados['nivel'] : 0,
                isset($dados['perfil_id']) ? (int) $dados['perfil_id'] : null,
                isset($dados['id']) ? (int) $dados['id'] : null
            );
        }

        return $idiomas;
    }

    /** @return RedeSocial[] */
    public function getRedesSociais(): array
    {
        if ($this->id === null) {
            return [];
        }

        $pdo = Conexao::getInstancia();
        $stmt = $pdo->prepare("SELECT * FROM redes_sociais WHERE perfil_id = :perfil_id ORDER BY id ASC");
        $stmt->execute([':perfil_id' => $this->id]);
        $linhas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $redes = [];
        foreach ($linhas as $dados) {
            $redes[] = new RedeSocial(
                (string) ($dados['nome'] ?? ''),
                (string) ($dados['url'] ?? ''),
                (string) ($dados['icone'] ?? ''),
                isset($dados['perfil_id']) ? (int) $dados['perfil_id'] : null,
                isset($dados['id']) ? (int) $dados['id'] : null
            );
        }

        return $redes;
    }
}