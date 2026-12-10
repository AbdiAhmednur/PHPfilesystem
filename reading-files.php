<?php


$handle = fopen("data.txt", "r");

// $content = fread($handle, length(10), filesize("data.txt"));


//$content = fread($handle, 10);


// fclose($handle);

// echo $content;

// $line = fgets($handle);
// echo $line;
//fclose($handle); 

while (($line = fgets($handle)) !== false) {

    echo $line . "<br>";
}

fclose($handle);



?> 