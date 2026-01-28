<?php



include('../config.php');

try{
$id = $_GET['id'];

$rqt = $cnx->prepare('DELETE FROM etudiant WHERE NumEtd =:id');

$rqt->bindParam(":id",$id);

$rqt->execute();

header("Location: /bibliotiq/accueil_admin.php");


}catch(PDOException $e){
    echo 'erreur :'.$e->getMessage();
}
