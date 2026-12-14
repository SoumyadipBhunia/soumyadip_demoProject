<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update</title>

    <style>
        body {
            background-color: lightgoldenrodyellow;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        button {
            color: white;
            background-color: blue;
            border-radius: 5px;
            text-decoration: none;
            border: none;
            padding: 8px;
        }

        a {
            text-decoration: none;
            border: none;
            border-radius: 5px;
            color: black;
            padding: 5px;
            color: white;
            background-color: red;

        }

        input {
            border: none;
            border-radius: 4px;
            width: 200px;
            height: 30px;
        }

        table {
            border-collapse: separate;
            border-spacing: 12px;
        }

        .head {
            display: flex;
            justify-content: center;
            align-content: space-evenly;
            border: 2px solid black;
            width: 400px;
            border-radius: 8px;
        }

        .bod {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            /* align-content: center; */

            border: 2px solid black;
            width: 400px;
            border-radius: 8px;

        }

        .whol {
            display: flex;
            justify-content: center;
            flex-direction: column;
            align-items: center;
        }
    </style>
</head>

<body>


    <div class="whol">


        <div class="head">
            <h1>Update Employee</h1>
        </div><br>
        <div class="bod">

            <form action="<?= base_url('employee/update/' . $employee['id']) ?>" method="POST">
                <?= csrf_field() ?>
                <!-- <br><label for="name">NAME : </label>
                <input type="text" class="form" name="name" id="name" value="<?= $employee['name'] ?>"
                    placeholder="Enter the Name"><br><br>

                <label for="email">EMAIL : </label>
                <input type="email" class="form" name="email" id="email" value="<?= $employee['email'] ?>"
                    placeholder="Enter the Email"><br><br>

                <label for="name">PHONE : </label>
                <input type="text" class="form" name="phone" value="<?= $employee['phone'] ?>"
                    placeholder="Enter the Phone number"><br><br>

                <label for="phone">DESIGNATION : </label>
                <input type="text" class="form" name="designation" id="phone" value="<?= $employee['designation'] ?>"
                    placeholder="Enter the designation"><br><br>

                <label for="salary">SALARY : </label>
                <input type="number" class="form" name="salary" id="salary" value="<?= $employee['salary'] ?>"
                    placeholder="Enter the Salary"><br><br>

                <label for="access_level">ACCESS LEVEL : </label>
                <input type="text" list="acl" class="form" name="access_level" id="access_level"
                    value="<?= $employee['access_level'] ?>" placeholder="Give the access">
                <datalist id="acl">
                    <option value="admin">
                    <option value="manager">
                    <option value="employee">
                </datalist><br><br>

                <label for="status">STATUS : </label>
                <input type="text" list="sta" class="form" name="status" id="status" value="<?= $employee['status'] ?>"
                    placeholder="Enter the Status">
                <datalist id="sta">
                    <option value="active">
                    <option value="inactive">
                </datalist><br><br>

                <button>Update Data</button>
                <a href="<?= base_url('employee') ?>">Back</a> -->


                <table>

                    <tr>
                        <td><label for="name">NAME </label></td>
                        <td><input type="text" class="form" name="name" id="name" value="<?= $employee['name'] ?>"
                                placeholder="Enter the Name"></td>
                    </tr>
                    <tr>
                        <td><label for="email">EMAIL </label></td>
                        <td><input type="email" class="form" name="email" id="email" value="<?= $employee['email'] ?>"
                                placeholder="Enter the Email"></td>
                    </tr>
                    <tr>
                        <td><label for="name">PHONE </label></td>
                        <td><input type="text" class="form" name="phone" value="<?= $employee['phone'] ?>"
                                placeholder="Enter the Phone number"></td>
                    </tr>
                    <tr>
                        <td><label for="phone">DESIGNATION </label></td>
                        <td><input type="text" class="form" name="designation" id="phone"
                                value="<?= $employee['designation'] ?>" placeholder="Enter the designation"></td>
                    </tr>
                    <tr>
                        <td><label for="salary">SALARY </label></td>
                        <td><input type="number" class="form" name="salary" id="salary"
                                value="<?= $employee['salary'] ?>" placeholder="Enter the Salary">
                        </td>
                    </tr>
                    <tr>
                        <td><label for="access_level">ACCESS LEVEL </label></td>
                        <td><input type="text" list="acl" class="form" name="access_level" id="access_level"
                                value="<?= $employee['access_level'] ?>" placeholder="Give the access">
                            <datalist id="acl">
                                <option value="admin">
                                <option value="manager">
                                <option value="employee">
                            </datalist>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="status">STATUS </label></td>
                        <td><input type="text" list="sta" class="form" name="status" id="status"
                                value="<?= $employee['status'] ?>" placeholder="Enter the Status">
                            <datalist id="sta">
                                <option value="active">
                                <option value="inactive">
                            </datalist>
                        </td>
                    </tr>

                    <tr>
                        <td><button>Update Data</button></td>
                        <td><a href="<?= base_url('employee') ?>">Back</a></td>
                    </tr>
                </table>

            </form>

        </div>
    </div>

</body>

</html>