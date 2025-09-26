<?php
session_start();
$students = include "select.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <title>Student_lab_crud</title>
</head>

<body>
    <div class="container-fluid gap-0 vh-100" style="background-color: #151A28; padding-top: 100px;">
        <div class="text-center" style="color: #E5EBFA;">
            <h1>Student records</h1>
        </div>
        <div class="d-flex flex-row-reverse gap-3 mb-3 mt-5">
            <form action="index.php" method="get">
                <input type="hidden" name="sort" value="email_address">
                <button class="btn btn-primary">Sort by email</button>
            </form>
            <form action="index.php" method="get">
                <input type="hidden" name="sort" value="first_name,last_name">
                <button class="btn btn-primary">Sort by name</button>
            </form>
            <button class="btn btn-primary" data-bs-target="#openModal" data-bs-toggle="modal">Add student</button>
        </div>
        <div>
            <div class="table-responsive" style="max-height: 350px;">
                <table class="table table-dark">
                    <thead>
                        <tr>
                            <th scope="col">Id</th>
                            <th scope="col">First name</th>
                            <th scope="col">Last name</th>
                            <th scope="col">Age</th>
                            <th scope="col">Email address</th>
                            <th scope="col">Action</th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                            <tr>
                                <th scope="row"><?= $student['id'] ?></th>
                                <td><?= $student['firstName'] ?></td>
                                <td><?= $student['lastName'] ?></td>
                                <td><?= $student['age'] ?></td>
                                <td><?= $student['emailAddress'] ?></td>
                                <td><button class="btn rounded-2 btn-success" data-bs-target="#updateModel<?= $student['id'] ?>" data-bs-toggle="modal"><i class="bi bi-pencil-square"></i></button></td>
                                <td>
                                    <button data-bs-toggle="modal" data-bs-target="#updateModal<?= $student['id'] ?>" class="btn btn-danger rounded-2"><i class="bi bi-trash-fill"></i></button>
                                </td>
                            </tr>
                            <!-- Modal for updating the specific student -->
                            <div class="modal fade" id="updateModel<?= $student['id'] ?>" tabindex="-1" aria-labelled>
                                <div class="modal-dialog">
                                    <div class="modal-content rounded-4 bg-dark">
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-12">
                                                    <h2 class="text-white">Update student</h2>
                                                </div>
                                                <div class="col-12">
                                                    <div class="row">
                                                        <form action="update.php" method="post">
                                                            <input type="hidden" name="id" value="<?= $student['id'] ?>">
                                                            <div class="col-12 mt-4">
                                                                <h5 class="text-white">First name</h5>
                                                                <input class="form-control" name="firstName" value="<?= $student['firstName'] ?>" type="text" required>
                                                            </div>
                                                            <div class="col-12 mt-4">
                                                                <h5 class="text-white">Last name</h5>
                                                                <input class="form-control" name="lastName" value="<?= $student['lastName'] ?>" type="text" required>
                                                            </div>
                                                            <div class="col-12 mt-4">
                                                                <h5 class="text-white">Age</h5>
                                                                <input class="form-control" name="age" value="<?= $student['age'] ?>" type="number" min="1" required>
                                                            </div>
                                                            <div class="col-12 mt-4">
                                                                <h5 class="text-white">Email address</h5>
                                                                <input class="form-control" name="emailAddress" value="<?= $student['emailAddress'] ?>" type="email" required>
                                                            </div>
                                                            <div class="col-12  mt-4">
                                                                <button class="btn btn-primary w-100" type="submit">Save</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal for deleting specific student -->
                            <div class="modal fade" tabindex="-1" aria-hidden="true" id="updateModal<?= $student['id'] ?>">
                                <div class="modal-dialog">
                                    <div class="modal-content  rounded-4 bg-dark">
                                        <div class="modal-body">
                                            <form action="delete.php" method="post">
                                                <input type="hidden" name="id" value="<?= $student['id'] ?>">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="d-flex justify-content-center">
                                                            <i class="bi bi-trash text-danger h4"></i>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 my-4">
                                                        <h6 class="text-white text-center">Are you sure you want to delete this?</h6>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="row">
                                                            <div class="col-6"><button class="btn btn-primary w-100" type="submit">Yes</button></div>
                                                            <div class="col-6"><button data-bs-dismiss="modal" class="btn btn-secondary w-100" type="button">No</button></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <!-- Modal for adding the student -->
    <div class="modal fade" id="openModal" tabindex="-1" aria-labelled aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content rounded-4 bg-dark">
                <div class="modal-body ">
                    <div class="row">
                        <div class="col-12">
                            <h2 class="text-white">Add student</h2>
                        </div>
                        <div class="col-12">
                            <div class="row">
                                <form action="insert.php" method="post">
                                    <div class="col-12 mt-4">
                                        <h5 class="text-white">First name</h5>
                                        <input class="form-control" name="firstName" type="text">
                                    </div>
                                    <div class="col-12 mt-4">
                                        <h5 class="text-white">Last name</h5>
                                        <input class="form-control" name="lastName" type="text">
                                    </div>
                                    <div class="col-12 mt-4">
                                        <h5 class="text-white">Age</h5>
                                        <input class="form-control" name="age" type="text">
                                    </div>
                                    <div class="col-12 mt-4">
                                        <h5 class="text-white">Email address</h5>
                                        <input class="form-control" name="emailAddress" type="email">
                                    </div>
                                    <div class="col-12 mt-4">
                                        <button type="submit" class="btn btn-primary w-100" type="submit">Save</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="position-fixed top-0  start-50 translate-middle-x p-3" style="z-index: 11">
        <div id="liveToast" class="toast align-items-center text-bg-<?= $_SESSION['success'] ? 'success' : 'danger' ?> border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <?= $_SESSION['message'] ?>
                </div>
            </div>
        </div>
    </div>


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            <?php if (!empty($_SESSION['showToast']) && $_SESSION['showToast']): ?>
                var toastLiveExample = document.getElementById('liveToast')
                var toast = new bootstrap.Toast(toastLiveExample, {
                    delay: 2000,
                    autohide: true
                })
                toast.show()
            <?php
                unset($_SESSION['showToast']);
            endif;
            ?>

        });
    </script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>