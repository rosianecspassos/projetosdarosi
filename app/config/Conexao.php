<?php

declare(strict_types=1);

namespace app\config;

use PDO;
use PDOException;

class Conexao
{
    private static ?PDO $instancia = null;

    public static function getInstancia(): PDO
    {
        if (self::$instancia === null) {
            $host = getenv('DB_HOST') ?: 'mysql';
            $db = getenv('DB_DATABASE') ?: 'dados_curriculo';
            $user = getenv('DB_USER') ?: 'user';
            $pass = getenv('DB_PASS') ?: 'lolis1992';

            $dsn = "mysql:host={$host};dbname={$db};charset=utf8mb4";

            try {
                self::$instancia = new PDO($dsn, $user, $pass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            } catch (PDOException $e) {
                throw new PDOException('Erro na conexão com o banco de dados: ' . $e->getMessage(), (int) $e->getCode());
            }
        }

        return self::$instancia;
    }
}