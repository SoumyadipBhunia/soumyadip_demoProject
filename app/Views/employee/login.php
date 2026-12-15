<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>


    <style>
        body {

            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: whitesmoke;
        }

        a {
            text-decoration: none;
            border: none;
            border-radius: 5px;
            color: black;
            padding: 3px;
            color: white;
            background-color: blue;
        }

        button {
            padding: 5px;
            border-radius: 4px;
            background-color: lightgreen;
            border: none;
            font-size: 15px;
        }


        .head {

            display: flex;
            justify-content: center;

            width: 400px;
            border-radius: 5px;
            background-color: lightgrey;
            border: none;
        }

        .body {
            /* display: flex;
            justify-content: center;
            align-content: space-evenly;
            height: 200px; */
            /* flex-direction: column; */
            justify-content: center;
            align-items: center;
            display: flex;

            width: 400px;
            border-radius: 8px;
            background-color: lightgray;
            border: none;
        }

        input {
            height: 30px;
            border-radius: 3px;
            border: none;
        }

        table {
            border-collapse: separate;
            border-spacing: 12px;
        }

        .whol {
            display: flex;
            /* justify-content: center; */
            flex-direction: column;
            align-items: center;
        }
    </style>





</head>

<body>



    <div class="whol">
        <?php
        if (session()->getFlashdata('msg')) {
            echo "<h4>" . session()->getFlashdata('msg') . "<h4>";
        }
        ?>

        <div class="head">
            <h1>LOGIN</h1>


        </div>

        <br>
        <div class="body">




            <form action="<?= base_url('verify') ?>" method="POST">
                <?= csrf_field() ?>


                <br>
                <table>

                    <tr>
                        <td><label for="email">Email</label></td>
                        <td><input type="email" name="email" id="email" placeholder="Enter The Email"></td>
                    </tr>
                    <tr>
                        <td><label for="password">Password</label></td>
                        <td><input type="password" name="password" id="password" placeholder="Enter The Password"></td>
                    </tr>

                    <tr>
                        <td>
                            <button>Sign In</button>
                        </td>
                        <td><a href="<?= base_url('signup') ?>">Sign Up</a></td>
                    </tr>


                </table>

            </form>

        </div>
    </div>


</body>




</html>