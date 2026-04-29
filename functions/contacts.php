<?php

require_once __DIR__ . "/database.php";



function create_contact_request($data)
{
    $pdo = getPDO();
    $sql = "INSERT INTO contact_requests (
                property_id,
                agent_id,
                lastname,
                firstname,
                email,
                phone,
                message
            ) VALUES (
                :property_id,
                :agent_id,
                :lastname,
                :firstname,
                :email,
                :phone,
                :message
            )";

    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ":property_id" => $data["property_id"],
        ":agent_id" => $data["agent_id"],
        ":lastname" => $data["lastname"],
        ":firstname" => $data["firstname"],
        ":email" => $data["email"],
        ":phone" => $data["phone"] ?? null,
        ":message" => $data["message"],
    ]);
}

function get_contact_requests_by_agent($agentId)
{
    $pdo = getPDO();
    $sql = "SELECT
                cr.id,
                cr.lastname,
                cr.firstname,
                cr.email,
                cr.phone,
                cr.message,
                cr.created_at,
                p.id AS property_id,
                p.name AS property_name,
                p.typology AS property_typology
            FROM contact_requests AS cr
            LEFT JOIN properties AS p ON p.id = cr.property_id
            WHERE cr.agent_id = :agent_id
            ORDER BY cr.created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ":agent_id" => $agentId,
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
