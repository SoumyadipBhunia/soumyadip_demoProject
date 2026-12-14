<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add</title>

    <style>
        body {
            background-color: lightgrey;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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

        .head {
            display: flex;
            justify-content: center;
            border: 2px solid black;
            width: 400px;
            border-radius: 5px;
        }

        .bod {
            flex-direction: column;
            justify-content: center;
            align-items: center;
            display: flex;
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
            <h1>Add Employee</h1>

        </div><br>
        <div class="bod">
            <form action="<?= base_url('employee-store') ?>" method="POST">

                <?= csrf_field() ?>

                <!-- <br><label for="name">NAME : </label>
                <input type="text" class="form" name="name" id="name" placeholder="Enter the Name"><br><br>

                <label for="email">EMAIL : </label>
                <input type="email" class="form" name="email" id="email" placeholder="Enter the Email"><br><br>

                <label for="phone">PHONE : </label>
                <input type="text" class="form" name="phone" id="phone" placeholder="Enter the Phone number"><br><br>

                <label for="designation">DESIGNATION : </label>
                <input type="text" class="form" name="designation" id="designation" placeholder="Enter the designation"><br><br>

                <label for="salary">SALARY : </label>
                <input type="number" class="form" name="salary" id="salary" placeholder="Enter the Salary"><br><br>

                <label for="access_level">ACCESS LEVEL : </label>
                <input type="text" list="acl" class="form" id="access_level" name="access_level" placeholder="Give the access">
                <datalist id="acl">
                    <option value="admin">
                    <option value="manager">
                    <option value="employee">
                </datalist><br><br>

                <label for="status">STATUS : </label>
                <input type="text" class="form" list="sta" name="status" id="status" placeholder="Enter the Status">
                <datalist id="sta">
                    <option value="active">
                    <option value="inactive">
                </datalist><br><br> -->

                <table>
                    <tr>
                        <td> <label for="name">NAME </label></td>
                        <td><input type="text" class="form" name="name" id="name" placeholder="Enter the Name">
                        </td>
                    </tr>
                    <tr>
                        <td><label for="email">EMAIL </label></td>
                        <td><input type="email" class="form" name="email" id="email" placeholder="Enter the Email"></td>
                    </tr>
                    <tr>
                        <td><label for="phone">PHONE </label></td>
                        <td><input type="text" class="form" name="phone" id="phone"
                                placeholder="Enter the Phone number"></td>
                    </tr>
                    <tr>
                        <td><label for="designation">DESIGNATION </label></td>
                        <td><input type="text" class="form" name="designation" id="designation"
                                placeholder="Enter the designation"></td>
                    </tr>
                    <tr>
                        <td><label for="salary">SALARY </label></td>
                        <td><input type="number" class="form" name="salary" id="salary" placeholder="Enter the Salary">
                        </td>
                    </tr>
                    <tr>
                        <td><label for="access_level">ACCESS LEVEL </label></td>
                        <td><input type="text" list="acl" class="form" id="access_level" name="access_level"
                                placeholder="Give the access">
                            <datalist id="acl">
                                <option value="admin">
                                <option value="manager">
                                <option value="employee">
                            </datalist>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="status">STATUS </label></td>
                        <td><input type="text" class="form" list="sta" name="status" id="status"
                                placeholder="Enter the Status">
                            <datalist id="sta">
                                <option value="active">
                                <option value="inactive">
                            </datalist>
                        </td>
                    </tr>
                    <tr>
                        <td><button>Save Data</button></td>
                        <td><a href="<?= base_url('employee') ?>">Back</a></td>
                    </tr>
                </table>







            </form>

        </div>
    </div>

</body>

</html>