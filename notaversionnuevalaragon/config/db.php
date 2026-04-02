<?php
function getConexion() {
    return new PDO(
        "mysql:host=localhost;dbname=notatecnica;charset=utf8",
        "root",
        "",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]
    );
}


?>