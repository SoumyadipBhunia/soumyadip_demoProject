<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SignUp</title>
</head>

<body>


    <h1>Fill The Details</h1>

    <form action="<?= base_url('signup-store') ?>" method="POST">

        <?= csrf_field() ?>


        <table>
            <tr>
                <td><label for="">First Name</label></td>
                <td><input type="text" name="firstname"></td>
            </tr>
            <tr>
                <td><label for="">Last Name</label></td>
                <td><input type="text" name="lastname"></td>
            </tr>
            <tr>
                <td><label for="">Email</label></td>
                <td><input type="email" name="email"></td>
            </tr>
            <tr>
                <td><label for="">Phone</label></td>
                <td><input type="number" name="phone"></td>
            </tr>
            <tr>
                <td><label for="">Password</label></td>
                <td><input type="text" name="password"></td>
            </tr>
            <tr>
                <td><label for="">Confirm Password</label></td>
                <td><input type="text" name="confirmpassword"></td>
            </tr>
            <tr>
                <td> <button>Submit Data</button></td>
                <td></td>
            </tr>

        </table>



    </form>


</body>

</html>