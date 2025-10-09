<html>
<head>
    <title>php</title>
</head>

<body>
<center>
    <?php
    $userID = $_POST['stuid'];
    $user = $_POST['stuname'];
    $usercrs = $_POST['stucorse'];
    $usernum = $_POST['stunum'];
    $useremail = $_POST['stuemail'];

    if(strcmp($userID,"111")==0 && strcmp($user,"Nikita")==0){
        echo "<font color=green size=5>You are valid user </font>";
    }else{
        echo "<font color=red size=5>You are invalid user </font>";

    }
    ?>
</center>
</body>
</html>