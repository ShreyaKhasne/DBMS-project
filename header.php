<!DOCTYPE html>
<html>
<head>
<title>Student Management</title>
<style>
body{
    background-image:url('bg.jpg');
    background-size:cover;
    font-family:Arial, sans-serif;
    margin:0;
}
.header{
    display:flex;
    flex-wrap:wrap;
    align-items:center;
    justify-content:space-between;
    background:#00bcd4;
    color:#fff;
    padding:15px 30px;
}
.header .branding{
    display:flex;
    align-items:center;
}
.logo{
    height:60px;
    margin-right:15px;
}
.project-title{
    font-size:24px;
    font-weight:bold;
    line-height:1.2;
}
.group-members{
    font-size:13px;
    margin-top:5px;
    color:#f0f0f0;
}
.nav-links a{
    color:#fff;
    margin:0 12px;
    text-decoration:none;
    font-weight:bold;
}
.nav-links a:hover{
    text-decoration:underline;
}
.container{
    background:rgba(255,255,255,0.9);
    padding:20px;
    max-width:800px;
    margin:30px auto;
    border-radius:8px;
    box-shadow:0 2px 6px rgba(0,0,0,0.2);
}

/* common table styling */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:12px;
}
table th, table td{
    border:1px solid #bbb;
    padding:8px 10px;
    text-align:left;
}
table th{
    background:#e0f7fa;
}
table tr:nth-child(even){
    background:#f9f9f9;
}

a.action-link{
    color:#007acc;
    text-decoration:none;
}
a.action-link:hover{
    text-decoration:underline;
}
</style>
</head>

<body>
<div class="header">
    <div class="branding">
        <img src="logo.png" class="logo" alt="Logo">
        <div>
            <div class="project-title">DBMS Project using Student Data</div>
            <div class="group-members">
                <strong>Group Members:</strong><br>
                <span>Alice - PRN123456</span><br>
                <span>Bob - PRN789012</span>
            </div>
        </div>
    </div>
    <nav class="nav-links">
        <a href="index.php">Home</a>
        <a href="add.php">Add Student</a>
    </nav>
</div>
<div class="container">
