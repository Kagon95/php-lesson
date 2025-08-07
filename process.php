<?php
include "conn.php";

// Handle registration
if (isset($_POST['reg'])) {
    // Get form data (corrected variable names to match form)
    $id_num = $_POST['id_number'];  // Changed from id_num to match your form
    $lname = $_POST['lname'];       // Changed from lastname
    $fname = $_POST['fname'];       // Changed from firstname
    $address = $_POST['address'];

    // Validate inputs
    if(empty($id_num) || empty($lname) || empty($fname) || empty($address)) {
        die("All fields are required");
    }

    // Check if ID number exists (fixed syntax error)
    $check = mysqli_query($conn, "SELECT * FROM students WHERE id_num = '$id_num'");
    if(!$check) {
        die("Query failed: " . mysqli_error($conn));
    }

    if(mysqli_num_rows($check) >= 1) {
        header("Location: index.php?error=id_exists");
        exit();
    } else {
        // Insert new record (fixed variable names and SQL)
        $insert = mysqli_query($conn, "INSERT INTO students (id_num, lastname, firstname, address) 
                      VALUES ('$id_num', '$lname', '$fname', '$address')");
        
        if($insert) {
            header("Location: index.php?success=1");
            exit();
        } else {
            die("Insert failed: " . mysqli_error($conn));
        }
    }
}

// Handle account deletion
if(isset($_GET['del_acc'])) {
    $acc_id = (int)$_GET['id'];  // Cast to integer for safety
    
    $delete = mysqli_query($conn, "DELETE FROM students WHERE id='$acc_id'");
    
    if($delete) {
        header("Location: view.php?deleted=1");
        exit();
    } else {
        die("Delete failed: " . mysqli_error($conn));
    }
}
?>