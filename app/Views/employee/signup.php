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

        <label for="">First Name</label>
        <input type="text" name="firstname">

        <label for="">Last Name</label>
        <input type="text" name="lastname">

        <label for="">Email</label>
        <input type="email" name="email">

        <label for="">Phone</label>
        <input type="number" name="phone">

        <label for="">Password</label>
        <input type="text" name="password">

        <label for="">Confirm Password</label>
        <input type="text" name="confirmpassword">

        <button>Submit Data</button>

    </form>


</body>

</html>