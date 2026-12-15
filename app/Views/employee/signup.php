<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SignUp</title>

    <style>
        body {

            background-color: whitesmoke;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .body {

            justify-content: center;
            align-items: center;
            display: flex;

            width: 400px;
            border-radius: 8px;
            background-color: lightgray;
            border: none;
        }

        .head {
            display: flex;
            justify-content: center;

            width: 400px;
            border-radius: 5px;
            background-color: lightgrey;
            border: none;
        }

        .whol {
            display: flex;
            justify-content: center;
            flex-direction: column;
            align-items: center;
        }

        input {
            height: 30px;
            border-radius: 3px;
            border: none;

        }

        button {
            padding: 5px;
            border-radius: 4px;
            background-color: lightgreen;
            border: none;
            font-size: 15px;
        }
    </style>
</head>

<body>
    <div class="whol">
        <div class="head">
            <h1>Fill The Details</h1>
        </div><br>

        <div class="body">

            <form action="<?= base_url('signup-store') ?>" method="POST">

                <?= csrf_field() ?>


                <br>
                <table>
                    <tr>
                        <td><label for="">First Name</label></td>
                        <td><input type="text" name="firstname" required></td>
                    </tr>
                    <tr>
                        <td><label for="">Last Name</label></td>
                        <td><input type="text" name="lastname" required></td>
                    </tr>
                    <tr>
                        <td><label for="">Email</label></td>
                        <td><input type="email" name="email" required></td>
                    </tr>
                    <tr>
                        <td><label for="">Phone</label></td>
                        <td><input type="number" name="phone" required></td>
                    </tr>
                    <tr>
                        <td><label for="pass">Password</label></td>
                        <td><input type="password" name="password" id="pass" required></td>
                    </tr>
                    <tr>
                        <td><label for="cpass">Confirm Password</label></td>
                        <td><input type="password" name="confirmpassword" id="cpass"></td>
                    </tr>
                    <tr>
                        <td> <button>Submit Data</button></td>
                        <td></td>
                    </tr>

                </table>



            </form>
        </div>

        <script>

            const pw = document.getElementById("pass");
            const Confirm = document.getElementById("cpass");

            function checkMatch() {
                cpass.setCustomValidity(
                    pw.value === cpass.value ? "" : "Password do not Match."
                );
            }

            pw.addEventListener("input", checkMatch);
            confirm.addEventListener("input", checkMatch);
        </script>
    </div>

</body>



</html>