<?php
// include('../dash.php')
include('../config.php');
?>


<?php

$k = $cnx->query('SELECT NumEtd FROM etudiant');


?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="../css/bootstrap.css">

  <style>
    .main {
      width: 100%;

      border: 3px solid violet;
      padding: 10px;
      display: flex;
      align-items: center;
      flex-direction: column;

    }



    #card {
      margin: 10px;
      border: 2px solid black;
      width: 500px;

    }

    .alert {
      width: 100%;
    }

    #section {
      width: 50%;
    }

    article {
      width: 100%;
    }

    #get_book {
      width: 100%;
    }
  </style>
</head>

<body>
  <div class="main">
    <div class="alert alert-primary" role="alert">
      <h1>
        issue a New Book
      </h1>
    </div>
    <section id="section">


      <article>

        <form action="#" method="post">
          <div class="form-group">
            <label for="exampleInputEmail1" style="font-size: 20px; font-weight:bolder;">id Student :</label>
            <input type="text" class="form-control" id="student_id" aria-describedby="emailHelp" name="idE" required>
          </div>
          <div id="get_student">

          </div>
          <div class="form-group">
            <label for="exampleInputEmail1" style="font-size: 20px; font-weight:bolder;">Numero Book :</label>
            <input type="text" class="form-control" id="book_id" aria-describedby="emailHelp" name="NumB" required>
          </div>
          <div id="get_book">

          </div>
          <div class="form-group">
            <label for="exampleInputEmail1" style="font-size: 20px; font-weight:bolder;">Date Pret :</label>
            <input type="date" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="dateP" required>
          </div>
          <div class="form-group">
            <label for="exampleInputEmail1" style="font-size: 20px; font-weight:bolder;">Date Retour :</label>
            <input type="date" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="dateR" required>
          </div>


          <button type="submit" class="btn btn-primary" name="ok" style='width:100%;' onclick="message()">Submit</button>
        </form>
      </article>
    </section>


  </div>
  <!-- test info issue -->
  <?php
  $message = '';
  if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ok'])) {



    if (isset($_POST['idE']) && isset($_POST['NumB']) && isset($_POST['dateP']) && isset($_POST['dateR']) && $_POST['dateP'] != '0000-00-00' && $_POST['dateR'] != '0000-00-00') {

      $id_S = $_POST['idE'];
      $id_B = $_POST['NumB'];
      $date_P = $_POST['dateP'];
      $date_R = $_POST['dateR'];
      $sql = "insert into reserver(NumEtd,NumLivre,DatePret,DateRetour) values (?,?,?,?)";
      $stmt = $cnx->prepare($sql);

      $stmt->execute([$id_S, $id_B, $date_P, $date_R]);
      $message = '';
    }
  } else {
    $message = 'arbi mad5le dakshi shih';
  }



  ?>

  <script src="../js/popper.min.js"></script>
  <script src="../js/jquery-3.7.1.min.js"></script>
  <script src="../js/bootstrap.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


  <script>
    $('#student_id').on('keyup', function() {
      let id = $(this).val();

      if (id !== '') {
        $.ajax({
          url: 'check_student.php',
          method: 'POST',
          data: {
            id: id
          },
          success: function(response) {
            $('#get_student').html(response);
          }
        });
      } else {
        $('#get_student').html('');
      }
    });


    $('#book_id').on('keyup', function() {
      let idB = $(this).val();

      if (idB !== '') {
        $.ajax({
          url: 'check_book.php',
          method: 'POST',
          data: {
            id: idB
          },
          success: function(response) {
            $('#get_book').html(response);
          }
        });
      } else {
        $('#get_book').html('');
      }
    });


    function message() {
   
 
     setTimeout(wait,1000)

      function wait() {
        let messsage = '<?php echo $message; ?>';
        console.log(messsage)

        if (messsage != '' || messsage.length > 10) {

          alert(messsage);



        } else {
          confirm('success');
        }
     
      }
         messsage = '';

    }
  </script>




</body>

</html>