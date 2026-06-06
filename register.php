<?php
include("connection.php");
$msg='';
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];
    $user_type = $_POST['user_type'];
    if($password != $cpassword){
        $msg = "Passwords do not match!";
    }
    elseif(
        strlen($password) < 8 ||
        !preg_match('/[A-Z]/', $password) ||
        !preg_match('/[a-z]/', $password) ||
        !preg_match('/[0-9]/', $password) ||
        !preg_match('/[^a-zA-Z0-9]/', $password)
    )
    {
        $msg = "Password must contain at least 8 characters, uppercase, lowercase, number and special character.";
    }
    else{
        $select1 = "SELECT * FROM users WHERE email='$email'";
        $select_user = mysqli_query($conn,$select1);
        if(mysqli_num_rows($select_user) > 0){
            $msg = "User already exists!";
        }
        else{
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert1 = "INSERT INTO users(name,email,password,user_type)
            VALUES('$name','$email','$hashed_password','$user_type')";
            mysqli_query($conn,$insert1);
            header('location:login.php');
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registeration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body> 
    <div class="form">
        <form action = "" method= "post">
            <h2>Registeration</h2>
            <p class="msg"><?php echo $msg; ?></p>
            <div class="form-group">
             <input type="text" name = "name" placeholder= "Enter your name" class="form-control" required>
            </div>
            <div class="form-group">
             <input type="email" name = "email" placeholder= "Enter your email" class="form-control" required>
            </div>
            <div class="form-group">
                <select name="user_type" id="" class="form-control">
                    <option value="admin">Admin</option>
                    <option value="technicain">Technicain</option>
                    <option value="manager">Manager</option>
                </select>
                <div class="form-group">
             <input type="password" name = "password" placeholder= "Enter your password" class="form-control" required>
            </div>
            <div class="form-group">
             <input type="password" name = "cpassword" placeholder= "confirm your password" class="form-control" required>
            </div>
            <button class="btn font-weight-blod" name= "submit">Register Now</button>
            <p>Already have an Account? <a href="login.php">Login Now</a></p>
        </form>
    </div>  
</body>
</html>