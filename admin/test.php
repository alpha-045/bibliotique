<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<input type="date" name='g'>
<button name="ok"> ok</button>

<?php

$name = 'younesse';
echo $name;

if(isset($_POST['ok'])){
    echo $_POST['g'];
}

?>


<script>
    let n ='<?php echo $name ; ?>';
   console.log(`hello ${n}`)

   document.querySelector('button').addEventListener('click' ,()=>{
    console.log(typeof document.querySelector('input').value);
   })
</script>



</body>
</html>