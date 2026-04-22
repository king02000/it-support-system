<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>Send Request</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
<h3>إرسال طلب</h3>

<form method="POST">
<input type="text" name="title" class="form-control mb-2" placeholder="العنوان" required>
<textarea name="description" class="form-control mb-2" placeholder="الوصف" required></textarea>

<button name="send" class="btn btn-success">إرسال</button>
</form>

<?php
if(isset($_POST['send'])){
$title = $_POST['title'];
$desc = $_POST['description'];

mysqli_query($conn,"INSERT INTO requests(title,description,status)
VALUES('$title','$desc','pending')");

echo "✅ تم إرسال الطلب";
}
?>

</div>
</body>
</html>