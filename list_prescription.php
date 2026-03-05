<?php
include("connexion.php");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Liste des prescriptions</title>
<link rel="stylesheet" href="css/bootstrap.min.css">
</head>

<body>

<!-- menu -->
<div class="fixed-top mb-3">
<?php include("menu.php"); ?>
</div>

<div class="container mt-5 pt-5">

<h4 class="pt-3 mb-3 text-primary fw-bold">
Liste des prescriptions
</h4>

<table class="table table-bordered">

<thead class="table-primary">
<tr>
<th>ID</th>
<th>Possologie</th>
<th>Visite</th>
<th>Médicament</th>
<th>Actions</th>
</tr>
</thead>


<tbody>
    

<?php

$sql = "SELECT * FROM prescription";
$res = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($res)){

?>

<tr>

<td><?php echo $row['id_prescription']; ?></td>

<td><?php echo $row['possologie']; ?></td>

<td><?php echo $row['id_visite']; ?></td>

<td><?php echo $row['id_medicament']; ?></td>

<td>

<a href="edit_prescription.php?id=<?php echo $row['id_prescription']; ?>" class="btn btn-warning btn-sm">
Modifier
</a>

<a href="delete_prescription.php?id=<?php echo $row['id_prescription']; ?>" class="btn btn-danger btn-sm">
Supprimer
</a>

</td>

</tr>

<?php
}
?>

</tbody>

</table>

</div>

<script src="js/bootstrap.bundle.min.js"></script>
<a href="add_prescription.php" class="btn btn-primary mb-3">
Ajouter une prescription
</a>

</body>
</html>