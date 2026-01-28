<?php
include('../config.php');

if (isset($_POST['id'])) {
    $id = $_POST['id'];


    // //issue
    // $sql = "SELECT COUNT(*) FROM reserver WHERE NumLivre = ? AND DateRetour IS NULL ";
    // $stmt = $cnx->prepare($sql);
    // $stmt->execute([$id]);
    // $isIssued = $stmt->rowCount();
    // //

    // if ($isIssued > 0) {

    //     echo "<span style='color:red;'>this book issue</span>";
    // } else {
    $stmt = $cnx->prepare("SELECT * FROM livre WHERE NumLivre = ?");
    $stmt->execute([$id]);
    $book = $stmt->fetch(PDO::FETCH_ASSOC);


    if ($book) {


        $theme = null;

        if ($book['numtheme'] == 1) {
            $theme = 'tabrmajit';
        } else if ($book['numtheme'] == 2) {
            $theme = 'science';
        } else if ($book['numtheme'] == 3) {
            $theme = 'history';
        } else {
            $theme = 'echnology';
        }
        echo "
                <div class='card' id='card'>
                    <img src='../manageB/images/" . htmlspecialchars($book['photo']) . "' style='margin:10px;width:100%;'>
                    <div class='card-body ' style='width:100%;'>
                        <h1 class='card-title' style='width:100%;'>" . htmlspecialchars($book['titrelivre']) . "</h1>
                        <p class='card-text' style='font-size:15px; font-weight:bolder;width:100%;'>
                            le type de theme " . htmlspecialchars($theme) . "<br> 
                            annee edition " . htmlspecialchars($book['anneedition']) . "
                        </p>
                    </div>
                </div>";
    }
    // }
     else {
    echo "<span style='color:red;'>Num livre incorrect</span>";
}
}

