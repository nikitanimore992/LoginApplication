<html>
<head>
    <title>php</title>
</head>

<body>
<center>
    <?php
    // using get method
    // $user=$_GET['txtuser'];
    // $pass=$_GET['txtpass'];

    // using post method 
    $user=$_POST['txtuser'];
    $pass=$_POST['txtpass'];

    // echo $user." ";
    // echo $pass;
    // check login 
    if(strcmp($user,"Nikita")==0 && strcasecmp($pass,"bhopal")==0){
        echo "<font color=green size=5>You are valid user </font>";
    }else{
        echo "<font color=red size=5>You are invalid user </font>";

    }
    ?>
</center>
</body>
</html>