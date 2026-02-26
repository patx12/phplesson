<?php
session_start();
$session_id = session_id();
if (isset($_SESSION['username'])) {
   header("Location: welcome.php");
   exit();
}

$users = [
    "angelo" => "password123",
    "jeany" => "securepass",
    "juan" => "mypassword"
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    if (isset($users[$username]) && $users[$username] === $password) {
        $_SESSION['username'] = $username;
        header("Location: welcome.php");
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html>    
<head>
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>
    
    <form method="POST">
        Username: <input type="text" name="username" id="username" required><br><br>
        Password: <input type="password" name="password" id="password" required><br><br>
        <button type="submit">Login</button>
    </form>
<script>
    let phpSessionId = "<?php echo $session_id; ?>";
    sessionStorage.setItem("PHP_SESSION_ID", phpSessionId);
</script>
</body>
</html>