<?php 
$logo1 = "J&ell;&delta;&bigcup;&delta; ";
$logo2 = "Go&phmmat;&varepsilon;&zacute;";

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style> 

        .div1 { 
               color: darkblue;               
               padding: 8px 0 2px 0;
               text-align: center;
    
        }

        .div2 {    
            color: darkgreen; 
             
            text-align: center;
        }

        .par1 {    
            color: darkblue;
            text-align: right;
            margin-right: 3%;

        }

        .par9 {    
            border: 2px solid blue; 
            width: fit-content; 
            justify-content: center;
            text-align: center; 
            display: flex;
            margin: 0;
            padding: 0 15px 0 5px;
        }

        .par8 {    
            border: 2px solid green;
            width: 30%;
            margin: 0;
        }

        .par7 {    
            border: 2px solid lime;
            width: 35%;
            margin: 0;
        }        

        .span1 {    color: blueviolet; background-color: lightcyan; width: fit-content;}

        .par2 {    
            text-align: right;
            color: green;
        }

        h2 {    
            text-align: center;  
            color: darkblue;
            font-size: 30px;
            width: fit-content;
            background-color: aquamarine;
            margin: 15px auto 2px auto;
        }

    </style>
    <title>26.1130 header demo</title>
</head>
<body>




    <h2> JESUS GOMEZ </h2>
    <div class="div1">        </div>

    <div class="div2">    </div>

    <div class="div2">    </div>


    <p class="par1"> 
        <span class="span1">
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;    
        <i><u>Contact details:</u></i>
        &emsp;<br> </span>
        Houston, Texas&emsp;<br>
        713-965-4630&emsp;
    </p>

    <p class="par1"> 
        <span class="span1">
        &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;    
        <i><u>Email:</u></i>&emsp;<br></span>
        https://www.jesusg31.2013@gmail.com &emsp;<br>
        https://www.linkedin.com/in/jesus-gomez-806332119/ &emsp;
    </p>

    <p class="par1">
        <span class="span1">
            &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;
            <i><u>Portfolio:</u></i>&emsp;
        </span>
           
        <br>   
        https://github.com/py3user22 &emsp; <br>
        https://www.patreon.com/c/u83760510 &emsp;
    </p>



    <p class="par9">&emsp;<i>Summary:</i>&emsp;&emsp; </p>
    <p class="par8"> </p>
    <p class="par7"> </p>    

    <br><br>

    <p class="par9">&emsp;<i>Work History:</i>&emsp; </p>
    <p class="par8"> </p>
    <p class="par7"> </p>       

    <br><br>

    <p class="par9">&emsp;<i>Education:</i>&emsp;&emsp; </p>
    <p class="par8"> </p>
    <p class="par7"> </p>   

    <br><br>

    <p class="par9">&emsp;<i>Certifications</i>&emsp; </p>
    <p class="par8"> </p>
    <p class="par7"> </p>       


    <br><br><br><br>
    <sup><i><u>Author:</u></i></sup> <?= $logo1; echo $logo2; ?>
</body>
</html>