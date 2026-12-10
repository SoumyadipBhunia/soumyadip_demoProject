<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update</title>

    <style>
        button {
            color: white;
            background-color: blue;
            border-radius: 5px;


        }
    </style>
</head>

<body>
    <h1>Update Employee
        <a href="<?= base_url('employee') ?>">Back</a>

    </h1>

    <form action="<?= base_url('employee/update/' . $employee['id']) ?>" method="POST">


        <input type="text" class="form" name="name" value="<?= $employee['name'] ?>"
            placeholder="Enter the Name"><br><br>

        <input type="email" class="form" name="email" value="<?= $employee['email'] ?>"
            placeholder="Enter the Email"><br><br>

        <input type="text" class="form" name="phone" value="<?= $employee['phone'] ?>"
            placeholder="Enter the Phone number"><br><br>

        <input type="text" class="form" name="designation" value="<?= $employee['designation'] ?>"
            placeholder="Enter the designation"><br><br>

        <input type="number" class="form" name="salary" value="<?= $employee['salary'] ?>"
            placeholder="Enter the Salary"><br><br>

        <input type="text" class="form" name="access_level" value="<?= $employee['access_level'] ?>"
            placeholder="Give the access"><br><br>

        <input type="text" class="form" name="status" value="<?= $employee['status'] ?>"
            placeholder="Enter the Status"><br><br>



        <!-- <input type="text" class="form" name="created_at" value="<?= $employee['created_at'] ?>" -->
        <!-- placeholder="Give the Time"><br><br> -->

        <button>Update Data</button>

    </form>



</body>

</html>