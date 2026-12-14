<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>

<body>
    <h1>LOGIN</h1>

    <form action="<?= base_url('employee') ?>">


        <table>

            <tr>
                <td><label for="">Email</label></td>
                <td><input type="email"></td>
            </tr>
            <tr>
                <td><label for="">Password</label></td>
                <td><input type="text"></td>
            </tr>

            <tr>
                <td>
                    <button>Sign In</button>
                </td>
                <td><a href="<?= base_url('signup') ?>">Sign Up</a></td>
            </tr>


        </table>





    </form>


</body>

</html>