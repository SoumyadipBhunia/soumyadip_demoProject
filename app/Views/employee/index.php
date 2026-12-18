<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            background-color: lightcyan;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }



        table {
            border-collapse: collapse;
            border-spacing: 5px;
            border: 2px solid white;
            background-color: lightgoldenrodyellow;
            border-radius: 5px;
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
            color: black;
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

    </h1>
    <table class="">
        <thead>
            <tr>
                <th>EMPLOYEE ID</th>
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
                    <td><?= $row['employee_id'] ?></td>
                    <td><?= $row['employee_name'] ?></td>
                    <td><?= $row['employee_email'] ?></td>
                    <td><?= $row['employee_phone'] ?></td>
                    <td><?= $row['employee_designation'] ?></td>
                    <td><?= $row['employee_salary'] ?></td>
                    <td><?= $row['employee_access_level'] ?></td>
                    <td><?= $row['employee_status'] ?></td>
                    <td><?= $row['created_at'] ?></td>
                    <td>
                        <a href="<?= base_url('employee/edit/' . $row['employee_id']) ?>" id="upbtn">Update</a>
                        <form action="<?= base_url('employee/delete/' . $row['employee_id']) ?>" method="post" style="display:inline"
                            onsubmit="return confirm('Are sure you want to delete the employee?');">
                            <?= csrf_field() ?>
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>

        <tfoot>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td>
                    <div id="addemp">
                        <a href="<?= base_url('employee-add') ?>" id="ae">Add Employee</a>
                    </div>
                </td>
            </tr>
        </tfoot>


    </table>


</body>

</html>