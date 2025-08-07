<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student</title>
</head>
<body>
    <a href="index.php">Home</a>
    <a href="view.php">view</a>
    <a href="login.php">Login</a>
<Table>
    <thread>
        <tr>
            <th>ID</th>
            <th>ID number</th>
            <th>lastname</th>
            <th>firstname</th>
            <th>Address</th>
            <th>action</th>
</tr>
<thread>
   <tbody>
    <?php
    include "conn.php";
    $get_data = mysqli_query($conn,"SELECT * FROM students");
    while($data = mysqli_fetch_array($get_data)){
    ?>
    <tr>
        <td><?php echo $data['id']; ?></td>
        <td><?php echo $data['id_num']; ?></td>
        <td><?php echo $data['lastname']; ?></td>
        <td><?php echo $data['firstname']; ?></td>
        <td><?php echo $data['address']; ?></td>
        <td>
            <a href="process.php?id=<?php echo $data['id']; ?>&del_acc">Delete</a>
        </td>
    </tr>
    <?php
    }
    ?>
</tbody>
</Table>
</body>
</html>