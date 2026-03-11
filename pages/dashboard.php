<?php
include "../functions/retrievedata.php";

$userData = retrieveUser();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <div class="dashboard-container">
        <div class="dashboard-header">
            <h2>User Dashboard</h2>
            <a href="#" class="add-user-btn">+ Add User</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Birthday</th>
                    <th>Username</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    foreach($userData as $items){
                ?>
                <tr>
                    <td data-label="ID"> <?= $items['id']?></td>
                    <td data-label="Name"><?= $items['name']?></td>
                    <td data-label="Gender"><?= $items['gender']?></td>
                    <td data-label="Birthday"><?= $items['bday']?></td>
                    <td data-label="Username"><?= $items['username']?></td>
                    <td data-label="Actions">
                        <button class="action-btn edit-btn">Edit</button>
                        <a class="action-btn delete-btn" href="../functions/deleteuser.php?userid=<?=$items['id']?>">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</body>
</html>