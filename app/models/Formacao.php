<?php

declare(strict_types=1);

namespace app\models;

use app\config\Conexao;
use PDO;

class Formacao
{
    private ?int $id;
    private ?int $perfil_id;
    private string $nome_curso;
    private string $instituicao;
    private string $nivel;
    private string $especializacao;

    public function __construct(
        string $nome_curso,
        string $instituicao,
        string $nivel,
        string $especializacao,
        ?int $perfil_id = null,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->perfil_id = $perfil_id;
        $this->nome_curso = $nome_curso;
        $this->instituicao = $instituicao;
        $this->nivel = $nivel;
        $this->especializacao = $especializacao;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPerfilId(): ?int
    {
        return $this->perfil_id;
    }

    public function getNomeCurso(): string
    {
        return $this->nome_curso;
    }

    public function getInstituicao(): string
    {
        return $this->instituicao;
    }

    public function getNivel(): string
    {
        return $this->nivel;
    }

    public function getEspecializacao(): string
    {
        return $this->especializacao;
    }

    public function atualizar(): bool
    {
        $pdo = Conexao::getInstancia();

        if ($this->id !== null) {
            $sql = "UPDATE formacoes
                    SET perfil_id = :perfil_id,
                        nome_curso = :nome_curso,
                        instituicao = :instituicao,
                        nivel = :nivel,
                        especializacao = :especializacao
                    WHERE id = :id";
            $stmt = $pdo->prepare($sql);

            return $stmt->execute([
                ':perfil_id' => $this->perfil_id,
                ':nome_curso' => $this->nome_curso,
                ':instituicao' => $this->instituicao,
                ':nivel' => $this->nivel,
                ':especializacao' => $this->especializacao,
                ':id' => $this->id,
            ]);
        }

        $sql = "INSERT INTO formacoes (perfil_id, nome_curso, instituicao, nivel, especializacao)
                VALUES (:perfil_id, :nome_curso, :instituicao, :nivel, :especializacao)";
        $stmt = $pdo->prepare($sql);
        $ok = $stmt->execute([
            ':perfil_id' => $this->perfil_id,
            ':nome_curso' => $this->nome_curso,
            ':instituicao' => $this->instituicao,
            ':nivel' => $this->nivel,
            ':especializacao' => $this->especializacao,
        ]);

        if ($ok) {
            $this->id = (int) $pdo->lastInsertId();
        }

        return $ok;
    }

    public static function buscarPorId(int $id): ?self
    {
        $pdo = Conexao::getInstancia();

        $stmt = $pdo->prepare("SELECT * FROM formacoes WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $dados = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$dados) {
            return null;
        }

        return new self(
            (string) ($dados['nome_curso'] ?? ''),
            (string) ($dados['instituicao'] ?? ''),
            (string) ($dados['nivel'] ?? ''),
            (string) ($dados['especializacao'] ?? ''),
            isset($dados['perfil_id']) ? (int) $dados['perfil_id'] : null,
            isset($dados['id']) ? (int) $dados['id'] : null
        );
    }

    /** @return self[] */
    public static function listarTodos(): array
    {
        $pdo = Conexao::getInstancia();

        $stmt = $pdo->query("SELECT * FROM formacoes ORDER BY id DESC");
        $linhas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $formacoes = [];
        foreach ($linhas as $dados) {
            $formacoes[] = new self(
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
}