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
  <div class="alert alert-primary" role="alert" >
    <h1>
      all student
    </h1>
  </div>
  <table class="table table-striped table-bordered">
    <thead>
      <tr>
        <th scope="col">#</th>
        <th scope="col">Nom </th>
        <th scope="col">Prenom</th>
        <th scope="col">Adresse</th>
        <th scope="col">Email</th>
        <th scope="col">Password</th>
        <th scope="col">Action</th>
      </tr>
    </thead>
    <tbody>




      <?php




      $sql = "select * from etudiant";

      $stmt = $cnx->query($sql);

      while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
        // $rqt = $cnx->query("SELECT intituleTheme FROM theme WHERE 	NumTheme= ".$row['numtheme']);
        // $theme = $rqt->fetch(PDO::FETCH_ASSOC);



        echo '<tr>
  <th scope="row">' . $row[0] . '</th>
  <th scope="row">"' . htmlspecialchars($row[1]) . '"</th>

    <th scope="row">' . $row[2] . '</th>
    <th scope="row">' . $row[3] . '</th>

    <th scope="row">' . $row[4] . '</th>
    <th scope="row">' . $row[5] . '</th>

    <th scope="row">
        <a href="manage_S/updateS.php?id=' . $row[0] . '">
            <button class="btn btn-primary">✏️update</button>
        </a>
        <a href="manage_S/deleteS.php?id=' . $row[0] . '" onclick="return confirm(\'are you sure brother\')">
            <button class="btn btn-danger">🗑️ delete</button>
        </a>
    </th>
    </tr>';
      }



      ?>



    </tbody>
  </table>


  <script src="js/popper.min.js"></script>
  <script src="js/jquery-3.7.1.min.js"></script>
  <script src="js/bootstrap.js"></script>
</body>

</html>