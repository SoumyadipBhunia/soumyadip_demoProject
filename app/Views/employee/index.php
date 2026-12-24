<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            background-color: #f4f7fb;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .page-wrapper {
            max-width: 1320px;
            margin: 0 auto;
            padding: 24px 16px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }

        .page-header h1 {
            margin: 0;
            font-size: clamp(1.35rem, 2.5vw, 2rem);
            font-weight: 700;
            color: #1f2937;
        }

        .table-card {
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
            overflow: hidden;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table th {
            white-space: nowrap;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            background-color: #1e293b;
            color: #ffffff;
            vertical-align: middle;
        }

        .table td {
            vertical-align: middle;
            white-space: nowrap;
            font-size: 0.92rem;
        }

        .action-group {
            display: flex;
            gap: 6px;
            align-items: center;
            flex-wrap: nowrap;
        }

        @media (max-width: 992px) {
            .page-wrapper {
                padding: 18px 12px;
            }

            .table th,
            .table td {
                padding: 10px 8px;
                font-size: 0.85rem;
            }
        }

        @media (max-width: 576px) {
            .page-wrapper {
                padding: 12px 8px;
            }

            .page-header {
                flex-direction: column;
                align-items: stretch;
            }

            .page-header .btn {
                width: 100%;
                text-align: center;
            }

            .table th,
            .table td {
                padding: 8px 6px;
                font-size: 0.8rem;
            }

            .action-group {
                flex-direction: column;
                align-items: stretch;
            }

            .action-group .btn,
            .action-group form {
                width: 100%;
            }

            .action-group form button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="page-wrapper">
        <?php if (session()->getFlashdata('status')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= esc(session()->getFlashdata('status')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="page-header">
            <h1>Employee Data</h1>
            <div class="d-flex gap-2 flex-wrap">
                <?php if (!session()->get('has_password')): ?>
                    <a href="<?= base_url('set-password') ?>" class="btn btn-warning">Set Password</a>
                <?php endif; ?>
                <a href="<?= base_url('employee-add') ?>" class="btn btn-primary" id="ae">+ Add Employee</a>
                <a href="<?= base_url('logout') ?>" class="btn btn-outline-danger">Logout</a>
            </div>
        </div>

        <div class="table-card">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead>
                        <tr>
                            <th>EMPLOYEE ID</th>
                            <th>EMPLOYEE CODE</th>
                            <th>NAME</th>
                            <th>EMAIL</th>
                            <th>PHONE</th>
                            <th>DESIGNATION</th>
                            <th>SALARY</th>
                            <th>ACCESS LEVEL</th>
                            <th>STATUS</th>
                            <th>CREATED AT</th>
                            <th>UPDATED AT</th>
                            <th>ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($employee)): ?>
                            <?php foreach ($employee as $row): ?>
                                <tr>
                                    <td><?= esc($row['employee_id']) ?></td>
                                    <td><?= esc($row['employee_internal_code']) ?></td>
                                    <td><?= esc($row['employee_name']) ?></td>
                                    <td><?= esc($row['employee_email']) ?></td>
                                    <td><?= esc($row['employee_phone']) ?></td>
                                    <td><?= esc($row['employee_designation']) ?></td>
                                    <td><?= esc($row['employee_salary']) ?></td>
                                    <td><?= esc($row['employee_access_level']) ?></td>
                                    <td>
                                        <span
                                            class="badge <?= ($row['employee_status'] ?? '') === 'active' ? 'bg-success' : 'bg-secondary' ?>">
                                            <?= esc($row['employee_status']) ?>
                                        </span>
                                    </td>
                                    <td><?= esc($row['created_at']) ?></td>
                                    <td><?= !empty($row['updated_at']) ? esc($row['updated_at']) : '-' ?></td>
                                    <td>
                                        <div class="action-group">
                                            <a href="<?= base_url('employee/edit/' . $row['employee_internal_code']) ?>"
                                                class="btn btn-info btn-sm text-dark" id="upbtn">Update</a>
                                            <form action="<?= base_url('employee/delete/' . $row['employee_internal_code']) ?>"
                                                method="post"
                                                onsubmit="return confirm('Are sure you want to delete the employee?');">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-danger btn-sm" id="debtn">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="12" class="text-center text-muted py-4">No employees found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

</html>