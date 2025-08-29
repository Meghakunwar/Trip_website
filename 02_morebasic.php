<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>php</title>
    <style>
        *{
            padding:0;
            margin:0;
            box-sizing:border-box;
        }
        .container{
            max-width:80%;
            background-color:lightblue;
            margin:auto;


        }
        </style>

</head>
<body>
 <div class="container">
         this is a container<h1>lets learn about php</h1>
        
      
       <?php
       echo "<br>";
       echo "<h1>IF ELSE conditions</h1>";
    
        $age =12;
        if($age>18){
            echo "you can go to party";

        }
        else{
            echo "stay home ";
        }
    
    
        echo "<br>";
        echo "<h1>ARRAY IN PHP</h1>";
    $lang=array("python","c++","php","nodejs");
    echo count($lang);
     echo "<br>";
    echo $lang[0];



                      echo "<h1>loops IN PHP</h1>";

    echo "<h3> using while loops IN PHP</h3>";
    $a=0;
    while($a<count($lang)){
        echo "the value of a is:";
    
        echo $lang[$a];
         echo "<br>";
        $a++;
    }
echo "<br>";
echo "<h3> using do while loops IN PHP</h3>";
    $b=0;
    do{
        echo $lang[$b];
        echo "<br>";
        $b++;
    }while($b<count($lang));
echo "<br>";
echo "<h3> using do for  loops IN PHP</h3>";

    for($a=0;$a<count($lang);$a++){
        echo $a;
        echo $lang[$a];
        echo "<br>";
    }


    echo "<br>";
    echo "<h1> FUNCTION IN PHP</h1>";

    function print2(){
        echo "five";
    }
    print2();

    function print_number($num){
        echo " <br>no.is:";
        echo $num;
    }
    print_number(12);



    echo "<br>";
    echo "<h1> Strings IN PHP</h1>";

    $str="megha is Rawat";

    echo $str;
    echo "<br>";
    $len=strlen($str);
    echo "the lenghth of string is :".$len."<br>";
 echo "<br>";
    echo "the words in this string is ".str_word_count($str);
echo "<br>";
    echo "the reverse words in this string is ".strrev($str);
echo "<br>";
    echo "the search for is in this string is ".strpos($str,"is");

echo "<br>";
    echo "the replace is in this string is ".str_replace("is","at",$str);
    ?>
    </div>
</body>
</html>
