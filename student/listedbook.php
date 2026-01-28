<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/bootstrap.css">

    <style>
       
        .main{
            width: 100%;
     
            border: 3px solid violet;
            padding: 10px;
            display: flex;
            align-items: center;
            flex-direction: column;

        }

        #section{
            margin: 10px;
            display: flex;
            justify-content: center;
   
        }

        #card{
            margin: 10px;
            border: 2px solid black;
        }
        .alert{
            width: 100%;
        }
         

        
        

    </style>
</head>
<body>
    <div class="main">
        <div class="alert alert-primary" role="alert">
        <h1>
            books Listed
        </h1>
        </div>

        <div class="row" id="section">

        </div>

     
    </div>

  <script src="../js/popper.min.js"></script>
  <script src="../js/jquery-3.7.1.min.js"></script>
  <script src="../js/bootstrap.js"></script>
    <script>
 fetch('http://localhost/bibliotiq/manageB/books.json')
    .then(response => response.json())  
    .then((data)=>{

        let section = document.querySelector('#section');
        let dataarr = data;

        dataarr.forEach(
            (e)=>{
           
            let theme = '';
            
            if(e.numtheme ==1){theme='tabrmajit'}else if(e.numtheme==2){theme='science'}
            else if(e.numtheme==3){theme='history'}else{theme='echnology'}
            section.innerHTML += `
        <div class="card col col-md-12 col-lg-3" style="width: 18rem;" id='card'>
        <img src="../manageB/images/${e.photo}" class="card-img-top" alt="...">
        <div class="card-body">
            <h1 class="card-title">${e.titrelivre}</h1>
            <p class="card-text" style='font-size:20px; font-weight:bolder;'>
            le type de theme ${theme} <br> annee edition  ${e.anneedition} 
            </p>

        </div>
        `
        
            }
        )

        

    })
    .catch(error => console.log(error));  

    </script>



</body>
</html>