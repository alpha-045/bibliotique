
<?php
// session_start();

?>

<?php
$id = $_GET['id'] ;
// $id =0;
$row =null;
include('config.php');


   
 
$sql = 'select * from etudiant where NumEtd = :id';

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

    <style>
        body{
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        article{
            width: 600px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1{
            text-align: center;
            margin-bottom: 20px;
        }
        .form-group label {
            font-weight: bold;
        }
        .form-control {
            border-radius: 5px;
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
        }
        .btn-primary {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
        }
        #section {
            background-color: wheat;
            border: 2px solid violet;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        article{
            background: white;
        }

    </style>

</head>
<body>
    <section id="section">

   
          <article>
            <h1>
              Update My profile
            </h1>
            <form action="#" method="post">
            <div class="form-group">
                <label for="exampleInputEmail1">Nom:</label>
                <input type="text" value="<?php echo $row[1] ?>" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter nom" name="nom">
            </div>
            <div class="form-group">
                <label for="exampleInputEmail1">Prenom :</label>
                <input type="text" class="form-control" value="<?php echo $row[2] ?>" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter prenom" name="prenom">
            </div>
            <div class="form-group">
                <label for="exampleInputEmail1">addresse :</label>
                <input type="text" class="form-control" value="<?php echo $row[3] ?>" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter adrresa" name="adresse">
            </div>
            <div class="form-group">
                <label for="exampleInputEmail1">Email :</label>
                <input type="email" class="form-control" value="<?php echo $row[4] ?>" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter email" name="email">
            </div>
            <div class="form-group">
                <label for="exampleInputPassword1">Password</label>
                <input type="password" class="form-control" value="<?php echo $row[5] ?>" id="exampleInputPassword1" placeholder="Password" name="password">
            </div>

            <button type="submit" class="btn btn-primary" name="Update">Update</button>
            </form>
        </article>
         </section>

<script src="../js/popper.min.js"></script>
<script src="../js/jquery-3.7.1.min.js"></script>
<script src="../js/bootstrap.js"></script>
</body>
</html>







<?php

if(isset($_POST['Update'])){
    if(isset($_POST['nom']) && isset($_POST['prenom']) &&  isset($_POST['adresse']) && isset($_POST['email']) && isset($_POST['password'])){
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $adresse = $_POST['adresse'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        $stmt = $cnx->prepare("UPDATE  
                    etudiant
                    SET

                    NomEtd = :n,
                    PrenomEtd = :p,
                    AdresseEtd = :a,
                    loginemail = :e,
                    pw =:pass


                    WHERE NumEtd ='$id'
                 
                    ");
        $stmt->bindParam(':n',$nom);
        $stmt->bindParam(':p',$prenom);
        $stmt->bindParam(':a',$adresse);
        $stmt->bindParam(':e',$email);
        $stmt->bindParam(':pass',$password);

        $stmt->execute();



        exit();

    }

    else{
        echo 'ereure';
    };
    
}

?>







 