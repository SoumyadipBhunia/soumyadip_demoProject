<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Employee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body class="bg-light">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Add Employee</h4>
                        <a href="<?= base_url('logout') ?>" class="btn btn-outline-light btn-sm">Logout</a>
                    </div>
                    <div class="card-body p-4">

                        <?php if (session()->getFlashdata('errors')): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                        <li><?= esc($error) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form action="<?= base_url('employee-store') ?>" method="POST">
                            <?= csrf_field() ?>

                            <div class="mb-3">
                                <label for="employee_name" class="form-label">Name</label>
                                <input type="text" class="form-control" name="employee_name" id="employee_name"
                                    value="<?= esc(old('employee_name')) ?>" placeholder="Enter the Name" required>
                            </div>

                            <div class="mb-3">
                                <label for="employee_email" class="form-label">Email</label>
                                <input type="email" class="form-control" name="employee_email" id="employee_email"
                                    value="<?= esc(old('employee_email')) ?>" placeholder="Enter the Email" required>
                            </div>

                            <div class="mb-3">
                                <label for="employee_phone" class="form-label">Phone</label>
                                <input type="text" class="form-control" name="employee_phone" id="employee_phone"
                                    value="<?= esc(old('employee_phone')) ?>" placeholder="Enter the Phone number"
                                    required minlength="10" maxlength="10">
                            </div>

                            <div class="mb-3">
                                <label for="employee_designation" class="form-label">Designation</label>
                                <input type="text" class="form-control" name="employee_designation"
                                    id="employee_designation" value="<?= esc(old('employee_designation')) ?>"
                                    placeholder="Enter the designation" required>
                            </div>

                            <div class="mb-3">
                                <label for="employee_salary" class="form-label">Salary</label>
                                <input type="number" class="form-control" name="employee_salary" id="employee_salary"
                                    min="0" step="any" inputmode="decimal" value="<?= esc(old('employee_salary')) ?>"
                                    placeholder="Enter the Salary" required>
                            </div>

                            <div class="mb-3">
                                <label for="employee_access_level" class="form-label">Access Level</label>
                                <select class="form-select" id="employee_access_level" name="employee_access_level"
                                    required>
                                    <option value="" disabled <?= old('employee_access_level') ? '' : 'selected' ?>>
                                        Select access level</option>
                                    <option value="admin" <?= old('employee_access_level') === 'admin' ? 'selected' : '' ?>>admin</option>
                                    <option value="manager" <?= old('employee_access_level') === 'manager' ? 'selected' : '' ?>>manager</option>
                                    <option value="employee" <?= old('employee_access_level') === 'employee' ? 'selected' : '' ?>>employee</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label for="employee_status" class="form-label">Status</label>
                                <select class="form-select" id="employee_status" name="employee_status" required>
                                    <option value="" disabled <?= old('employee_status') ? '' : 'selected' ?>>Select
                                        status</option>
                                    <option value="active" <?= old('employee_status') === 'active' ? 'selected' : '' ?>>
                                        active</option>
                                    <option value="inactive" <?= old('employee_status') === 'inactive' ? 'selected' : '' ?>>inactive</option>
                                </select>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">Save Data</button>
                                <a href="<?= base_url('employee') ?>" class="btn btn-secondary">Back</a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

</html>