<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
<h3>إنشاء حساب</h3>

<form method="POST">
<input type="text" name="name" class="form-control mb-2" placeholder="الاسم" required>
<input type="email" name="email" class="form-control mb-2" placeholder="البريد" required>
<input type="password" name="password" class="form-control mb-2" placeholder="كلمة المرور" required>

<button name="submit" class="btn btn-success">تسجيل</button>
</form>

<?php
if(isset($_POST['submit'])){
$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

if(strlen($password) < 6){
    echo "❌ كلمة المرور قصيرة";
}else{
mysqli_query($conn,"INSERT INTO users(name,email,password,role)
VALUES('$name','$email','$password','user')");

echo "✅ تم التسجيل";
}
}
?>

</div>
</body>
</html>