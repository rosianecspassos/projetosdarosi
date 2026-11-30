<?php

namespace app\models;

use app\config\Conexao;
use PDO;

class Curso
{
    private ?int $id;
    private string $nome_curso;
    private string $nome_instituicao;
    private string $descricao_curso;
    private string $icone;
    private string $certificacao;

    public function __construct(
        string $nome_curso,
        string $nome_instituicao,
        string $descricao_curso,
        string $icone,
        string $certificacao,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->nome_curso = $nome_curso;
        $this->nome_instituicao = $nome_instituicao;
        $this->descricao_curso = $descricao_curso;
        $this->icone = $icone;
        $this->certificacao = $certificacao;
    }

    public function getId(): ?int { return $this->id; }
    public function getNomeCurso(): string { return $this->nome_curso; }
    public function getNomeInstituicao(): string { return $this->nome_instituicao; }
    public function getIcone(): string { return $this->icone; }
    public function getDescricaoCurso(): string { return $this->descricao_curso; }
    public function getCertificacao(): string { return $this->certificacao; }

    public function atualizar(): bool
    {
        $pdo = Conexao::getInstancia();

        if ($this->id !== null) {
            $sql = "UPDATE cursos
                    SET nome_curso = :nome_curso,
                        nome_instituicao = :nome_instituicao,
                        descricao_curso = :descricao_curso,
                        icone = :icone,
                        certificacao = :certificacao
                    WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([
                ':nome_curso' => $this->nome_curso,
                ':nome_instituicao' => $this->nome_instituicao,
                ':descricao_curso' => $this->descricao_curso,
                ':icone' => $this->icone,
                ':certificacao' => $this->certificacao,
                ':id' => $this->id,
            ]);
        }

        $sql = "INSERT INTO cursos (nome_curso, nome_instituicao, descricao_curso, icone, certificacao)
                VALUES (:nome_curso, :nome_instituicao, :descricao_curso, :icone, :certificacao)";
        $stmt = $pdo->prepare($sql);
        $ok = $stmt->execute([
            ':nome_curso' => $this->nome_curso,
            ':nome_instituicao' => $this->nome_instituicao,
            ':descricao_curso' => $this->descricao_curso,
            ':icone' => $this->icone,
            ':certificacao' => $this->certificacao,
        ]);

        if ($ok) {
            $this->id = (int) $pdo->lastInsertId();
        }

        return $ok;
    }

    public static function buscarCurso(): ?self
    {
        $pdo = Conexao::getInstancia();

        $stmt = $pdo->query("SELECT * FROM cursos LIMIT 1");
        $dados = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$dados) {
            return null;
        }

        return new self(
            (string) ($dados['nome_curso'] ?? ''),
            (string) ($dados['nome_instituicao'] ?? ''),
            (string) ($dados['descricao_curso'] ?? ''),
            (string) ($dados['icone'] ?? ''),
            (string) ($dados['certificacao'] ?? ''),
            isset($dados['id']) ? (int) $dados['id'] : null
        );
    }

    /** @return self[] */
    public static function listarTodos(): array
    {
        $pdo = Conexao::getInstancia();

        $stmt = $pdo->query("SELECT * FROM cursos ORDER BY id DESC");
        $linhas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $cursos = [];
        foreach ($linhas as $dados) {
            $cursos[] = new self(
                (string) ($dados['nome_curso'] ?? ''),
                (string) ($dados['nome_instituicao'] ?? ''),
                (string) ($dados['descricao_curso'] ?? ''),
                (string) ($dados['icone'] ?? ''),
                (string) ($dados['certificacao'] ?? ''),
                isset($dados['id']) ? (int) $dados['id'] : null
            );
        }

        return $cursos;
    }
}