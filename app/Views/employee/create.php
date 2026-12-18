<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add</title>

    <style>
        body {
            background-color: lightcyan;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        input {
            border: none;
            border-radius: 4px;
            width: 200px;
            height: 30px;
            outline: none;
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
            border: none;
            background-color: lightgray;
            width: 400px;
            border-radius: 5px;
        }

        .bod {
            /* flex-direction: column; */
            justify-content: center;
            align-items: center;
            display: flex;
            border: none;
            background-color: lightgray;
            width: 400px;
            border-radius: 8px;
        }

        .whol {
            /* display: flex;
            justify-content: center;
            flex-direction: column;
            align-items: center; */
        }

        input {
            height: 30px;
            border-radius: 3px;
            border: none;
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

                <table>
                    <tr>
                        <td> <label for="employee_name">NAME </label></td>
                        <td><input type="text" class="form" name="employee_name" id="employee_name" placeholder="Enter the Name" required>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="employee_email">EMAIL </label></td>
                        <td><input type="email" class="form" name="employee_email" id="employee_email" placeholder="Enter the Email"
                                required></td>
                    </tr>
                    <tr>
                        <td><label for="employee_phone">PHONE </label></td>
                        <td><input type="text" class="form" name="employee_phone" id="employee_phone" placeholder="Enter the Phone number"
                                required>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="employee_designation">DESIGNATION </label></td>
                        <td><input type="text" class="form" name="employee_designation" id="employee_designation"
                                placeholder="Enter the designation" required></td>
                    </tr>
                    <tr>
                        <td><label for="employee_salary">SALARY </label></td>
                        <td><input type="number" class="form" name="employee_salary" id="employee_salary" placeholder="Enter the Salary"
                                required>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="employee_access_level">ACCESS LEVEL </label></td>
                        <td><input type="text" list="acl" class="form" id="employee_access_level" name="employee_access_level"
                                placeholder="Give the access" required>
                            <datalist id="acl">
                                <option value="admin">
                                <option value="manager">
                                <option value="employee">
                            </datalist>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="employee_status">STATUS </label></td>
                        <td><input type="text" class="form" list="sta" name="employee_status" id="employee_status"
                                placeholder="Enter the Status" required>
                            <datalist id="sta">
                                <option value="active">
                                <option value="inactive">
                            </datalist>
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        <td><button>Save Data</button>
                            <a href="<?= base_url('employee') ?>">Back</a>
                        </td>
                    </tr>
                </table>







            </form>

        </div>
    </div>

</body>

</html>