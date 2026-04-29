<?php

require_once "database.php";

function add_properties_with_users($name, $typology, $nbr_room, $surface, $desc, $image, $price, $session_id)
{
    $pdo = getPDO();
    $sql = "INSERT INTO properties (name, typology, nbr_rooms, surface, description, image, price, user_id, created_at)
            VALUES (:name, :typology, :nbr_rooms, :surface, :description, :image, :price, :user_id, NOW())";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        ":name" => $name,
        ":typology" => $typology,
        ":nbr_rooms" => $nbr_room,
        ":surface" => $surface,
        ":description" => $desc,
        ":image" => $image,
        ":price" => $price,
        ":user_id" => $session_id,
    ]);
}

function delete_property_by_id($id, $user_id)
{
    $pdo = getPDO();
    $sql = "DELETE FROM properties WHERE id = :id AND user_id = :user_id";
    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        ":id" => $id,
        ":user_id" => $user_id,
    ]);
}

function get_properties_about_user($session_id)
{
    $pdo = getPDO();
    $sql = "SELECT p.id, p.name, p.typology, p.nbr_rooms, p.surface, p.description, p.image, p.price, p.user_id
            FROM properties AS p
            INNER JOIN users AS u ON u.id = p.user_id
            WHERE u.id = :id
            ORDER BY p.created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([":id" => $session_id]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_one_property_by_id($id)
{
    $pdo = getPDO();
    $sql = "SELECT p.*, u.username AS agent_name, u.mail AS agent_mail
            FROM properties AS p
            LEFT JOIN users AS u ON u.id = p.user_id
            WHERE p.id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([":id" => $id]);

    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

function update_properties_with_users($id, $name, $nbr_room, $surface, $desc, $image, $price, $typology, $userId)
{
    $pdo = getPDO();
    $sql = "UPDATE properties
            SET name = :name,
                nbr_rooms = :nbr_rooms,
                surface = :surface,
                description = :description,
                image = :image,
                price=:price,
                typology=:typology,
                created_at = NOW()
            WHERE id = :id AND user_id = :user_id";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        ":id" => $id,
        ":user_id" => $userId,
        ":name" => $name,
        ":nbr_rooms" => $nbr_room,
        ":surface" => $surface,
        ":description" => $desc,
        ":image" => $image,
        ":price" => $price,
        ":typology" => $typology
    ]);
}

function get_filtered_properties($filters = [])
{
    $pdo = getPDO();

    $conditions = [];
    $params = [];

    if (!empty($filters["search"])) {
        $conditions[] = "(name LIKE :search OR description LIKE :search)";
        $params[":search"] = "%" . $filters["search"] . "%";
    }

    if (!empty($filters["typology"])) {
        $conditions[] = "typology = :typology";
        $params[":typology"] = $filters["typology"];
    }

    if (!empty($filters["min_price"])) {
        $conditions[] = "price >= :min_price";
        $params[":min_price"] = $filters["min_price"];
    }

    if (!empty($filters["max_price"])) {
        $conditions[] = "price <= :max_price";
        $params[":max_price"] = $filters["max_price"];
    }

    if (!empty($filters["min_surface"])) {
        $conditions[] = "surface >= :min_surface";
        $params[":min_surface"] = $filters["min_surface"];
    }

    if (!empty($filters["min_rooms"])) {
        $conditions[] = "nbr_rooms >= :min_rooms";
        $params[":min_rooms"] = $filters["min_rooms"];
    }

    $sql = "SELECT * FROM properties";

    if (!empty($conditions)) {
        $sql .= " WHERE " . implode(" AND ", $conditions);
    }

    $allowedSorts = [
        "recent" => "created_at DESC, id DESC",
        "price_asc" => "price ASC, id DESC",
        "price_desc" => "price DESC, id DESC",
        "surface_desc" => "surface DESC, id DESC",
    ];
    $sort = $filters["sort"] ?? "recent";
    $sql .= " ORDER BY " . ($allowedSorts[$sort] ?? $allowedSorts["recent"]);

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_all_properties()
{
    return get_filtered_properties([
        "sort" => "recent",
    ]);
}

function get_property_typologies()
{
    $pdo = getPDO();
    $sql = "SELECT DISTINCT typology FROM properties WHERE typology IS NOT NULL AND typology <> '' ORDER BY typology ASC";
    $stmt = $pdo->query($sql);

    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

function get_property_stats_by_user($userId)
{
    $pdo = getPDO();
    $sql = "SELECT
                COUNT(*) AS total_properties,
                COALESCE(SUM(price), 0) AS total_value,
                COALESCE(AVG(price), 0) AS average_price
            FROM properties
            WHERE user_id = :user_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ":user_id" => $userId,
    ]);

    $stats = $stmt->fetch(PDO::FETCH_ASSOC);

    return $stats ?: [
        "total_properties" => 0,
        "total_value" => 0,
        "average_price" => 0,
    ];
}
