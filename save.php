<?php

    $server = 'localhost';
    $username = 'root';
    $password ='';
    $dbname = 'login';

    $con = mysqli_connect($server,$username,$password,$dbname);

    if(!$con )
    {
        echo "not connected";
    
    }
    

    $name = $_POST['username'];
    $pass = $_POST['password'];

    $sql = "INSERT INTO `test`(`username`, `password`) VALUES ('$name','$pass')";

    if (mysqli_query($con, $sql)) {
        // DATA SAVED SUCCESSFULLY - NOW SHOW THE THANKS MESSAGE
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <style>
                body {
                    font-family: sans-serif;
                    background-color: #fafafa;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    height: 100vh;
                    margin: 0;
                }
                .thanks-card {
                    background: white;
                    padding: 40px;
                    border: 1px solid #dbdbdb;
                    text-align: center;
                    border-radius: 8px;
                    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
                }
                h1 { color: #262626; font-size: 24px; }
                p { color: #8e8e8e; }
                .btn {
                    display: inline-block;
                    margin-top: 20px;
                    padding: 10px 20px;
                    background-color: #0095f6;
                    color: white;
                    text-decoration: none;
                    border-radius: 4px;
                    font-weight: bold;
                }
            </style>
        </head>
        <body>
            <div class="thanks-card">
                <h1>✅ Success!</h1>
                <p>Thanks for joining the group.</p>
                <p>Your request has been submitted successfully.</p>
                <a href="index.html" class="btn">Go Back</a>
            </div>
        </body>
        </html>
        <?php
    } else {
        echo "Error: " . mysqli_error($con);
    }

mysqli_close($con);
?>
