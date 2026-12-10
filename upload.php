<?php


if ($_SERVER["REQUEST_METHOD"] === "POST") {
 // GET FILE INFO 
 $fileName = $_FILES["myfile"]["name"]; 
 $fileTmp = $_FILES ["myfile"]["tmp_name"];
 $fileSize =  $_FILES ["myfile"]["size"];
 $fileError = $_FILES ["myfile"]["error"];





 if ($fileError !== UPLOAD_ERR_OK) {
    echo "Error uploading file";
    exit;

 // before saving files always validate them and it very important when building a website 
}

// validating file size

if ($fileSize > 2 * 1024 * 1024 ) { //2mb is the limit

    echo "file is too large.";
    exit;


}


// validing file extention 

$allowed = ["jpep", "png", "jpg"];

$ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));  // we put the ! because that is always the oppsite 
 if (!in_array($exit, $allowed)) {
    echo "invaild file type"; 
    exit;
 }

 // when a file is uploaded php puts it in temporary folder 



// an example of the the function does file_23232323.png and you need the name to be unique because it will be stored in database

 $newName = uniqid("file_", true) . "." . $ext; 
$destination = "uploads/ " . basename($newName); 

if (move_upload_file($fileTmp, $destination)) {
    echo "file uploaded succeassfully"; 
} else {
    echo " failed to move upload file.";
}




// upload the file 
 echo "Name: $fileName <br>";
 echo "Temp name: $fileTmp <br>"; 
 echo "size: $fileSize bytes <br>"; 
 echo "Error code: $fileError <br>";

}










?>


<form action="upload.php" method="POST" enctype="multipart/form-data">
    <input type="file" name="myfile">
    <button type="submit">upload</button>
</form>