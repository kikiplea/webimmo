<?php

require_once __DIR__ . "/database.php";
require_once __DIR__ . "/tools.php";

function register($user)
{
    $hash = password_hash($user["mdp"], PASSWORD_DEFAULT);

    $pdo = getPDO();
    $sql = "INSERT INTO users (username, mail, role, password) VALUES (:username, :mail, :role, :password)";
    $pstmt = $pdo->prepare($sql);
    $trueUser = [
        "username" => $user["user"],
        "mail" => $user["mail"],
        "role" => "agent",
        "password" => $hash,
    ];

    $result = $pstmt->execute($trueUser);

    if ($result && $pstmt->rowCount() === 1) {
        $id = $pdo->lastInsertId();
        $_SESSION["username"] = $trueUser["username"];
        $_SESSION["user_id"] = $id;
        $_SESSION["role"] = $trueUser["role"];
        $_SESSION["mail"] = $trueUser["mail"];
        set_flash_message("success", "Votre compte a bien ete cree.");
        header("Location: /webimmo/pages/dashboard.php");
        exit;
    }

    set_flash_message("danger", "L'inscription a echoue. Merci de reessayer.");
    header("Location: /webimmo/pages/register.php");
    exit;
}

function connexion($user)
{
    $pdo = getPDO();
    $sql = "SELECT * FROM users WHERE mail = :mail";
    $pstmt = $pdo->prepare($sql);
    $mail = trim($user["mail"]);

    if (!$pstmt->execute([":mail" => $mail])) {
        set_flash_message("danger", "Une erreur est survenue pendant la connexion.");
        return false;
    }

    $userBase = $pstmt->fetch(PDO::FETCH_ASSOC);

    if (!$userBase || !password_verify($user["mdp"], $userBase["password"])) {
        $_SESSION["login_old_mail"] = $mail;
        set_flash_message("danger", "Email ou mot de passe incorrect.");
        return false;
    }

    $_SESSION["username"] = $userBase["username"];
    $_SESSION["mail"] = $userBase["mail"];
    $_SESSION["role"] = $userBase["role"];
    $_SESSION["user_id"] = $userBase["id"];
    unset($_SESSION["login_old_mail"]);

    return true;
}

function deconnexion()
{
    session_destroy();
    header("Location: /webimmo/pages/connexion.php");
    exit;
}

function get_user_by_session() {
    if (!isset($_SESSION["user_id"]) || empty($_SESSION["user_id"])) {
        return false;
    }

    $pdo = getPDO();
    $sql = "SELECT * FROM users WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([":id" => $_SESSION["user_id"]]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user) {
        $_SESSION["username"] = $user["username"];
        $_SESSION["mail"] = $user["mail"];
        $_SESSION["role"] = $user["role"];
    }

    return $user;
}
