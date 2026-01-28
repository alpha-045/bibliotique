<?php

include('config.php');
?>



<?php

if(isset($_POST['ok'])){

    if(isset($_POST['email']) && isset($_POST['password'])){
        $email = $_POST['email'];
        $pass = $_POST['password'];

        $rqt = $cnx->prepare('SELECT pw FROM admin WHERE loginemail =:email');
        $rqt->bindParam(':email',$email);
        $rqt->execute();

        $user = $rqt->fetch(PDO::FETCH_ASSOC);
        if($pass == $user['pw']){

            header("Location: /bibliotiq/accueil_admin.php");

        }

        else{
            echo 'by sorry';
        }
    }
}

