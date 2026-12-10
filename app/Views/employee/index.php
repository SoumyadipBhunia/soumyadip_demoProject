<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Employee Data
        <a href="<?= base_url('employee-add') ?>">Add Employee</a>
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
                        <a href="<?= base_url('employee/edit/' . $row['id']) ?>" class="upbtn">Update</a>
                        <a href="<?= base_url('employee/delete/' . $row['id']) ?>" class="debtn">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>


    </table>

</body>

</html>