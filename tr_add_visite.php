<?php
include 'connexion.php';

// Vérifier si le formulaire a été soumis
if (isset($_POST['submit'])) {

    // Récupérer et sécuriser les champs
    $datevisite = mysqli_real_escape_string($conn, $_POST['datevisite']);
    $prix = mysqli_real_escape_string($conn, $_POST['prix']);
    $id_docteur = mysqli_real_escape_string($conn, $_POST['id_docteur']);
    $id_patient = mysqli_real_escape_string($conn, $_POST['id_patient']);

    // Préparer la requête INSERT
    $sql = "INSERT INTO visite (datevisite, prix, id_docteur, id_patient) 
            VALUES ('$datevisite', $prix, $id_docteur, $id_patient)";

    // Exécuter la requête
    if (mysqli_query($conn, $sql)) {
        // Redirection vers add_visite.php avec message de succès
        header("Location: add_visite.php?success=1");
        exit();
    } else {
        // En cas d'erreur SQL
        header("Location: add_visite.php?error=1");
        // Pour déboguer, tu peux utiliser la ligne suivante à la place :
        // die("Erreur SQL: " . mysqli_error($conn));
    }
} else {
    // Si le formulaire n'a pas été soumis, retour à add_visite.php
    header("Location: add_visite.php");
    exit();
}
?>