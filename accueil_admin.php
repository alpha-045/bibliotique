<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/bootstrap.css">
    <style>
        #img {
            width: 100px;
            border-radius: 50%;
        }

        #header {
            border-bottom: 2px solid violet;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 999;
            width: 100%;

        }

        #body {
            width: 100%;
            min-height: 500px;
            text-align: left;
            overflow-y: auto;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            position: relative;
            top: 140px;
            padding: 20px;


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
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <nav class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item active"><a href="#" class="nav-link">Dashboard</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Manage_Books
                    </a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <a class="dropdown-item" href="manageB/add_book.php" id="add">Add books</a>
                        <a class="dropdown-item" href="#" id='show'>Show all</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Manage_Students
                    </a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <a class="dropdown-item" href="/bibliotiq/manage_S/add_student.php" id="addS">Add Student</a>
                        <a class="dropdown-item" href="#" id='showS'>Show all Students</a>
                    </div>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Use Books
                    </a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <a class="dropdown-item" href="/bibliotiq/useB/issue.php" id="addS">Add issue book</a>
                        <a class="dropdown-item" href="/bibliotiq/useB/manageBk.php" id='showS'>manage Students</a>
                    </div>
                </li>
                <li class="nav-item "><a href="#" class="nav-link">Log_out</a></li>
            </ul>
        </nav>
    </header>

    <main id="body">

    </main>





    <script src="js/popper.min.js"></script>
    <script src="js/jquery-3.7.1.min.js"></script>
    <script src="js/bootstrap.js"></script>

    <script>
        //    $('#add').on('click',() => {
        //         $('#body').load('add_book.php');

        //     })
        $('#show').click(function() {
            $('#body').load('/bibliotiq/manageB/show_book.php');

        })
        $('#showS').click(function() {
            $('#body').load('/bibliotiq/manage_S/show_student.php');

        })

        //   $(document).on('submit','#addform',function(e){
        //     e.preventDefault();

        //     let formdata  = new FormData(this);
        //     $.ajax({
        //         type :'POST',
        //         url : 'add_book.php',
        //         contentType: false,
        //         processData: false,

        //         data : formdata,
        //         success : function(response){
        //             alert('response');
        //             $('.body').load('show_book.php');
        //         },
        //         error :function(){
        //             alert('hhh error')
        //         }
        //     })
        //   })
    </script>
</body>

</html>