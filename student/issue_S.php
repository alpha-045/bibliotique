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

        main {
            position: absolute;
            top: 150px;
            width: 100%;

        }
    </style>
</head>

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

                    </a>
                </li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="alert alert-primary" role="alert" style="width: 100%;">
            This is page isti3arat book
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
        <!-- scope="row" -->
            <?php
            $sql_reserve ="select * from reserver where NumEtd="

            ?>
            </tbody>
        </table>

    </main>

    <script src="../js/popper.min.js"></script>
    <script src="../js/jquery-3.7.1.min.js"></script>
    <script src="../js/bootstrap.js"></script>
</body>

</html>