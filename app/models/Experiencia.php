<?php

declare(strict_types=1);

namespace app\models;

use app\config\Conexao;
use PDO;

class Experiencia
{
    private ?int $id;
    private ?int $perfil_id;
    private string $cargo;
    private string $empresa;
    private string $periodo;
    private string $descricao_cargo;

    public function __construct(
        string $cargo,
        string $empresa,
        string $periodo,
        string $descricao_cargo,
        ?int $perfil_id = null,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->perfil_id = $perfil_id;
        $this->cargo = $cargo;
        $this->empresa = $empresa;
        $this->periodo = $periodo;
        $this->descricao_cargo = $descricao_cargo;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPerfilId(): ?int
    {
        return $this->perfil_id;
    }

    public function getCargo(): string
    {
        return $this->cargo;
    }

    public function getEmpresa(): string
    {
        return $this->empresa;
    }

    public function getPeriodo(): string
    {
        return $this->periodo;
    }

    public function getDescricao(): string
    {
        return $this->descricao_cargo;
    }

    public function salvar(): bool
    {
        return $this->atualizar();
    }

    public function atualizar(): bool
    {
        $pdo = Conexao::getInstancia();

        if ($this->id !== null) {
            $sql = "UPDATE experiencias
                    SET perfil_id = :perfil_id,
                        cargo = :cargo,
                        empresa = :empresa,
                        periodo = :periodo,
                        descricao_cargo = :descricao_cargo
                    WHERE id = :id";
            $stmt = $pdo->prepare($sql);

            return $stmt->execute([
                ':perfil_id'       => $this->perfil_id,
                ':cargo'           => $this->cargo,
                ':empresa'         => $this->empresa,
                ':periodo'         => $this->periodo,
                ':descricao_cargo' => $this->descricao_cargo,
                ':id'              => $this->id,
            ]);
        }

        $sql = "INSERT INTO experiencias (perfil_id, cargo, empresa, periodo, descricao_cargo)
                VALUES (:perfil_id, :cargo, :empresa, :periodo, :descricao_cargo)";
        $stmt = $pdo->prepare($sql);
        $ok = $stmt->execute([
            ':perfil_id'       => $this->perfil_id,
            ':cargo'           => $this->cargo,
            ':empresa'         => $this->empresa,
            ':periodo'         => $this->periodo,
            ':descricao_cargo' => $this->descricao_cargo,
        ]);

        if ($ok) {
            $this->id = (int) $pdo->lastInsertId();
        }

        return $ok;
    }

    public static function buscarPorId(int $id): ?self
    {
        $pdo = Conexao::getInstancia();

        $stmt = $pdo->prepare("SELECT * FROM experiencias WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $dados = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$dados) {
            return null;
        }

        return new self(
            (string) ($dados['cargo'] ?? ''),
            (string) ($dados['empresa'] ?? ''),
            (string) ($dados['periodo'] ?? ''),
            (string) ($dados['descricao_cargo'] ?? ''),
            isset($dados['perfil_id']) ? (int) $dados['perfil_id'] : null,
            isset($dados['id']) ? (int) $dados['id'] : null
        );
    }

    /** @return self[] */
    public static function listarTodos(): array
    {
        $pdo = Conexao::getInstancia();

        $stmt = $pdo->query("SELECT * FROM experiencias ORDER BY id DESC");
        $linhas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $experiencias = [];
        foreach ($linhas as $dados) {
            $experiencias[] = new self(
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
}






