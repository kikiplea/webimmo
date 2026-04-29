<?php
session_start ()
require_once "database.php";
function get_messages_about_properties_of_user($user_id){
    $pdo = getPDO();

    $sql = "SELECT m.*, p.name as property_name, p.typology
            FROM messages as m
            INNER JOIN properties as p ON m.property_id = p.id
            WHERE p.user_id = :user_id
            ORDER BY m.send_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ":user_id" => $user_id
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

