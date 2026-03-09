<?php
include 'header.php';
include 'db.php';

// Function to log operations
function logOperation($operation, $studentId, $name) {
    $logFile = 'operations_log.txt';
    $timestamp = date('Y-m-d H:i:s');
    $logEntry = "[$timestamp] $operation - Student ID: $studentId, Name: $name\n";
    file_put_contents($logFile, $logEntry, FILE_APPEND);
}
?>

<h2>Student Records Management</h2>
<p><strong>Quick Actions:</strong> 
    <a class='action-link' href="add.php"><strong>+ Add New Student</strong></a>
</p>

<?php
// Fetch all students from database
$result = mysqli_query($conn, "SELECT * FROM students ORDER BY id DESC");

if(!$result){
    echo "<p style='color:red;'>Error fetching records: " . mysqli_error($conn) . "</p>";
} else {
    $count = mysqli_num_rows($result);
    
    if($count == 0){
        echo "<p style='text-align:center;'>No students in database yet. <a class='action-link' href='add.php'>Add a student</a></p>";
    } else {
        echo "<p><strong>Total Students: $count</strong></p>";
        
        echo "<table>";
        echo "<tr>";
        echo "<th>ID</th><th>Name</th><th>DOB</th><th>Aadhar</th><th>Address</th><th>Actions</th>";
        echo "</tr>";
        
        while($row = mysqli_fetch_assoc($result)){
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['dob']) . "</td>";
            echo "<td>" . htmlspecialchars($row['aadhar']) . "</td>";
            echo "<td>" . htmlspecialchars($row['address']) . "</td>";
            echo "<td>";
            echo "<a class='action-link' href='edit.php?id=" . $row['id'] . "'> Edit</a> | ";
            echo "<a class='action-link' href='delete.php?id=" . $row['id'] . "' onclick=\"return confirm('Delete this student?');\"> Delete</a>";
            echo "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
    }
}
?>

<hr>

<h3>Operations Log</h3>
<p><small>All insert, update, and delete operations performed on the database:</small></p>

<?php
// Display operations log
$logFile = 'operations_log.txt';
if(file_exists($logFile)){
    $logContent = file_get_contents($logFile);
    $logLines = array_reverse(explode("\n", trim($logContent)));
    
    echo "<div style='border:1px solid #ccc; padding:10px; background:#f5f5f5; max-height:300px; overflow-y:auto; font-family:monospace; font-size:12px;'>";
    
    if(count($logLines) > 0 && $logLines[0] != ""){
        foreach($logLines as $line){
            if($line != ""){
                echo htmlspecialchars($line) . "<br>";
            }
        }
    } else {
        echo "<em>No operations logged yet.</em>";
    }
    
    echo "</div>";
    
    echo "<p><a href='#' onclick=\"if(confirm('Clear all logs?')){ fetch('clear_log.php'); location.reload(); } return false;\" style='font-size:12px; color:#666;'>Clear Log</a></p>";
} else {
    echo "<div style='border:1px solid #ccc; padding:10px; background:#f5f5f5;'>";
    echo "<em>No operations logged yet.</em>";
    echo "</div>";
}
?>

<p style='text-align:center; font-size:12px; color:#999; margin-top:20px;'>
    Last updated: <?php echo date('Y-m-d H:i:s'); ?>
</p>

<?php include 'footer.php'; ?>
