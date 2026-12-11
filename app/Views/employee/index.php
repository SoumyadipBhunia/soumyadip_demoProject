<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            background-color: #d6bedf;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }



        table {
            border-collapse: collapse;
            border-spacing: 5px;
        }

        th,
        td {
            padding: 10px;
        }

        h1 {
            display: flex;

        }

        #empd {
            text-align: left;

        }

        #addemp {
            text-align: right;
            padding: 5PX;
        }

        a {
            text-decoration: none;
            border: none;
            border-radius: 5px;
            color: black;
            padding: 5px;
            color: white;
            background-color: blue;
        }

        button {
            text-decoration: none;
            border: none;
            border-radius: 5px;
            color: black;
            padding: 5px;
            color: white;
            background-color: red;
            padding: 8px;
        }

        #upbtn {
            background-color: aqua;
            color: white;
        }

        #debtn {
            background-color: red;
            color: white;


        }

        #ae {
            padding: 4px;
            font-size: 20px;

        }
    </style>
</head>

<body>


    <?php
    if (session()->getFlashdata('status')) {
        echo "<h4>" . session()->getFlashdata('status') . "<h4>";
    }
    ?>


    <h1>
        <div id="empd">Employee Data
        </div>
        <div id="addemp">
            <a href="<?= base_url('employee-add') ?>" id="ae">Add Employee</a>
        </div>
    </h1>
    <table class="" border="2px">
        <thead>
            <tr>
                <th>Id</th>
                <th>NAME</th>
                <th>EMAIL</th>
                <th>PHONE</th>
                <th>DESIGNATION</th>
                <th>SALARY</th>
                <th>ACCESS LEVEL</th>
                <th>STATUS</th>
                <th>CREATED AT</th>
                <th>ACTION</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($employee as $row): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['name'] ?></td>
                    <td><?= $row['email'] ?></td>
                    <td><?= $row['phone'] ?></td>
                    <td><?= $row['designation'] ?></td>
                    <td><?= $row['salary'] ?></td>
                    <td><?= $row['access_level'] ?></td>
                    <td><?= $row['status'] ?></td>
                    <td><?= $row['created_at'] ?></td>
                    <td>
                        <a href="<?= base_url('employee/edit/' . $row['id']) ?>" id="upbtn">Update</a>
                        <form action="<?= base_url('employee/delete/' . $row['id']) ?>" method="post" style="display:inline"
                            onsubmit="return confirm('Are sure you want to delete the employee?');">
                            <?= csrf_field() ?>
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>


    </table>

</body>

</html>