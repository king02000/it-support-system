<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>Requests</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
<h3>الطلبات</h3>

<table class="table">
<tr>
<th>العنوان</th>
<th>الوصف</th>
<th>الحالة</th>
<th>حذف</th>
</tr>

<?php
$result = mysqli_query($conn,"SELECT * FROM requests");

while($row = mysqli_fetch_assoc($result)){
echo "<tr>
<td>{$row['title']}</td>
<td>{$row['description']}</td>
<td>{$row['status']}</td>
<td><a href='delete.php?id={$row['id']}' class='btn btn-danger'>حذف</a></td>
</tr>";
}
?>

</table>
</div>
</body>
</html>