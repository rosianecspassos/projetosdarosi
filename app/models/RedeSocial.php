<?php

declare(strict_types=1);

namespace app\models;

use app\config\Conexao;
use PDO;

class RedeSocial
{
    private ?int $id;
    private ?int $perfil_id;
    private string $nome;
    private string $url;
    private string $icone;

    public function __construct(
        string $nome,
        string $url,
        string $icone,
        ?int $perfil_id = null,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->perfil_id = $perfil_id;
        $this->nome = $nome;
        $this->url = $url;
        $this->icone = $icone;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPerfilId(): ?int
    {
        return $this->perfil_id;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getUrl(): string
    {
        return $this->url;
    }

    public function getIcone(): string
    {
        return $this->icone;
    }

    public function salvar(): bool
    {
        $pdo = Conexao::getInstancia();

        if ($this->id !== null) {
            $sql = "UPDATE redes_sociais
                    SET perfil_id = :perfil_id,
                        nome = :nome,
                        url = :url,
                        icone = :icone
                    WHERE id = :id";
            $stmt = $pdo->prepare($sql);

            return $stmt->execute([
                ':perfil_id' => $this->perfil_id,
                ':nome' => $this->nome,
                ':url' => $this->url,
                ':icone' => $this->icone,
                ':id' => $this->id,
            ]);
        }

        $sql = "INSERT INTO redes_sociais (perfil_id, nome, url, icone)
                VALUES (:perfil_id, :nome, :url, :icone)";
        $stmt = $pdo->prepare($sql);
        $ok = $stmt->execute([
            ':perfil_id' => $this->perfil_id,
            ':nome' => $this->nome,
            ':url' => $this->url,
            ':icone' => $this->icone,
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

        $stmt = $pdo->query("SELECT * FROM redes_sociais ORDER BY id ASC");
        $linhas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $redes = [];
        foreach ($linhas as $dados) {
            $redes[] = new self(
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