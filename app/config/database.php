<?php
class Database {
    public static function connect() {
        $conn = new mysqli("localhost", "", "", "");

        if ($conn->connect_error) {
            die("Database connection failed: " . $conn->connect_error);
        }
        return $conn;
    }
}
