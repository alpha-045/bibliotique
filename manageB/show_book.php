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

</head>

<body>

  <table class="table table-striped table-bordered">
    <thead>
      <tr>
        <th scope="col">#</th>
        <th scope="col">image</th>
        <th scope="col">titrelivre</th>
        <th scope="col">Nomtheme</th>
        <th scope="col">annee_edition</th>
        <th scope="col">action</th>
      </tr>
    </thead>
    <tbody>




      <?php



      $arr = array();

      $sql = "select * from livre";

      $stmt = $cnx->query($sql);

      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $rqt = $cnx->query("SELECT intituleTheme FROM theme WHERE 	NumTheme= " . $row['numtheme']);
        $theme = $rqt->fetch(PDO::FETCH_ASSOC);

        array_push($arr, $row);


        echo '<tr>
  <th scope="row">' . $row['NumLivre'] . '</th>
  <th scope="row"><img src="/bibliotiq/manageB/images/' . htmlspecialchars($row['photo']) . '" width="100" style="margin:10px"></th>

    <th scope="row">' . $row['titrelivre'] . '</th>
         <th scope="row">' . $theme['intituleTheme'] . '</th>

    <th scope="row">' . $row['anneedition'] . '</th>
    <th scope="row">
        <a href="manageB/modifier_livre.php?id=' . $row['NumLivre'] . '">
            <button class="btn btn-primary">✏️update</button>
        </a>
        <a href="manageB/supprimer_livre.php?id=' . $row['NumLivre'] . '" onclick="return confirm(\'are you sure brother\')">
            <button class="btn btn-danger">🗑️ delete</button>
        </a>
    </th>
    </tr>';
      }

      $jsondata = json_encode($arr,JSON_PRETTY_PRINT);
      file_put_contents('books.json', $jsondata);
    
      ?>



    </tbody>
  </table>


  <script src="../js/popper.min.js"></script>
  <script src="../js/jquery-3.7.1.min.js"></script>
  <script src="../js/bootstrap.js"></script>
</body>

</html>