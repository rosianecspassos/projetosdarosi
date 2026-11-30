<?php

declare(strict_types=1);

namespace app\models;

use app\config\Conexao;
use PDO;

class Projeto
{
    private ?int $id;
    private ?int $perfil_id;
    private string $nome_projeto;
    private string $imagem;
    private string $url_github;
    private string $url_projeto;
    private string $descricao_projeto;

    public function __construct(
        string $nome_projeto,
        string $imagem,
        string $url_github,
        string $url_projeto,
        string $descricao_projeto,
        ?int $perfil_id = null,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->perfil_id = $perfil_id;
        $this->nome_projeto = $nome_projeto;
        $this->imagem = $imagem;
        $this->url_github = $url_github;
        $this->url_projeto = $url_projeto;
        $this->descricao_projeto = $descricao_projeto;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPerfilId(): ?int
    {
        return $this->perfil_id;
    }

    public function getNomeProjeto(): string
    {
        return $this->nome_projeto;
    }

    public function getImagem(): string
    {
        return $this->imagem;
    }

    public function getUrlGitHub(): string
    {
        return $this->url_github;
    }

    public function getUrlProjeto(): string
    {
        return $this->url_projeto;
    }

    public function getDescricaoProjeto(): string
    {
        return $this->descricao_projeto;
    }

    public function atualizar(): bool
    {
        $pdo = Conexao::getInstancia();

        if ($this->id !== null) {
            $sql = "UPDATE projetos
                    SET perfil_id = :perfil_id,
                        nome_projeto = :nome_projeto,
                        imagem = :imagem,
                        url_github = :url_github,
                        url_projeto = :url_projeto,
                        descricao_projeto = :descricao_projeto
                    WHERE id = :id";
            $stmt = $pdo->prepare($sql);

            return $stmt->execute([
                ':perfil_id' => $this->perfil_id,
                ':nome_projeto' => $this->nome_projeto,
                ':imagem' => $this->imagem,
                ':url_github' => $this->url_github,
                ':url_projeto' => $this->url_projeto,
                ':descricao_projeto' => $this->descricao_projeto,
                ':id' => $this->id,
            ]);
        }

        $sql = "INSERT INTO projetos (perfil_id, nome_projeto, imagem, url_github, url_projeto, descricao_projeto)
                VALUES (:perfil_id, :nome_projeto, :imagem, :url_github, :url_projeto, :descricao_projeto)";
        $stmt = $pdo->prepare($sql);
        $ok = $stmt->execute([
            ':perfil_id' => $this->perfil_id,
            ':nome_projeto' => $this->nome_projeto,
            ':imagem' => $this->imagem,
            ':url_github' => $this->url_github,
            ':url_projeto' => $this->url_projeto,
            ':descricao_projeto' => $this->descricao_projeto,
        ]);

        if ($ok) {
            $this->id = (int) $pdo->lastInsertId();
        }

        return $ok;
    }

    public static function buscarPorId(int $id): ?self
    {
        $pdo = Conexao::getInstancia();

        $stmt = $pdo->prepare("SELECT * FROM projetos WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $dados = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$dados) {
            return null;
        }

        return new self(
            (string) ($dados['nome_projeto'] ?? ''),
            (string) ($dados['imagem'] ?? ''),
            (string) ($dados['url_github'] ?? ''),
            (string) ($dados['url_projeto'] ?? ''),
            (string) ($dados['descricao_projeto'] ?? ''),
            isset($dados['perfil_id']) ? (int) $dados['perfil_id'] : null,
            isset($dados['id']) ? (int) $dados['id'] : null
        );
    }

    /** @return self[] */
    public static function listarTodos(): array
    {
        $pdo = Conexao::getInstancia();

        $stmt = $pdo->query("SELECT * FROM projetos ORDER BY id DESC");
        $linhas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $projetos = [];
        foreach ($linhas as $dados) {
            $projetos[] = new self(
                (string) ($dados['nome_projeto'] ?? ''),
                (string) ($dados['imagem'] ?? ''),
                (string) ($dados['url_github'] ?? ''),
                (string) ($dados['url_projeto'] ?? ''),
                (string) ($dados['descricao_projeto'] ?? ''),
                isset($dados['perfil_id']) ? (int) $dados['perfil_id'] : null,
                isset($dados['id']) ? (int) $dados['id'] : null
            );
        }

        return $projetos;
    }
}