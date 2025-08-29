<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>php tutorial</title>
</head>
<body>
    <div class="container">
        my first php website
    </div>
    
    <?php
    define('PI',3.14);
     // single line comment
    /* Lorem ipsum dolor sit amet consectetur, adipisicing elit. Voluptatum optio nulla provident corrupti recusandae. Consequatur, quidem? Accusantium aliquid sint debitis necessitatibus id quas voluptas quo rerum, inventore eos quod cupiditate.
        echo "hello world and this is printed using php*/
?>
<?php
        $variable1=21;
        $variable2=22;

        echo $variable1;
        Echo $variable1;


        //Opertors in php

        //Arithmetic operator
     echo "<h1> Arithmetic operator</h1>";
         echo " the value of variable1 + variable2 is " ;
         echo "<br>";
         echo $variable1+$variable2;
        //assignment operator

         echo "<h1> assignment operator</h1>";
        echo "<br>";
        $new_var=$variable1;
        echo "the value of new var is:";
        echo $new_var;
echo "<br>";
        $new_var+=$variable1;
        echo "the value of new var is:";
        echo $new_var;
echo "<br>";
         $new_var+=1;
        echo "the value of new var is:";
        echo $new_var;

        // comparision operator

        echo "<br>";
         echo "<h1> comparision operator</h1>";
         echo " the value opf 1==3 is ?";   echo "<br>";
         echo var_dump(1==3);


   echo "<br>";
            echo " the value opf 1!=3 is ?";   echo "<br>";
            echo var_dump(1!=3);


   echo "<br>";
   echo " the value opf 1<=3 is ?";   echo "<br>";
         echo var_dump(1<=3);


   echo "<br>";



        //increment/dec Operator
    echo "<h1>increment/dec Operator</h1>";
    echo "<br>";
        $var =8;

        echo  $var++;  
          echo "<br>";

        echo  $var--;
          echo "<br>";

        echo --$var;
          echo "<br>";
        echo ++$var;
          echo "<br>";
          
        echo "<br>";
        echo $var;

        // logical operator
        // and(&&) or(||) xor(!)
        
        echo "<br>";
           echo "<h1> logical operator</h1>";
  echo"<br> ";
            echo "<h4>and(&&)</h4>";
 
        $mayvar=(true) && (true);
        echo var_dump($mayvar);
    echo"<br> ";
        $mayvar=(true) && (false);
        echo var_dump($mayvar);

         echo"<br> ";
           echo "<h4>OR(||)</h4>";
 echo"<br> ";
    $mayvar=(true) || (true);
        echo var_dump($mayvar);
    echo"<br> ";
        $mayvar=(true) OR(false);
        echo var_dump($mayvar);

 echo"<br> ";
 echo "<h4>XOR(!)</h4>";
 $mayvar=(true)xor(true);
        echo var_dump($mayvar);
    echo"<br> ";
$mayvar=(false)xor(true);
        echo var_dump($mayvar);
    echo"<br> ";
    ?>

<?php
     echo "<h1>data types</h2>";
        echo"<br> ";

    $vari="this is my php";
    echo var_dump($vari);

    echo"<br> ";
    $vari=23;
    echo var_dump($vari);

    echo"<br> ";

    $vari=12.3;
    echo var_dump($vari);

    echo"<br> ";

    $vari=true;
    echo var_dump($vari);
    echo"<br> ";

    $vari=[1,2,3,4];
    echo var_dump($vari);



    echo PI;

?>
</body>
</html>