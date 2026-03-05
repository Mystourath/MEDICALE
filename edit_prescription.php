<?php
include 'connexion.php';

// Vérifier si l'ID de la prescription est passé en URL
if (!isset($_GET['id'])) {
    header("Location: list_prescription.php");
    exit();
}

$id = $_GET['id'];

// Récupérer la prescription existante
$sql = "SELECT * FROM prescription WHERE id_prescription = $id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Prescription introuvable !");
}

$presc = mysqli_fetch_assoc($result);

// Préparer les valeurs pour le formulaire
$poss_value = isset($presc['possologie']) ? $presc['possologie'] : '';
$id_visite_value = isset($presc['id_visite']) ? $presc['id_visite'] : '';
$id_medicament_value = isset($presc['id_medicament']) ? $presc['id_medicament'] : '';

// Récupérer toutes les visites
$res_visite = mysqli_query($conn, "SELECT * FROM visite");

// Récupérer tous les médicaments
$res_medic = mysqli_query($conn, "SELECT * FROM medicament");

// Traitement du formulaire
if (isset($_POST['submit'])) {
    $poss_value = mysqli_real_escape_string($conn, $_POST['possologie']);
    $id_visite_value = $_POST['id_visite'];
    $id_medicament_value = $_POST['id_medicament'];

    $sql_update = "UPDATE prescription 
                   SET possologie='$poss_value', id_visite=$id_visite_value, id_medicament=$id_medicament_value 
                   WHERE id_prescription=$id";

    if (mysqli_query($conn, $sql_update)) {
        header("Location: list_prescription.php?success=1");
        exit();
    } else {
        die("Erreur SQL: " . mysqli_error($conn));
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Modifier Prescription</title>
<link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>

<div class="fixed-top mb-3">
<?php include('menu.php'); ?>
</div>

<div class="container mt-5 pt-5">
<h4 class="pt-3 mb-3 text-primary fw-bold">Modifier la prescription</h4>

<form method="POST">

    <!-- Possologie -->
    <div class="mb-3">
        <label class="form-label fw-bold">Possologie</label>
        <input type="text" class="form-control" name="possologie"
               value="<?php echo htmlspecialchars($poss_value); ?>" required>
    </div>

    <!-- Visite -->
    <div class="mb-3">
        <label class="form-label fw-bold">Visite</label>
        <select name="id_visite" class="form-control" required>
            <option value="">Choisir</option>
            <?php
            while($row = mysqli_fetch_assoc($res_visite)) {
                $selected = ($row['id_visite'] == $id_visite_value) ? "selected" : "";
                echo "<option value='".$row['id_visite']."' $selected>Visite ".$row['id_visite']."</option>";
            }
            ?>
        </select>
    </div>

    <!-- Médicament -->
    <div class="mb-3">
        <label class="form-label fw-bold">Médicament</label>
        <select name="id_medicament" class="form-control" required>
            <option value="">Choisir</option>
            <?php
            while($row = mysqli_fetch_assoc($res_medic)) {
                $selected = ($row['id_medicament'] == $id_medicament_value) ? "selected" : "";
                echo "<option value='".$row['id_medicament']."' $selected>".$row['nom']."</option>";
            }
            ?>
        </select>
    </div>

    <!-- Boutons -->
    <button type="submit" class="btn btn-primary" name="submit">Modifier</button>
    <a href="list_prescription.php" class="btn btn-secondary">Annuler</a>

</form>
</div>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>