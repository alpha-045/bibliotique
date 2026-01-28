<?php
include('../config.php');
// include('../dash.php');

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title></title>
    <link rel="stylesheet" href="../css/bootstrap.css">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <h2 class="mb-4">Add book📚</h2>



        <form action="#" method="post" enctype="multipart/form-data" id="addform">
            <div class="form-group mb-3">
                <label for="titre">titre book :</label>
                <input type="text" class="form-control" id="titre" name="titre" required>
            </div>

            <div class="form-group mb-3">
                <label for="annee">annee edition</label>
                <input type="date" class="form-control" id="annee" name="annee" required>
            </div>

            <div class="form-group mb-3">
                <label for="ntheme">numrero Theme :</label>
                <input type="number" class="form-control" id="ntheme" name="ntheme" required>
            </div>

            <div class="form-group mb-4">
                <label for="file">image book :</label>
                <input type="file" class="form-control" id="file" name="file" accept="image/*" required>
            </div>

            <button type="submit" class="btn btn-success" name="ok">ADD</button>
        </form>
    </div>

</body>

</html>


<?php


// if($_SERVER['REQUEST_METHOD'] == "POST"){
if (isset($_POST['ok'])) {

if(isset( $_POST['titre']) && isset($_POST['annee']) && isset($_POST['ntheme'])){

    $titre = $_POST['titre'];
    $annee = $_POST['annee'];
    $ntheme = $_POST['ntheme'];
    // && $_FILES['file']['error'] == 0;
    //$file = file_get_contents($_FILES['file']['tmp_name']);

    if (isset($_FILES['file'])) {
        $imageName = $_FILES['file']['name'];
        $tmpName = $_FILES['file']['tmp_name'];

        $dir = "images/";
        $targetfile = $dir.basename($imageName);

        if(!is_dir($dir)){
            mkdir($dir , 0777,true);
        }

        if(move_uploaded_file($tmpName,$targetfile)){
            $stmt = $cnx->prepare("INSERT INTO livre (titrelivre,numtheme,anneedition, photo)
                                VALUES (:t,:nth,:a, :f)");
            $stmt->bindParam(':t', $titre);
            $stmt->bindParam(':nth', $ntheme);
            $stmt->bindParam(':a', $annee,);
            $stmt->bindParam(':f', $imageName);

            $stmt->execute();
        }
        header('Location:../accueil_admin.php');
        exit();
 
}

}
}


// }