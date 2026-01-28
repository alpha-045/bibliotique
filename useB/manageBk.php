<?php
include('../config.php');

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/bootstrap.css">
    <?php

    ?>

    <style>
        .main {
            width: 100%;

            border: 3px solid violet;
            padding: 10px;
            display: flex;
            align-items: center;
            flex-direction: column;

        }

        #section {
            margin: 10px;
            display: flex;
            justify-content: center;

        }

        #card {
            margin: 10px;
            border: 2px solid black;
        }

        .alert {
            width: 100%;
        }
    </style>
</head>

<body>
    <div class="main">
        <div class="alert alert-primary" role="alert">
            <h1>
                books issue
            </h1>
        </div>

        <table class="table table-bordered" style="width: 100%;">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Full Name</th>
                    <th scope="col">id_book</th>
                    <th scope="col">Title book</th>
                    <th scope="col">date Pret</th>
                    <th scope="col">date retour</th>

                </tr>
            </thead>
            <tbody>



             
                    <?php

                    $sql = 'SELECT e.NumEtd,CONCAT(NomEtd," ",PrenomEtd),l.NumLivre,l.numtheme,r.DatePret,r.DateRetour
                            FROM reserver r,etudiant e,livre l
                            WHERE r.NumEtd=e.NumEtd AND r.NumLivre=l.NumLivre';

                    $rqt = $cnx->query($sql);
                    while ($row = $rqt->fetch(PDO::FETCH_NUM)) {
                        echo '<tr>';
                        echo ' <th scope="col">'.$row[0].'</th>';
                        echo ' <th scope="col">'.$row[1].'</th>';
                        echo ' <th scope="col">'.$row[2].'</th>';
                        echo ' <th scope="col">'.$row[3].'</th>';
                        echo ' <th scope="col">'.$row[4].'</th>';
                        echo ' <th scope="col">'.$row[5].'</th>';
                        echo '</tr>';
                    }


                    ?>


            </tbody>
        </table>
           

    </div>

    <script src="../js/popper.min.js"></script>
    <script src="../js/jquery-3.7.1.min.js"></script>
    <script src="../js/bootstrap.js"></script>
</body>

</html>