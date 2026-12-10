<?php

// $handle = fopen("data.txt", "r"); 
// echo fgets($handle);
// echo "<br>";
// echo ftell ($handle);  this tells you the current position of your file pointer
// fseek($handle, $offset, $whence); this function moves the file pointer to a new position. The offset is the number of bytes to move the pointer, and the whence parameter specifies where the offser is measured from. The whence parameter can take one of the following values: SEEK_SET, SEEK_CUR, OR SEEK_END. SEEK_SET means the offset is measured from the beginning of the file. 

// $handle = fopen("data.txt", "r");

// fseek ($handle, 10, SEEK_SET); //moves to the 10th byte of the file.
// echo fgets($handle); 
// fclose($handle); put this at the end of the function


// echo "<br>";

// fseek ($handle, 5, SEEK_CUR); // Moves to the 12th byte of the file.
// echo fgets ($handle); 
// fclose($handle); put this at the end of the function

// echo "<br>";


// fseek ($handle, -7, SEEK_END); // all this does is basically starts from the end of the file and starts counting 
// echo fgets($handle);
// fclose($handle); 

// $handle = fopen("data.txt", "r");
// fgets($handle);
// rewind($handle); // back to the start
// echo fgets($hand); // read the sameline 
// fclose($handle);



?>