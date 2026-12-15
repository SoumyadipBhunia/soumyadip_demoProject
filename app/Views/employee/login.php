<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>

<body>

    <?php
    if (session()->getFlashdata('msg')) {
        echo "<h4>" . session()->getFlashdata('msg') . "<h4>";
    }
    ?>

    <div class="">
        <h1>LOGIN</h1>

    </div>

    <div class="">



        <form action="<?= base_url('verify') ?>" method="POST">
            <?= csrf_field() ?>


            <table>

                <tr>
                    <td><label for="">Email</label></td>
                    <td><input type="email" name="email"></td>
                </tr>
                <tr>
                    <td><label for="">Password</label></td>
                    <td><input type="text" name="password"></td>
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


</body>




</html>