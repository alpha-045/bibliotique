<?php
require('../config.php')
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/bootstrap.css">
    <style>
        #img {
            width: 100px;
            border-radius: 50%;
        }

        #header {
            border-bottom: 3px solid violet;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1500;
            width: 100%;

        }

        #body {
            width: 100%;
            height: 100vh;
            margin-top: 130px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #navbarSupportedContent {
            margin-right: 100px;
        }

        #btn {
            padding: 15px;
            font-size: 25px;
            width: 150px;
        }


        .card {
            margin: 10px;
            border: 2px solid black;
        }

        .card-text {
            font-weight: bolder;
            font-size: 20px;
        }

        #title {
            position: relative;
            padding: 20px;

            text-align: left;
            z-index: 1000;
            top: 55px;
        }

        .profile {
            display: none;
            justify-content: center;

            z-index: 2000;

            position: fixed;
            top: 100px;
            border-radius: 10px;

            cursor: pointer;

        }
    </style>
</head>
<?php
// session_start();

// if($_SESSION['id']){
// $id_s = $_SESSION['id'];
// }



?>
<body>
    <header class="navbar navbar-expand-md navbar-light bg-light" id="header">
        <p class="navbar-brand">
            <img id='img' src="https://i.pinimg.com/736x/1b/45/d1/1b45d16ef05586efc45af2190c723278.jpg" alt="" id="logo">
            <span>
                online library
            </span>
        </p>

        <nav class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item active"><a href="#" class="nav-link">
                        <button type="button" class="btn btn-danger" id="btn" onclick="return document.querySelector('.profile').style.display = 'block' ">My Profile</button>

                    </a></li>
            </ul>
        </nav>
    </header>

    <main id="body" class="row">

        <h1 id="title" class="col col-lg-10 col-md-10">User Dahboard</h1>
        <div class="card col col-md-12 col-lg-3" style="width: 18rem;">
            <img src="https://pngimg.com/d/book_PNG51090.png" class="card-img-top" alt="...">
            <div class="card-body">
                <h5 class="card-title">Card Book Listed</h5>
                <p class="card-text">
                    <?php

                        $sql = 'select count(*) from livre';
                        $smt =  $cnx->query($sql);

                        
                        echo $smt->fetchColumn();

                    ?>
                </p>
                <a href="listedbook.php" class="btn btn-primary">Go to see</a>
            </div>
        </div>
        <div class="card col col-md-12 col-lg-3" style="width: 18rem;">
            <img src="https://pngimg.com/d/book_PNG51090.png" class="card-img-top" alt="...">
            <div class="card-body">
                <h5 class="card-title">Card Book no Returned</h5>
                <p class="card-text">0</p>
                <!-- <a href="/bibliotiq/student/issue_S.php?id_S=<?php echo $id_s;?>&id_B=<?php echo $id_b;?>" class="btn btn-primary">Go to see books taked</a> -->
            </div>
        </div>
        <div class="card col col-md-12 col-lg-3" style="width: 18rem;">
            <img src="https://pngimg.com/d/book_PNG51090.png" class="card-img-top" alt="...">
            <div class="card-body">
                <h5 class="card-title">Card totale issued books </h5>
                <p class="card-text">0</p>
                <a href="#" class="btn btn-primary">Go to see</a>
            </div>
        </div>

        <div class="profile">

            <?php include('../profile.php'); ?>


        </div>

    </main>












    <script src="../js/popper.min.js"></script>
    <script src="../js/jquery-3.7.1.min.js"></script>
    <script src="../js/bootstrap.js"></script>

    <script>
        function profile() {

            document.querySelector('.profile').style.display = 'block'


        }
    </script>
</body>

</html>