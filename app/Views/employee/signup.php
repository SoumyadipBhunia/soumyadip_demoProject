<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Sign Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body class="bg-light d-flex align-items-center min-vh-100">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-sm-10 col-md-7 col-lg-5">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white text-center">
                        <h4 class="mb-0">Admin Sign Up</h4>
                        <small class="text-white-50">Create an admin account</small>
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

                        <form action="<?= base_url('signup-store') ?>" method="POST">
                            <?= csrf_field() ?>

                            <div class="mb-3">
                                <label for="firstname" class="form-label">First Name</label>
                                <input type="text" class="form-control" name="firstname" id="firstname"
                                    value="<?= esc(old('firstname')) ?>" placeholder="Enter the First Name" required>
                            </div>

                            <div class="mb-3">
                                <label for="lastname" class="form-label">Last Name</label>
                                <input type="text" class="form-control" name="lastname" id="lastname"
                                    value="<?= esc(old('lastname')) ?>" placeholder="Enter the Last Name" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" id="email"
                                    value="<?= esc(old('email')) ?>" placeholder="Enter the Email Address" required>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="text" class="form-control" name="phone" id="phone"
                                    value="<?= esc(old('phone')) ?>" minlength="10" maxlength="10"
                                    placeholder="Enter the Phone Number" required>
                            </div>

                            <div class="mb-3">
                                <label for="pass" class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" id="pass"
                                    placeholder="Enter the Password" required>
                            </div>

                            <div class="mb-4">
                                <label for="cpass" class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" name="confirmpassword" id="cpass"
                                    placeholder="Confirm Password" required>
                            </div>

                            <div class="d-grid gap-2 d-sm-flex justify-content-sm-between">
                                <button type="submit" class="btn btn-primary flex-sm-grow-1">Submit Data</button>
                                <a href="<?= base_url('login') ?>"
                                    class="btn btn-outline-secondary flex-sm-grow-1">Back</a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const pw = document.getElementById("pass");
        const cpass = document.getElementById("cpass");

        function checkMatch() {
            cpass.setCustomValidity(
                pw.value === cpass.value ? "" : "Password do not Match."
            );
        }

        pw.addEventListener("input", checkMatch);
        cpass.addEventListener("input", checkMatch);
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

</html>