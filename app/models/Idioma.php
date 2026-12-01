<?php

declare(strict_types=1);

namespace app\models;

use app\config\Conexao;
use PDO;

class Idioma
{
    private ?int $id;
    private ?int $perfil_id;
    private string $idioma;
    private int $nivel;

    public function __construct(
        string $idioma,
        int $nivel,
        ?int $perfil_id = null,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->perfil_id = $perfil_id;
        $this->idioma = $idioma;
        $this->nivel = max(0, min(100, $nivel));
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPerfilId(): ?int
    {
        return $this->perfil_id;
    }

    public function getIdioma(): string
    {
        return $this->idioma;
    }

    public function getNivel(): int
    {
        return $this->nivel;
    }

    public function salvar(): bool
    {
        $pdo = Conexao::getInstancia();

        if ($this->id !== null) {
            $sql = "UPDATE idiomas
                    SET perfil_id = :perfil_id,
                        idioma = :idioma,
                        nivel = :nivel
                    WHERE id = :id";
            $stmt = $pdo->prepare($sql);

            return $stmt->execute([
                ':perfil_id' => $this->perfil_id,
                ':idioma' => $this->idioma,
                ':nivel' => $this->nivel,
                ':id' => $this->id,
            ]);
        }

        $sql = "INSERT INTO idiomas (perfil_id, idioma, nivel)
                VALUES (:perfil_id, :idioma, :nivel)";
        $stmt = $pdo->prepare($sql);
        $ok = $stmt->execute([
            ':perfil_id' => $this->perfil_id,
            ':idioma' => $this->idioma,
            ':nivel' => $this->nivel,
        ]);

        if ($ok) {
            $this->id = (int) $pdo->lastInsertId();
        }

        return $ok;
    }

    /** @return self[] */
    public static function listarTodos(): array
    {
        $pdo = Conexao::getInstancia();

        $stmt = $pdo->query("SELECT * FROM idiomas ORDER BY id ASC");
        $linhas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $idiomas = [];
        foreach ($linhas as $dados) {
            $idiomas[] = new self(
                (string) ($dados['idioma'] ?? ''),
                isset($dados['nivel']) ? (int) $dados['nivel'] : 0,
                isset($dados['perfil_id']) ? (int) $dados['perfil_id'] : null,
                isset($dados['id']) ? (int) $dados['id'] : null
            );
        }

        return $idiomas;
    }
}