<?php include 'header.php'; include 'db.php';

if(isset($_POST['save'])){
    $name = $conn->real_escape_string($_POST['name']);
    $dob = $conn->real_escape_string($_POST['dob']);
    $aadhar = $conn->real_escape_string($_POST['aadhar']);
    $address = $conn->real_escape_string($_POST['address']);
    
    $sql = "INSERT INTO students(name,dob,aadhar,address) VALUES('$name','$dob','$aadhar','$address')";
    
    if(mysqli_query($conn, $sql)){
        $newId = $conn->insert_id;
        
        // Log the operation
        $logFile = 'operations_log.txt';
        $timestamp = date('Y-m-d H:i:s');
        $logEntry = "[$timestamp] INSERT - Student ID: $newId, Name: $name
";
        file_put_contents($logFile, $logEntry, FILE_APPEND);
        
        echo "<p style='color:green; font-weight:bold;'>✓ Record Added Successfully!</p>";
        echo "<p><a class='action-link' href='index.php'>← Back to Student List</a></p>";
    } else {
        echo "<p style='color:red;'>Error: " . mysqli_error($conn) . "</p>";
    }
}
?>

<h2>Add New Student</h2>
<form method="post">
    Name: <input type="text" name="name" required><br><br>
    DOB: <input type="date" name="dob" required><br><br>
    Aadhar: <input type="text" name="aadhar" required><br><br>
    Address: <input type="text" name="address" required><br><br>
    <input type="submit" name="save" value="Save">
    <a class='action-link' href='index.php' style='margin-left:10px;'>Cancel</a>
</form>

<?php include 'footer.php'; ?>
