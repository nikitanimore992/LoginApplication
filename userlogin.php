<html>
<head>
    <title>php</title>
</head>


<body>
    <br><br>
    <center>
        <!-- <form method=get action='CheckLogin.php'> -->
            <form method=post action='CheckLogin.php'>
            <table border=1>
            <tr>
                <th>User Name</th>
                <td><input type=text name=txtuser></td>
            </tr>
            <tr>
                <th>Password</th>
                <td><input type=password name=txtpass></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <input type="submit" value="Submit">
                    <input type="reset" value="Reset">
                </td>
            </tr>
        </table>
        </form>
    </center>  
    <!-- jab bhi koi data client se server side per jata he iske liye 2 method hoti he 
    1 get - 
    2 post - 
    agar ap get method ka use karke data ko lana chahte he to jese hi ap submit button pr click karenge data url per reflect karta he 
    or agr ap post ka use karte he to data hide ho jata he to data url per reflet nahi karta  -->
</body>
</html>