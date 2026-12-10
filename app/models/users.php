<?php
require_once "./app/config/database.php";

class Users
{
   
    public static function getByUsername($username)
    {
        $db = Database::connect();

        $sql = "SELECT * FROM users WHERE user_name = ?";
        $stmt = $db->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }
}
