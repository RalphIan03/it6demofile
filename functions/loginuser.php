<?php

include "../config/connection.php";


if(isset($_POST['username']) && isset($_POST['password'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM user WHERE username = :username AND password = :password";
    $stmnt = $conn -> prepare($sql);
    $stmnt->execute([
        "username" => $username,
        "password" => $password
    ]);

    $count = $stmnt->rowCount();

    if($count>0){
        echo "<script>window.location.href = '../pages/dashboard.php'</script>";
    }else{
        echo "<script>window.location.href = '../index.php'</script>";
    }

}

?>