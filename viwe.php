<?php
session_start();
$con=mysqli_connect('localhost','root','','animes');
if(mysqli_connect_error())
 echo "error";

 
     
if ($_SESSION['loggedin']){
    // استقبال اسم الانمي 
    $na=$_GET['text'];
    $br=$_GET['name'];
    // التحقق من الدخول 
    if(!isset($_COOKIE[$br])){

// زيادة المشاهدات
    mysqli_query($con,"UPDATE anime SET whtch=whtch + 1 WHERE name='$na';");
    $g=mysqli_query($con,"SELECT whtch FROM anime WHERE name='$na';");
   // 
   $t=mysqli_fetch_assoc($g);
   mysqli_close($con);
   setcookie($br,"verot",time()+60*3,"/");
   $f=$t["whtch"];
   if ($f>=1000){
    // تحديث الرقم على الصفحة الرئسية
    $f=substr($f,0,1)."K";
}
    echo "views ".$f;
    
    }
    else{
        // البحث عن مشاهدات انمي محدد
        $g=mysqli_query($con,"SELECT whtch FROM anime WHERE name='$na';");
        // 
        $t=mysqli_fetch_assoc($g);
        mysqli_close($con);
        $f=$t["whtch"];
        if ($f>=1000){
            $f=substr($f,0,1)."K";
        }
        echo "views ".$f;

    }
    
    
}
?>