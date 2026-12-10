<?php

// $dir = "uploads"; // name of the folder  / directory 

// if (is_dir($dir)) {
   // if ($handle  = opendir($dir)) {
     //   echo "file in $dir <br>";
        // while (($file = readdir($handle)) !== false) {
      //      echo $file . "<br>";
      //  }

     //   closedir($handle);

        
   // }
// }

// . reprent the current folder or directory 
// .. double repreasetns the parent folder or directory

// $files = scandir("uploads"); 

// oreach($files as $files) {
   // echo $file . "<br>";
// }


//var_dump($file); 

// makdir("new_folder", 0777, true); allows you make a new folder


// true will create missing parent folders 
// true "if uploads does not exist, create it too

// mkdir("files/images", 0777, true); this is an example 


// if (!is_dir("uploads")) {      This is basically an if statment if a folder exists or not 
    // mkdir("uploads");
// }

// rmdir("uploads"); // the function will delete folders but file must be empty

?>