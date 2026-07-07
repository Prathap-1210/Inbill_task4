<?php
/* ==========================================================
   InBill
   Database Configuration
   Version : 1.0
========================================================== */

declare(strict_types=1);

date_default_timezone_set('Asia/Kolkata');

define('DB_HOST', 'localhost');
define('DB_NAME', 'inbill_db');
define('DB_USER', 'root');
define('DB_PASS', '');

class Database
{
    private ?PDO $connection = null;

    public function connect(): PDO
    {
        if ($this->connection === null) {

            try {

                $dsn = "mysql:host=" . DB_HOST .
                       ";dbname=" . DB_NAME .
                       ";charset=utf8mb4";

                $this->connection = new PDO(

                    $dsn,

                    DB_USER,

                    DB_PASS,

                    [

                        PDO::ATTR_ERRMODE =>
                            PDO::ERRMODE_EXCEPTION,

                        PDO::ATTR_DEFAULT_FETCH_MODE =>
                            PDO::FETCH_ASSOC,

                        PDO::ATTR_EMULATE_PREPARES =>
                            false

                    ]

                );

            }

            catch(PDOException $e){

                die(

                    "Database Connection Failed : "

                    . $e->getMessage()

                );

            }

        }

        return $this->connection;
    }
}

$db = new Database();

$pdo = $db->connect();