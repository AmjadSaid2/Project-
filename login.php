<?php
session_start();
include("connection.php");
$msg = '';
if(isset($_POST['submit'])){
    $email = $_POST['email'];
    $password = $_POST['password'];
    $select1 = "SELECT * FROM users WHERE email='$email'";
    $select_user = mysqli_query($conn, $select1);
    if(mysqli_num_rows($select_user) > 0){
        $row1 = mysqli_fetch_assoc($select_user);
        if(password_verify($password, $row1['password'])){
            if($row1['user_type'] == 'technicain'){
                $_SESSION['user'] = $row1['email'];
                $_SESSION['id'] = $row1['id'];
                header('location:dashboard.php');
                exit();
            }
            elseif($row1['user_type'] == 'admin'){
                $_SESSION['admin'] = $row1['email'];
                $_SESSION['id'] = $row1['id'];
                header('location:admin.php');
                exit();
            }
            elseif($row1['user_type'] == 'manager'){
                $_SESSION['manager'] = $row1['email'];
                $_SESSION['id'] = $row1['id'];
                header('location:manager.php');
                exit();
            }
        } else {
            $msg = "Incorrect email or password!";
        }
    } else {
        $msg = "Incorrect email or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form">
    <form action="" method="post">

        <h2>Login</h2>

        <p class="msg"><?php echo $msg; ?></p>

        <div class="form-group"><input type="email" name="email" placeholder="Enter your email" class="form-control" required>
        </div>

        <div class="form-group"><input type="password" name="password" placeholder="Enter your password" class="form-control" required>
        </div>

        <button class="btn font-weight-bold" name="submit">
            Login Now
        </button>

        <p>
            Don't have an Account?
            <a href="register.php">Register Now</a>
        </p>

    </form>

</div>
</body>
</html>