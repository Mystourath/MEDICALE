<?php
include("connexion.php");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Medicale - Ajouter une prescription</title>
<link rel="stylesheet" href="css/bootstrap.min.css">
</head>

<body>

<div class="fixed-top mb-3">
<?php include('menu.php'); ?>
</div>

<div class="container mt-5 pt-5">

<h4 class="pt-3 mb-3 text-primary fw-bold">Ajouter une nouvelle prescription</h4>

<!-- message succès -->
<?php if (isset($_GET['success'])): ?>
<div class="alert alert-success alert-dismissible fade show">
Prescription ajoutée avec succès !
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

<form action="tr_add_prescription.php" method="POST">

<!-- possologie -->
<div class="mb-3">
<label class="form-label fw-bold">Possologie</label>
<input type="text" class="form-control" name="possologie"
placeholder="Ex: Paracetamol matin et soir" required>
</div>

<!-- visite -->
<div class="mb-3">
<label class="form-label fw-bold">Visite</label>

<select name="id_visite" class="form-control" required>

<option value="">Choisir</option>

<?php

$res = mysqli_query($conn,"SELECT * FROM visite");

while($row = mysqli_fetch_assoc($res)){
echo "<option value='".$row['id_visite']."'>Visite ".$row['id_visite']."</option>";
}

?>

</select>

</div>

<!-- medicament -->
<div class="mb-3">
    <label class="form-label fw-bold">Médicament</label>
    <select name="id_medicament" class="form-control" required>
        <option value="">Choisir</option>
        <?php
        $res2 = mysqli_query($conn, "SELECT * FROM medicament");
        if(mysqli_num_rows($res2) > 0){
            while($row2 = mysqli_fetch_assoc($res2)){
                echo "<option value='".$row2['id_medicament']."'>".$row2['nom']."</option>";
            }
        } else {
            echo "<option value=''>Aucun médicament disponible</option>";
        }
        ?>
    </select>
</div>

<button type="submit" class="btn btn-primary" name="submit">
Ajouter la prescription
</button>

</form>

</div>

<script src="js/bootstrap.bundle.min.js"></script>

</body>
</html>