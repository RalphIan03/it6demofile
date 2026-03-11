<?php

function retrieveUser(){

    include "../config/connection.php";

    $sql = "SELECT * FROM user";
    $stmnt = $conn -> prepare($sql);
    $stmnt->execute();

    return $stmnt;

}

?>