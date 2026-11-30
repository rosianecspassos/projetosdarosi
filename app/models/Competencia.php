<?php

namespace app\models;

use app\config\Conexao;
use PDO;

class Competencia
{
    private ?int $id;
    private ?int $perfil_id;
    private string $titulo_competencia;
    private string $nivel_competencia;

    public function __construct(
        string $titulo_competencia,
        string $nivel_competencia,
        ?int $perfil_id = null,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->perfil_id = $perfil_id;
        $this->titulo_competencia = $titulo_competencia;
        $this->nivel_competencia = $nivel_competencia;
    }

    public function getId(): ?int { return $this->id; }
    public function getPerfilId(): ?int { return $this->perfil_id; }
    public function getTituloCompetencia(): string { return $this->titulo_competencia; }
    public function getNivelCompetencia(): string { return $this->nivel_competencia; }

    public function atualizar(): bool
    {
        $pdo = Conexao::getInstancia();

        if ($this->id !== null) {
            $sql = "UPDATE competencias
                    SET perfil_id = :perfil_id,
                        titulo_competencia = :titulo_competencia,
                        nivel_competencia = :nivel_competencia
                    WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([
                ':perfil_id' => $this->perfil_id,
                ':titulo_competencia' => $this->titulo_competencia,
                ':nivel_competencia' => $this->nivel_competencia,
                ':id' => $this->id,
            ]);
        }

        $sql = "INSERT INTO competencias (perfil_id, titulo_competencia, nivel_competencia)
                VALUES (:perfil_id, :titulo_competencia, :nivel_competencia)";
        $stmt = $pdo->prepare($sql);
        $ok = $stmt->execute([
            ':perfil_id' => $this->perfil_id,
            ':titulo_competencia' => $this->titulo_competencia,
            ':nivel_competencia' => $this->nivel_competencia,
        ]);

        if ($ok) {
            $this->id = (int) $pdo->lastInsertId();
        }

        return $ok;
    }

    public static function buscarPorId(int $id): ?self
    {
        $pdo = Conexao::getInstancia();

        $stmt = $pdo->prepare("SELECT * FROM competencias WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $dados = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$dados) {
            return null;
        }

        return new self(
            (string) ($dados['titulo_competencia'] ?? ''),
            (string) ($dados['nivel_competencia'] ?? ''),
            isset($dados['perfil_id']) ? (int) $dados['perfil_id'] : null,
            isset($dados['id']) ? (int) $dados['id'] : null
        );
    }

    /** @return self[] */
    public static function listarTodos(): array
    {
        $pdo = Conexao::getInstancia();

        $stmt = $pdo->query("SELECT * FROM competencias ORDER BY id ASC");
        $linhas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $competencias = [];
        foreach ($linhas as $dados) {
            $competencias[] = new self(
                (string) ($dados['titulo_competencia'] ?? ''),
                (string) ($dados['nivel_competencia'] ?? ''),
                isset($dados['perfil_id']) ? (int) $dados['perfil_id'] : null,
                isset($dados['id']) ? (int) $dados['id'] : null
            );
        }

        return $competencias;
    }
}