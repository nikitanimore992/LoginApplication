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

    echo $user." ";
    echo $pass;
    ?>
</center>
</body>
</html>