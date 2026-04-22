<?php include "db.php"; ?>

<?php
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM requests WHERE id=$id");
$row = $result->fetch_assoc();

if(isset($_POST['update'])){
    $title = $_POST['title'];
    $description = $_POST['description'];

    $conn->query("UPDATE requests 
                  SET title='$title', description='$description'
                  WHERE id=$id");

    header("Location: requests.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>تعديل</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5 col-md-6">
<h3>تعديل الطلب</h3>

<form method="POST">
<input class="form-control mb-3" type="text" name="title" value="<?php echo $row['title']; ?>">
<textarea class="form-control mb-3" name="description"><?php echo $row['description']; ?></textarea>

<button class="btn btn-success" name="update">تعديل</button>
</form>
</div>

</body>
</html>