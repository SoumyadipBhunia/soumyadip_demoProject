<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update</title>

    <style>
        body {
            background-color: lightblue;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        button {
            color: white;
            background-color: blue;
            border-radius: 5px;
            text-decoration: none;
            border: none;
            padding: 3px;
            padding: 3px;
        }

        a {
            text-decoration: none;
            border: none;
            border-radius: 5px;
            color: black;
            padding: 3px;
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



                <br><label for="name">NAME</label>
                <input type="text" class="form" name="name" id="name" placeholder="Enter the Name"><br><br>
                <label for="email">Email</label>
                <input type="email" class="form" name="email" id="email" placeholder="Enter the Email"><br><br>
                <label for="phone">Phone</label>
                <input type="text" class="form" name="phone" id="phone" placeholder="Enter the Phone number"><br><br>
                <label for="designation">Designation</label>
                <input type="text" class="form" name="designation" id="designation"
                    placeholder="Enter the designation"><br><br>
                <label for="salary">SALARY</label>
                <input type="number" class="form" name="salary" id="salary" placeholder="Enter the Salary"><br><br>
                <label for="access_level">ACCESS LEVEL</label>
                <input type="text" list="acl" class="form" id="access_level" name="access_level"
                    placeholder="Give the access">
                <datalist id="acl">
                    <option value="admin">
                    <option value="manager">
                    <option value="employee">
                </datalist><br><br>
                <label for="status">STATUS</label>
                <input type="text" class="form" list="sta" name="status" id="status" placeholder="Enter the Status">
                <datalist id="sta">
                    <option value="active">
                    <option value="inactive">
                </datalist><br><br>



                <button>Save Data</button>
                <a href="<?= base_url('employee') ?>">Back</a>

            </form>

        </div>
    </div>

</body>

</html>