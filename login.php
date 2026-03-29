<?php
session_start();
include 'Database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? AND password=?");
    $stmt->bind_param("ss", $user, $pass);
    $stmt->execute();
    $res = $stmt->get_result();
    
    if ($res->num_rows > 0) {
        $_SESSION['user_id'] = $res->fetch_assoc()['id'];
        header("Location: Dashboard.php");
    } else { 
        $err = "<p style='color:red; text-align:center;'>Invalid Login</p>"; 
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - CRM System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="app-body">
    <div class="login-container">
        <form method="POST">
            <h2>CRM System Login</h2>
            <?php if(isset($err)) echo $err; ?>
            <label>Username</label>
            <input type="text" name="username" placeholder="Enter username" required>
            
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter password" required>
            
            <button type="submit" style="width: 100%;">Login</button>
            <a href="index.php" style="display:block; text-align:center; margin-top:1rem; color:#64748b; text-decoration:none; font-size: 0.9rem;">&larr; Back to Home</a>
        </form>
    </div>
</body>
</html>