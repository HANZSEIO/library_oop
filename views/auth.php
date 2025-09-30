<?php
session_start();
$title = "Login";
include 'template/header.php';
?>
<div class="container p-5 m-5">
    <div class="d-flex justify-content-center">
        <div class="card p-3" style="width: 18rem;">
            
            <?php if (isset($_SESSION["error"])): ?>
                <div class="alert alert-danger" role="alert">
                    <?= $_SESSION["error"] ?>
                </div>
            <?php session_unset();
            endif ?>
            <?php if (isset($_SESSION["succsess"])): ?>
                <div class="alert alert-success" role="alert">
                    <?= $_SESSION["succsess"] ?>
                </div>
                            <?php session_unset();
            endif ?>

            <form method="POST" action="/auth">
                <div class="mb-3">
                    <label for="exampleInputName" class="form-label">full Name</label>
                    <input type="text"
                        class="form-control"
                        id="exampleInputName"
                        name="full_name"
                        placeholder="Enter your full name">
                    <div id="emailHelp" class="form-text"></div>
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail" class="form-label">Email address</label>
                    <input type="email"
                        class="form-control"
                        id="exampleInputEmail"
                        name="email"
                        placeholder="Enter your email">
                    <div id="emailHelp" class="form-text"></div>
                </div>
                <div class="mb-3">
                    <label for="exampleInputPhone" class="form-label">Phone</label>
                    <input type="number"
                        class="form-control"
                        id="exampleInputPhone"
                        name="phone"
                        placeholder="Enter your phone">
                    <div id="PhonelHelp" class="form-text"></div>
                </div>
                <div class="mb-3">
                    <label for="exampleInputPassword" class="form-label">Password</label>
                    <input type="password"
                        class="form-control"
                        id="exampleInputPassword"
                        name="password"
                        placeholder="Enter your password">
                </div>
                <!-- <div class="mb-3 form-check">
    <input type="checkbox" class="form-check-input" id="exampleCheck1">
    <label class="form-check-label" for="exampleCheck1">Check me out</label>
    </div> -->
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </div>
</div>

<?php
include 'template/footer.php';
?>