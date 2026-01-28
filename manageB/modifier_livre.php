
<?php

$id =0;
include('../config.php');
if(isset($_GET['id'])){
 $id = $_GET['id'];


}





$sql = 'select * from livre where NumLivre = :id';

$rqt = $cnx->prepare($sql);
$rqt->bindParam(':id',$id);
$rqt->execute();
$row = $rqt->fetch(PDO::FETCH_NUM);



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/bootstrap.css">
</head>



<body class="bg-light">

    <div class="container mt-5">
        <h2 class="mb-4">modifier book📚</h2>



        <form action="#" method="post" enctype="multipart/form-data">
            <div class="form-group mb-3">
                <label for="titre">titre book :</label>
                <input type="text" class="form-control" id="titre" name="titre" value="<?php echo $row[1] ;?>" required>
            </div>

            <div class="form-group mb-3">
                <label for="annee">annee edition</label>
                <input type="date" class="form-control" id="annee" name="annee" value="<?php echo $row[3] ;?>" required>
            </div>

            <div class="form-group">
              <label for="exampleFormControlSelect1" >Example select</label>
              <select class="form-control" id="exampleFormControlSelect1" name="numtheme">
                <option value="1" <?php if($row[2] == '1' )echo 'selected'  ?>>1</option>
                <option value="2" <?php if($row[2] == '2' )echo 'selected'  ?>>2</option>
                <option value="3" <?php if($row[2] == '3' )echo 'selected'  ?>>3</option>
                <option value="4" <?php if($row[2] == '4' )echo 'selected'  ?>>4</option>
              </select>
            </div>



            <div class="form-group mb-4">
                <label for="file">image book :</label> <br>
                <img src="/bibliotiq/manageB/images/<?php echo htmlspecialchars($row[4]) ?>" width="150" style="margin:10px" height="200">

                <input type="file" class="form-control" id="file" name="file" >
            </div>

            <button type="submit" class="btn btn-success" name="ok">update</button>
        </form>
    </div>

</body>

</html>






<?php

if(isset($_POST['ok'])){

if(isset($_POST['titre']) && isset($_POST['annee']) && isset($_POST['numtheme'])){



    $titre = $_POST['titre'];
    $annee = $_POST['annee'];
    $numtheme = $_POST['numtheme'];
    $photo = '';
    
    if(isset($_FILES['file']) && $_FILES['file']['error'] == 0){
       $photo = $_FILES['file']['name'];
       $tmp = $_FILES['file']['tmp_name'];
       $newtmp = "/bibliotiq/manageB/images/".basename($photo);
       move_uploaded_file($tmp,$newtmp);
    }
    else{
        $photo = $row[4];
    }



    $sql = "UPDATE livre 
        SET titrelivre = :titre,
            numtheme = :numtheme,
            anneedition = :annee,
            photo = :photo
        WHERE NumLivre = :id";

$stmt = $cnx->prepare($sql);

$stmt->bindParam(':titre', $titre);
$stmt->bindParam(':numtheme', $numtheme);
$stmt->bindParam(':annee', $annee);
$stmt->bindParam(':photo', $photo);
$stmt->bindParam(':id', $id);

$stmt->execute();



header('location:/bibliotiq/accueil_admin.php');
exit();


}
else{
    echo 'not found info';
}

$_POST['titre'] = '';
$_POST['annee'] = '';
$_POST['numtheme'] = '';
$_FILES['file'] ='';

}






?>







 