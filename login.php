<?php
$fname = "";
$password = "";
$err = "";

// Database connection
$conn = mysqli_connect("127.0.0.1:3307", "root", "", "db");




// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['LOGIN'])) {
    $fname = mysqli_real_escape_string($conn, $_POST['fname']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Validate input
    if (empty($fname)) {
        $err = "Username is required!";
    } elseif (empty($password)) {
        $err = "Password is required!";
    } else {
        // Query database
        $sql = "SELECT * FROM users WHERE FirstName='$fname' AND Password='$password' LIMIT 1";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) == 1) {
            header("Location: home.php");
            exit();
        } else {
            $err = "Username or password is incorrect!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="box">
        <h1>LOGIN Here</h1>
        <div class="err">
            <?php echo $err; ?>
        </div>
        <form action="login.php" method="POST">
            <input type="text" name="fname" placeholder="Enter username" value="<?php echo htmlspecialchars($fname); ?>">
            <input type="password" name="password" placeholder="Enter password">
            <input type="submit" value="LOGIN" name="LOGIN">
            <p>Not yet a member? <a href="signup.php" style="color:#ffc107;">SIGNUP</a></p>
        </form>
    </div>
</body>
</html>
