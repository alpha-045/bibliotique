<?php
   session_start();

?>


<?php

include('../config.php');
?>



<?php

if(isset($_POST['login'])){

    if(isset($_POST['email']) && isset($_POST['password'])){
        $email = $_POST['email'];
        $pass = $_POST['password'];

        $rqt = $cnx->prepare('SELECT pw FROM etudiant WHERE loginemail =:email');
        $rqt->bindParam(':email',$email);
        $rqt->execute();
        $user = $rqt->fetch(PDO::FETCH_ASSOC);

        $stmt = $cnx->prepare('SELECT NumEtd FROM etudiant WHERE loginemail = ? AND pw = ?');
        $stmt->execute([$email,$pass]);



        if($pass == $user['pw'] && $stmt->rowCount()>0){
         
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            $_SESSION['id'] = $user['NumEtd'];

            header("Location: /bibliotiq/student/accueil_student.php?id=".$user['NumEtd']);
      
        }

        else{
            echo 'by sorry';
        }
    }
}

