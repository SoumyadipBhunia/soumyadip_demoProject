<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update</title>
</head>

<body>
    <h1>Add Employee
        <a href="<?= base_url('employee') ?>">Back</a>

    </h1>

    <form action="<?= base_url('employee-store') ?>" method="POST">

        <label>
            <input type="text" class="form" name="name" placeholder="Enter the Name"><br><br>
            <input type="email" class="form" name="email" placeholder="Enter the Email"><br><br>
            <input type="text" class="form" name="phone" placeholder="Enter the Phone number"><br><br>
            <input type="text" class="form" name="designation" placeholder="Enter the designation"><br><br>
            <input type="number" class="form" name="salary" placeholder="Enter the Salary"><br><br>
            <input type="text" class="form" name="access_level" placeholder="Give the access"><br><br>
            <input type="text" class="form" name="status" placeholder="Enter the Status"><br><br>
            <!-- <input type="text" class="form" name="created_at" placeholder="Give the Time"><br><br> -->

            <button>Save Data</button>

    </form>



</body>

</html>