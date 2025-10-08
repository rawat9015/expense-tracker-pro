<!-- Side bar and all css here /////////////////////////////////////////////////////// -->
<?php include(APPPATH . 'views/templates/sidebar.php'); ?>

<div class="layout-page">
  <!-- Seacrh bar and profile section here //////////////////////////////////////////////////-->
  <?php include(APPPATH . 'views/templates/header.php'); ?>

  <div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
      <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Account Settings /</span> Account</h4>

      <div class="row">
        <div class="col-md-12">
          <div class="nav-align-top mb-4">
            <ul class="nav nav-pills mb-3 " role="tablist">

              <li class="nav-item">
                <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab"
                  data-bs-target="#navs-pills-justified-profile" aria-controls="navs-pills-justified-profile"
                  aria-selected="true">
                  <i class="tf-icons bx bx-user"></i> Profile
                </button>
              </li>
              <li class="nav-item">
                <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                  data-bs-target="#navs-pills-justified-messages" aria-controls="navs-pills-justified-messages"
                  aria-selected="false">
                  <i class="tf-icons bx bx-message-square"></i> Password
                </button>
              </li>
            </ul>
            <div class="tab-content">

              <div class="tab-pane fade active show" id="navs-pills-justified-profile" role="tabpanel">
                <div class="card mb-4">
                  <h5 class="card-header">Profile Details</h5>
                  <!-- Account -->
                  <hr class="my-0" />
                  <div class="card-body">
                    <form id="accounts" method="POST" enctype="multipart/form-data">
                      <div class="card-body">
                        <div class="d-flex align-items-start align-items-sm-center gap-4">
                          <img src="<?php echo base_url(); ?>assets/uploads/<?= active_user_data()['image']; ?>"
                            alt="user-avatar" class="d-block rounded" height="100" width="100" id="uploadedAvatar" />
                          <div class="button-wrapper">
                            <label for="upload" class="btn btn-primary me-2 mb-4" tabindex="0">
                              <!-- <span class="d-none d-sm-block">Upload new photo</span>
                              <i class="bx bx-upload d-block d-sm-none"></i> -->

                              <input type="file" name="file_img" id="file_img" class="form-control account-file-input">

                            </label>
                            <button type="button" class="btn btn-outline-secondary account-image-reset mb-4">
                              <i class="bx bx-reset d-block d-sm-none"></i>
                              <span class="d-none d-sm-block">Reset</span>
                            </button>

                            <p class="text-muted mb-0">Allowed JPG, GIF or PNG. Max size of 800K</p>
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="mb-3 col-md-6">
                          <label for="firstName" class="form-label">First Name</label>
                          <input class="form-control" type="text" id="firstName" name="fname"
                            value="<?= active_user_data()['fname']; ?>" autofocus />
                          <span class="error" id="fnameError"></span>
                        </div>
                        <div class="mb-3 col-md-6">
                          <label for="lastName" class="form-label">Last Name</label>
                          <input class="form-control" type="text" name="lname" id="lastName"
                            value="<?= active_user_data()['lname']; ?>" />
                          <span class="error" id="lnameError"></span>

                        </div>
                        <div class="mb-3 col-md-6">
                          <label for="email" class="form-label">E-mail</label>
                          <input class="form-control" type="text" id="email" name="email"
                            value="<?= active_user_data()['email']; ?>" placeholder="john.doe@example.com" />
                          <span class="error" id="emailError"></span>

                        </div>
                        <div class="mb-3 col-md-6">
                          <label class="form-label" for="phoneNumber">Phone Number</label>
                          <input type="text" id="phoneNumber" name="mobile" class="form-control"
                            value="<?= active_user_data()['mobile']; ?>" />
                          <span class="error" id="mobileError"></span>

                        </div>

                      </div>
                      <div class="mt-2">
                        <button id="accountSubmit" type="submit" class="btn btn-primary me-2" name="Submit">Save
                          changes</button>
                        <!-- <input type="submit" value="Submit" name="submit"> -->
                        <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                      </div>
                    </form>
                  </div>
                  <!-- /Account -->
                </div>
              </div>
              <div class="tab-pane fade" id="navs-pills-justified-messages" role="tabpanel">
                <div class="card mb-4">
                  <h5 class="card-header">Change Password</h5>


                  <hr class="my-0" />
                  <div class="card-body">
                    <form id="passwordResetForm" method="POST">
                      <div class="row">
                        <div class="mb-3 col-md-6">
                          <label for="firstName" class="form-label">Current Password</label>
                          <input name="currentPassword" class="form-control" type="text" id="firstName" value=""
                            autofocus />
                          <span class="error" id="current_password"></span>
                        </div>
                      </div>
                      <div class="row">
                        <div class="mb-3 col-md-6">
                          <label class="form-label">New Password</label>
                          <input name="newPassword" class="form-control" type="text" id="lastName" value="" />
                          <span class="error" id="new_password"></span>

                        </div>
                        <div class="mb-3 col-md-6">
                          <label class="form-label">Confirm Password</label>
                          <input name="confirmPassword" class="form-control" type="text" id="lastName" value="" />
                          <span class="error" id="confirm_password"></span>

                        </div>
                      </div>
                      <div class="mt-2">
                        <button id="passwordReset" type="submit" class="btn btn-primary me-2" name="Submit">Save
                          changes</button>
                        <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                      </div>
                    </form>
                  </div>
                  <!-- /Account -->
                </div>
              </div>
            </div>
          </div>

          <div class="card">
            <h5 class="card-header">Delete Account</h5>
            <div class="card-body">
              <div class="mb-3 col-12 mb-0">
                <div class="alert alert-warning">
                  <h6 class="alert-heading fw-bold mb-1">Are you sure you want to delete your account?</h6>
                  <p class="mb-0">Once you delete your account, there is no going back. Please be certain.</p>
                </div>
              </div>
              <form id="formAccountDeactivation">
                <div class="form-check mb-3">
                  <input class="form-check-input" type="checkbox" name="accountDeactivationConfirm"
                    id="accountActivation" />
                  <input name="id" type="hidden" id="userId" value="<?= active_user_data()['id']; ?>">
                  <label class="form-check-label" for="accountActivation">I confirm my account deactivation</label>
                  <span class="error" id="cheackBoxError"></span>
                </div>
                <button name="submit" id="deactiveAccount" type="submit"
                  class="btn btn-danger deactivate-account">Deactivate
                  Account</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <!-- footer and all scripts here  //////////////////////////////////////////////////-->
    <?php include(APPPATH . 'views/templates/footer.php'); ?>