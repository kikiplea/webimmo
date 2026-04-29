<?php

function check_connected_user()
{
    return isset($_SESSION["user_id"]) && !empty($_SESSION["user_id"]);
}

function set_flash_message($type, $message)
{
    $_SESSION["flash"] = [
        "type" => $type,
        "message" => $message,
    ];
}

function get_flash_message()
{
    if (!isset($_SESSION["flash"])) {
        return null;
    }

    $flash = $_SESSION["flash"];
    unset($_SESSION["flash"]);

    return $flash;
}
