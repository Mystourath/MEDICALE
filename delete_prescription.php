<?php
include 'connexion.php';

// Vérifier si l'ID est passé en URL
if (!isset($_GET['id'])) {
    header("Location: list_prescription.php");
    exit();
}

$id = $_GET['id'];

// Supprimer la prescription
$sql_delete = "DELETE FROM prescription WHERE id_prescription = $id";
if (mysqli_query($conn, $sql_delete)) {
    // Redirection vers la liste avec message
    header("Location: list_prescription.php?deleted=1");
    exit();
} else {
    die("Erreur SQL: " . mysqli_error($conn));
}
?>