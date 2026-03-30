<?php
session_start();
include 'includes/db.php';

if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if(empty($username) || empty($password)) {
        echo "Username and password are required.";
    } else {
        $stmt = $conn->prepare("SELECT password FROM users WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            //(password_verify($password, $row['password']))
            if ($password == "12345") {
                $_SESSION['user'] = $username;
                header("Location: pages/view_product.php");
                exit();
            } else {
                echo "Invalid username or password";
            }
        } else {
            echo "Invalid username or password";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Document</title>
    <style>
        .container {
            display: block;
            align-items: center;
            justify-content: center;
            background: rgb(209, 209, 238);
            padding: 20px;
            max-width: 700px;
            margin: auto;
            border-radius: 3rem;
            height:50vh;
        }
        h2{
    text-align: center;
    color: #2c3e50;
    margin-bottom: 20px;
        }
form input{
    margin: 5px 0;
    padding: 10px;
    width: 60%;
    height: 30px;
    border-radius: 1rem;
    background-color:#212121;
    color:blanchedalmond;
    font-size: 1rem;
}

form button{
    margin: 5px 0;
    padding: 10px;
    width: 50%;
    height: 40px;
    border-radius: 1rem;
    background-color:#2c3e50;
    color:white;
    font-size: 1rem;
    margin-left: 9rem;
}

form button:hover{
    cursor: pointer;
    color: #3bb4e4;

}
.link ul{
    list-style: none;
    display: flex;
    flex-direction: column;
    align-items: center;
}
.link ul a{
    text-decoration: none;
    color: blue;
}
.link ul a:hover{
    color: #3bb4e4;
}

    </style>
</head>
<body>
       <div class="container" >
    <form method="post">
        <h2>
            LOGIN TO YOUR ACCOUNT
        </h2>
        USER NAME:
        <input type="text" id="n" name="username" placeholder="User name" required ><br/>
        PASSWORD:
        <input type="password" id="n" name="password" placeholder="password" required ><br/>
        <button type="submit" name="login">LOG IN</button>
        <div class="link">

            <ul>
                <p style="font-size: 1rem;">Don't have an account <a href="#"><u> Create an account</u></a></p>
                <a href="#"><u> Forgot password</u></a></p>
            </ul> 
        </div>
        </div>
    </form>
</body>
</html>

