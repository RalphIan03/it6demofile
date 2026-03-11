<?php

include "../config/connection.php";


if(isset($_POST['name']) && isset($_POST['gender']) && isset($_POST['birthday']) && 
    isset($_POST['username']) && isset($_POST['password'])){

    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $birthday = $_POST['birthday'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "INSERT INTO user (name, gender, bday, username, password) 
                VALUES 
                (:name, :gender, :bday, :username, :password)";
    $stmnt = $conn -> prepare($sql);
    $stmnt->execute([
        "name" => $name,
        "gender" => $gender,
        "bday" => $birthday,
        "username" => $username,
        "password" => $password
    ]);

    if($stmnt){
        echo "<script>window.location.href = '../index.php'</script>";
    }

}

?>