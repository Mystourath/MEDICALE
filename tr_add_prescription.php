<?php
include 'connexion.php';

if(isset($_POST['submit'])){

    $possologie = mysqli_real_escape_string($conn,$_POST['possologie']);
    $id_visite = $_POST['id_visite'];
    $id_medicament = $_POST['id_medicament'];

    $sql = "INSERT INTO prescription(possologie, id_visite, id_medicament)
            VALUES('$possologie','$id_visite','$id_medicament')";

    $execution = mysqli_query($conn,$sql);

    if($execution){
        header("location:add_prescription.php?success=1");
        exit();
    } else {
        die("Erreur SQL: ".mysqli_error($conn));
    }
} else {
    header("location:add_prescription.php");
    exit();
}
?>