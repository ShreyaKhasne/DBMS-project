<?php
include 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($id > 0){
    // Get student name before deleting
    $result = mysqli_query($conn, "SELECT name FROM students WHERE id=$id");
    $row = mysqli_fetch_assoc($result);
    $name = $row ? $row['name'] : 'Unknown';
    
    // Delete the record
    if(mysqli_query($conn, "DELETE FROM students WHERE id=$id")){
        // Log the operation
        $logFile = 'operations_log.txt';
        $timestamp = date('Y-m-d H:i:s');
        $logEntry = "[$timestamp] DELETE - Student ID: $id, Name: $name
";
        file_put_contents($logFile, $logEntry, FILE_APPEND);
    }
}

header("Location: index.php");
?>
