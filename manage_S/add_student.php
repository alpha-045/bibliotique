<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/bootstrap.css">
    <?php
    require('../config.php');

    ?>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        article {
            width: 600px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-group label {
            font-weight: bold;
        }

        .form-control {
            border-radius: 5px;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .btn-primary {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
        }

        #section {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }
    </style>

</head>

<body>
    <section id="section">


        <article>
            <h1>
                add student
            </h1>
            <form action="#" method="post">
                <div class="form-group">
                    <label for="exampleInputEmail1">Nom:</label>
                    <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter nom" name="nom">
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Prenom :</label>
                    <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter prenom" name="prenom">
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">addresse :</label>
                    <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter adrresa" name="adresse">
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Email :</label>
                    <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter email" name="email">
                </div>
                <div class="form-group">
                    <label for="exampleInputPassword1">Password</label>
                    <input type="password" class="form-control" id="exampleInputPassword1" placeholder="Password" name="password">
                </div>

                <button type="submit" class="btn btn-primary" name="sign_up" onclick="confirm('success add user')">add</button>
            </form>
        </article>
    </section>

    <script src="js/popper.min.js"></script>
    <script src="js/jquery-3.7.1.min.js"></script>
    <script src="js/bootstrap.js"></script>
</body>

</html>







<?php

if (isset($_POST['sign_up'])) {
    if (isset($_POST['nom']) && isset($_POST['prenom']) &&  isset($_POST['adresse']) && isset($_POST['email']) && isset($_POST['password'])) {
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $adresse = $_POST['adresse'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        $stmt = $cnx->prepare("INSERT INTO 
                    etudiant(NomEtd,PrenomEtd,AdresseEtd,loginemail,pw)
                    VALUES(:n,:p,:a,:e,:pass)
                    ");
        $stmt->bindParam(':n', $nom);
        $stmt->bindParam(':p', $prenom);
        $stmt->bindParam(':a', $adresse);
        $stmt->bindParam(':e', $email);
        $stmt->bindParam(':pass', $password);

        $stmt->execute();

        // header("location:/bibliotiq/manage_S/show_student.php");
                header("location:/bibliotiq/accueil_admin.php");
    } else {
        echo 'ereure';
    }
}


