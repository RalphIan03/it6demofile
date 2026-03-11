<?php
include "../config/connection.php";


if(isset($_GET['userid'])){
    $userid = $_GET['userid'];

    $sql = "DELETE FROM user WHERE id = :id ";
    $stmnt = $conn->prepare($sql);
    $stmnt->execute([
        "id" => $userid
    ]);

    if($stmnt){
         echo "<script>window.location.href = '../pages/dashboard.php'</script>";
    }
}

?>