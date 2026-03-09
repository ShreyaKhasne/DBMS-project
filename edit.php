<?php include 'header.php'; include 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(!$row){
    echo "<p style='color:red;'>Student not found.</p>";
    echo "<p><a class='action-link' href='index.php'>← Back to Student List</a></p>";
    include 'footer.php';
    exit;
}

if(isset($_POST['update'])){
    $name = $conn->real_escape_string($_POST['name']);
    $dob = $conn->real_escape_string($_POST['dob']);
    $aadhar = $conn->real_escape_string($_POST['aadhar']);
    $address = $conn->real_escape_string($_POST['address']);
    
    $sql = "UPDATE students SET name='$name', dob='$dob', aadhar='$aadhar', address='$address' WHERE id=$id";
    
    if(mysqli_query($conn, $sql)){
        // Log the operation
        $logFile = 'operations_log.txt';
        $timestamp = date('Y-m-d H:i:s');
        $logEntry = "[$timestamp] UPDATE - Student ID: $id, Name: $name
";
        file_put_contents($logFile, $logEntry, FILE_APPEND);
        
        echo "<p style='color:green; font-weight:bold;'>✓ Record Updated Successfully!</p>";
        echo "<p><a class='action-link' href='index.php'>← Back to Student List</a></p>";
    } else {
        echo "<p style='color:red;'>Error: " . mysqli_error($conn) . "</p>";
    }
}
?>

<h2>Edit Student (ID: <?php echo htmlspecialchars($id); ?>)</h2>
<form method="post">
    Name: <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required><br><br>
    DOB: <input type="date" name="dob" value="<?php echo htmlspecialchars($row['dob']); ?>" required><br><br>
    Aadhar: <input type="text" name="aadhar" value="<?php echo htmlspecialchars($row['aadhar']); ?>" required><br><br>
    Address: <input type="text" name="address" value="<?php echo htmlspecialchars($row['address']); ?>" required><br><br>
    <input type="submit" name="update" value="Update">
    <a class='action-link' href='index.php' style='margin-left:10px;'>Cancel</a>
</form>

<?php include 'footer.php'; ?>
