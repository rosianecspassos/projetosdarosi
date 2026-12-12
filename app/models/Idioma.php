<?php

declare(strict_types=1);

namespace app\models;

use app\config\Conexao;
use PDO;

class Idioma
{
    private ?int $id;
    private ?int $perfil_id;
    private string $nome_idioma;
    private int $nivel_idioma;

    public const NIVEIS_MAP = [
        25  => 'Básico',
        50  => 'Intermediário',
        85  => 'Fluente',
        100 => 'Nativo',
    ];

    public function __construct(
        string $nome_idioma,
        int $nivel_idioma,
        ?int $perfil_id = null,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->perfil_id = $perfil_id;
        $this->nome_idioma = $nome_idioma;
        $this->nivel_idioma = max(0, min(100, $nivel_idioma));
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPerfilId(): ?int
    {
        return $this->perfil_id;
    }

    public function getNomeIdioma(): string
    {
        return $this->nome_idioma;
    }

    public function getNivelIdioma(): int
    {
        return $this->nivel_idioma;
    }

    public function salvar(): bool
    {
        $pdo = Conexao::getInstancia();

        if ($this->id !== null) {
            $sql = "UPDATE idiomas
                    SET perfil_id = :perfil_id,
                        nome_idioma = :nome_idioma,
                        nivel_idioma = :nivel_idioma
                    WHERE id = :id";
            $stmt = $pdo->prepare($sql);

            return $stmt->execute([
                ':perfil_id'    => $this->perfil_id,
                ':nome_idioma'  => $this->nome_idioma,
                ':nivel_idioma' => $this->nivel_idioma,
                ':id'           => $this->id,
            ]);
        }

        $sql = "INSERT INTO idiomas (perfil_id, nome_idioma, nivel_idioma)
                VALUES (:perfil_id, :nome_idioma, :nivel_idioma)";
        $stmt = $pdo->prepare($sql);
        $ok = $stmt->execute([
            ':perfil_id'    => $this->perfil_id,
            ':nome_idioma'  => $this->nome_idioma,
            ':nivel_idioma' => $this->nivel_idioma,
        ]);

        if ($ok) {
            $this->id = (int) $pdo->lastInsertId();
        }

        return $ok;
    }

    public static function buscarPorId(int $id): ?self
    {
        $pdo = Conexao::getInstancia();
        $stmt = $pdo->prepare("SELECT * FROM idiomas WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $dados = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$dados) {
            return null;
        }

        return new self(
            (string) ($dados['nome_idioma'] ?? ''),
            isset($dados['nivel_idioma']) ? (int) $dados['nivel_idioma'] : 0,
            isset($dados['perfil_id']) ? (int) $dados['perfil_id'] : null,
            isset($dados['id']) ? (int) $dados['id'] : null
        );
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
                (string) ($dados['nome_idioma'] ?? ''),
                isset($dados['nivel_idioma']) ? (int) $dados['nivel_idioma'] : 0,
                isset($dados['perfil_id']) ? (int) $dados['perfil_id'] : null,
                isset($dados['id']) ? (int) $dados['id'] : null
            );
        }

        return $idiomas;
    }
}