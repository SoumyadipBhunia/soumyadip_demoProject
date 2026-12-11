<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            background-color: wheat;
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
        }

        #upbtn {
            background-color: aqua;
            color: white;
        }

        #debtn {
            background-color: red;
            color: white;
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
            <a href="<?= base_url('employee-add') ?>">Add Employee</a>
        </div>
    </h1>
    <table class="" border="2px">
        <thead>
            <tr>
                <th>Id</th>
                <th>name</th>
                <th>email</th>
                <th>phone</th>
                <th>designation</th>
                <th>salary</th>
                <th>access_level</th>
                <th>status</th>
                <th>created_at</th>
                <th>Action</th>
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
                        <form action="<?= base_url('employee/delete/' . $row['id']) ?>" style="display:inline"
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