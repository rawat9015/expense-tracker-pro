<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>
<!doctype html>
<html lang="en">

<head>
    <title>Login 10</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

    <link rel="stylesheet" href="<?php echo base_url(); ?>/loginPageAssets/css/style.css">

    <style>
        .error {
            color: red;
            font-size: 18px;
            padding-left: 15px;

        }

        .form-group {
            margin-bottom: 0px !important;
        }
    </style>
</head>

<body class="img js-fullheight" style="background-image: url(<?php echo base_url(); ?>/loginPageAssets/images/bg.jpg);">
    <section class="reg">
        <div class="container">

            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-4">
                    <div class="login-wrap p-0">
                        <h3 class="mb-4 text-center">Create an account</h3>
                        <form method="post" action="<?= base_url(); ?>Login/regUserData" class="signin-form">
                            <div class="row">
                                <span class="col col-12 error">
                                    <?php echo form_error('fname'); ?>
                                </span>
                                <div class="col col-6">
                                    <div class="form-group">
                                        <input value="<?= set_value('fname'); ?>" name="fname" type="text"
                                            class="mb-4 form-control" placeholder="First Name " required>
                                    </div>
                                </div>
                                <div class="col col-6">
                                    <div class="form-group">
                                        <input value="<?= set_value('lname'); ?>" name="lname" type="text"
                                            class="mb-4 form-control" placeholder="Last Name " required>
                                    </div>
                                </div>
                                <span class="error col col-12">
                                    <?php echo form_error('lname'); ?>
                                </span>
                            </div>

                            <div class="form-group">
                                <input value="<?= set_value('email'); ?>" id="email" name="email" type="email"
                                    class="form-control" placeholder="Email" required>
                                <span class="error">
                                    <?php echo form_error('email'); ?>
                                </span>
                            </div>
                            <div class="form-group">
                                <input value="<?= set_value('mobile'); ?>" id="mobile" name="mobile" type="number"
                                    class="form-control" placeholder="Mobile Number" required>
                                <span class="error">
                                    <?php echo form_error('mobile'); ?>
                                </span>
                            </div>
                            <div class="form-group">
                                <input value="<?= set_value('password'); ?>" id="password-field" name="password"
                                    type="password" class="form-control" placeholder="Password" required>
                                <!-- <span toggle="#password-field"
                                    class="fa fa-fw fa-eye field-icon toggle-password"></span> -->
                                <span class="error">
                                    <?php echo form_error('password'); ?>
                                </span>
                            </div>
                            <div class="form-group d-md-flex">
                                <label for="" class="mx-3">Role:</label>
                                <div class="w-50">
                                    <label class="checkbox-wrap checkbox-primary">Admin
                                        <input type="radio" name="role" value="1">
                                        <span class="checkmark"></span>
                                    </label>
                                </div>
                                <div class="w-50">
                                    <label class="checkbox-wrap checkbox-primary">User
                                        <input type="radio" name="role" value="2" checked>
                                        <span class="checkmark"></span>
                                    </label>
                                </div>
                                <span class="error">
                                    <?php echo form_error('role'); ?>
                                </span>
                            </div>
                            <div class="form-group">
                                <button type="submit" name="submit" value="Submit"
                                    class="form-control btn btn-primary submit px-3">Sign Up</button>
                            </div>

                        </form>
                        <p class="w-100 text-center">&mdash; Or Sign Up With &mdash;</p>
                        <div class="social d-flex text-center">
                            <a href="#" class="px-2 py-2 mr-md-1 rounded"><span class="ion-logo-facebook mr-2"></span>
                                Facebook</a>
                            <a href="#" class="px-2 py-2 ml-md-1 rounded"><span class="ion-logo-twitter mr-2"></span>
                                Twitter</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="js/jquery.min.js"></script>
    <script src="js/popper.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>

</body>

</html>