<?php
    class Database {
        private $host = "127.0.0.1";
        private $port = "3308";
        private $db_name = "personal_info";
        private $username = "root";
        private $password = "";
        public $conn;

        public function getConnection() {
            $this->conn = null;
            $ports = [$this->port, "3306"];
            $lastException = null;

            foreach (array_unique($ports) as $port) {
                try {
                    $dsn = "mysql:host=" . $this->host . ";port=" . $port . ";charset=utf8mb4";
                    $this->conn = new PDO($dsn, $this->username, $this->password, [
                        PDO::ATTR_TIMEOUT => 3,
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                    ]);
                    $this->conn->exec(
                        "CREATE DATABASE IF NOT EXISTS `" . $this->db_name . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
                    );
                    $this->conn->exec("USE `" . $this->db_name . "`");
                    return $this->conn;
                } catch(PDOException $exception) {
                    $lastException = $exception;
                }
            }

            http_response_code(500);
            echo json_encode([
                "status" => "error",
                "message" => "Database Connection error.",
                "error" => $lastException ? $lastException->getMessage() : "Unable to connect."
            ]);
            exit();
        }
    }
    ?>