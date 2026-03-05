<?php
include("connexion.php");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Medicale - Ajouter une visite</title>
<link rel="stylesheet" href="css/bootstrap.min.css">
</head>

<body>

<div class="fixed-top mb-3">
<?php include('menu.php'); ?>
</div>

<div class="container mt-5 pt-5">

<h4 class="pt-3 mb-3 text-primary fw-bold">Ajouter une nouvelle visite</h4>

<!-- message succès -->
<?php if (isset($_GET['success'])): ?>
<div class="alert alert-success alert-dismissible fade show">
Visite ajoutée avec succès !
<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- message erreur -->
<?php if (isset($_GET['error'])): ?>
<div class="alert alert-danger alert-dismissible fade show">
Une erreur est survenue. Veuillez réessayer.
<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<form action="tr_add_visite.php" method="POST">

<!-- date visite -->
<div class="mb-3">
<label class="form-label fw-bold">Date de la visite</label>
<input type="date" class="form-control" name="datevisite" required>
</div>

<!-- prix -->
<div class="mb-3">
<label class="form-label fw-bold">Prix</label>
<input type="number" class="form-control" name="prix" placeholder="Ex: 5000" required>
</div>

<!-- docteur -->
<div class="mb-3">
<label class="form-label fw-bold">Docteur</label>
<select name="id_docteur" class="form-control" required>
<option value="">Choisir</option>
<?php
$res_doc = mysqli_query($conn, "SELECT * FROM docteur");
if(mysqli_num_rows($res_doc) > 0){
    while($row_doc = mysqli_fetch_assoc($res_doc)){
        echo "<option value='".$row_doc['id_docteur']."'>".$row_doc['nom']." ".$row_doc['prenom']."</option>";
    }
} else {
    echo "<option value=''>Aucun docteur disponible</option>";
}
?>
</select>
</div>

<!-- patient -->
<div class="mb-3">
<label class="form-label fw-bold">Patient</label>
<select name="id_patient" class="form-control" required>
<option value="">Choisir</option>
<?php
$res_pat = mysqli_query($conn, "SELECT * FROM patient");
if(mysqli_num_rows($res_pat) > 0){
    while($row_pat = mysqli_fetch_assoc($res_pat)){
        echo "<option value='".$row_pat['id_patient']."'>".$row_pat['nom']." ".$row_pat['prenom']."</option>";
    }
} else {
    echo "<option value=''>Aucun patient disponible</option>";
}
?>
</select>
</div>

<button type="submit" class="btn btn-primary" name="submit">
Ajouter la visite
</button>

</form>

</div>

<script src="js/bootstrap.bundle.min.js"></script>

</body>
</html>