<!DOCTYPE html>
<html lang="en">
<head>
<title>Document</title>
</head>
<body>
    <center>
        <!-- <form action="studentdata.php" method="post"> 
            -->
        <form action="studentInformationForm.php" method="post">
            <table border=2> 
                <tr>
                    <th>Student ID</th>
                    <td><input type="text" name="stuid"></td>
                </tr>
                <tr>
                    <th>Student Name</th>
                    <td><input type="text" name="stuname"></td>
                </tr>
                <tr>
                    <th>Student Course</th>
                    <td><input type="text" name="stucorse"></td>
                </tr>
                <tr>
                    <th>Mobile Number</th>
                    <td><input type="Number" name="stunum"></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><input type="Email" name="stuemail"></td>
                </tr>
                <tr>
                    <td></td>
                    <td>
                        <input type="submit" value="Submit" name="subbtn">
                        <input type="reset" value="Reset">
                    </td>
                </tr>
            </table>
        </form>

        <?php 
        if(isset($_POST['subbtn'])){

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
        }
        ?>

    </center>
</body>
</html>