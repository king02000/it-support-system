<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
<h3>تسجيل الدخول</h3>

<form method="POST">
<input type="email" name="email" class="form-control mb-2" required>
<input type="password" name="password" class="form-control mb-2" required>

<button name="login" class="btn btn-primary">دخول</button>
</form>

<?php
if(isset($_POST['login'])){
$email = $_POST['email'];
$password = $_POST['password'];

$result = mysqli_query($conn,"SELECT * FROM users 
WHERE email='$email' AND password='$password'");

if(mysqli_num_rows($result) > 0){
    header("Location: dashboard.php");
}else{
    echo "❌ بيانات خاطئة";
}
}
?>

</div>
</body>
</html>