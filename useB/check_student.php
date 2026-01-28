<?php
include('../config.php'); 

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    $stmt = $cnx->prepare("SELECT * FROM etudiant WHERE NumEtd = ?");
    $stmt->execute([$id]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($student) {
        echo "<strong>Nom:</strong> " . $student['NomEtd'] . "<br>";
        echo "<strong>Prénom:</strong> " . $student['PrenomEtd'] . "<br>";
        echo "<strong>Email:</strong> " . $student['loginemail'];
    } else {
        echo "<span style='color:red;'>ID incorrect</span>";
    }
}
?>








