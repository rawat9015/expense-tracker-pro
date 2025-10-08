<footer class="content-footer footer bg-footer-theme">
  <div class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
    <div class="mb-2 mb-md-0">
      ©
      <script>
        document.write(new Date().getFullYear());
      </script>
      , made by
      <a href="https://themeselection.com" target="_blank" class="footer-link fw-bolder">Neha Rawat</a>
    </div>

  </div>
</footer>
<!-- / Footer -->

<div class="content-backdrop fade"></div>
</div>
<!-- Content wrapper -->
</div>
<!-- / Layout page -->
</div>

<!-- Overlay -->
<div class="layout-overlay layout-menu-toggle"></div>
</div>
<!-- / Layout wrapper -->

<!-- <div class="buy-now">
  <a href="https://themeselection.com/products/sneat-bootstrap-html-admin-template/" target="_blank"
    class="btn btn-danger btn-buy-now">Upgrade to Pro</a>
</div> -->

<!-- Core JS -->
<!-- build:js assets/vendor/js/core.js -->
<script src="<?= base_url(); ?>/assets/vendor/libs/jquery/jquery.js"></script>
<script src="<?= base_url(); ?>/assets/vendor/libs/popper/popper.js"></script>
<script src="<?= base_url(); ?>/assets/vendor/js/bootstrap.js"></script>
<script src="<?= base_url(); ?>/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

<script src="<?= base_url(); ?>/assets/vendor/js/menu.js"></script>
<!-- endbuild -->

<!-- Vendors JS -->
<script src="<?= base_url(); ?>/assets/vendor/libs/apex-charts/apexcharts.js"></script>

<!-- Main JS -->
<script src="<?= base_url(); ?>/assets/js/main.js"></script>

<!-- Page JS -->
<script src="<?= base_url(); ?>/assets/js/dashboards-analytics.js"></script>

<!-- Place this tag in your head or just before your close body tag. -->
<script async defer src="https://buttons.github.io/buttons.js"></script>

<script>
  // $('document').ready(function () {
  //   $('#showProfile').click(function (event) {
  //     event.preventDefault();
  //     // console.log('profile');
  //     $('#showProfileSection').html('<div class="col-md-12"><ul class="nav nav-pills flex-column flex-md-row mb-3"><li class="nav-item"><a class="nav-link active" href="javascript:void(0);"><i class="bx bx-user me-1"></i>Account</a></li><li class="nav-item"><a class="nav-link" href="pages-account-settings-notifications.html"><i class="bx bx-bell me-1"></i>Change Password</a></li></ul><div class="card mb-4"><h5 class="card-header">Profile Details</h5><div class="card-body"><div class="d-flex align-items-start align-items-sm-center gap-4"><img src="../assets/img/avatars/1.png" alt="user-avatar" class="d-block rounded" height="100" width="100" id="uploadedAvatar"><div class="button-wrapper"><label for="upload" class="btn btn-primary me-2 mb-4" tabindex="0"><span class="d-none d-sm-block">Upload new photo</span><i class="bx bx-upload d-block d-sm-none"></i><input type="file" id="upload" class="account-file-input" hidden="" accept="image/png, image/jpeg"></label><button type="button" class="btn btn-outline-secondary account-image-reset mb-4"><i class="bx bx-reset d-block d-sm-none"></i><span class="d-none d-sm-block">Reset</span></button><p class="text-muted mb-0">Allowed JPG, GIF or PNG. Max size of 800K</p></div></div></div><hr class="my-0"><div class="card-body"><form id="formAccountSettings" method="POST" onsubmit="return!1"><div class="row"><div class="mb-3 col-md-6"><label for="firstName" class="form-label">First Name</label><input class="form-control" type="text" id="firstName" name="firstName" value="John" autofocus=""></div><div class="mb-3 col-md-6"><label for="lastName" class="form-label">Last Name</label><input class="form-control" type="text" name="lastName" id="lastName" value="Doe"></div><div class="mb-3 col-md-6"><label for="email" class="form-label">E-mail</label><input class="form-control" type="text" id="email" name="email" value="john.doe@example.com" placeholder="john.doe@example.com"></div><div class="mb-3 col-md-6"><label for="organization" class="form-label">Organization</label><input type="text" class="form-control" id="organization" name="organization" value="ThemeSelection"></div><div class="mb-3 col-md-6"><label class="form-label" for="phoneNumber">Phone Number</label><div class="input-group input-group-merge"><span class="input-group-text">US (+1)</span><input type="text" id="phoneNumber" name="phoneNumber" class="form-control" placeholder="202 555 0111"></div></div><div class="mb-3 col-md-6"><label for="address" class="form-label">Address</label><input type="text" class="form-control" id="address" name="address" placeholder="Address"></div><div class="mb-3 col-md-6"><label for="state" class="form-label">State</label><input class="form-control" type="text" id="state" name="state" placeholder="California"></div><div class="mb-3 col-md-6"><label for="zipCode" class="form-label">Zip Code</label><input type="text" class="form-control" id="zipCode" name="zipCode" placeholder="231465" maxlength="6"></div><div class="mb-3 col-md-6"><label class="form-label" for="country">Country</label><select id="country" class="select2 form-select"><option value="">Select</option><option value="Australia">Australia</option><option value="Bangladesh">Bangladesh</option><option value="Belarus">Belarus</option><option value="Brazil">Brazil</option><option value="Canada">Canada</option><option value="China">China</option><option value="France">France</option><option value="Germany">Germany</option><option value="India">India</option><option value="Indonesia">Indonesia</option><option value="Israel">Israel</option><option value="Italy">Italy</option><option value="Japan">Japan</option><option value="Korea">Korea, Republic of</option><option value="Mexico">Mexico</option><option value="Philippines">Philippines</option><option value="Russia">Russian Federation</option><option value="South Africa">South Africa</option><option value="Thailand">Thailand</option><option value="Turkey">Turkey</option><option value="Ukraine">Ukraine</option><option value="United Arab Emirates">United Arab Emirates</option><option value="United Kingdom">United Kingdom</option><option value="United States">United States</option></select></div><div class="mb-3 col-md-6"><label for="language" class="form-label">Language</label><select id="language" class="select2 form-select"><option value="">Select Language</option><option value="en">English</option><option value="fr">French</option><option value="de">German</option><option value="pt">Portuguese</option></select></div><div class="mb-3 col-md-6"><label for="timeZones" class="form-label">Timezone</label><select id="timeZones" class="select2 form-select"><option value="">Select Timezone</option><option value="-12">(GMT-12:00) International Date Line West</option><option value="-11">(GMT-11:00) Midway Island, Samoa</option><option value="-10">(GMT-10:00) Hawaii</option><option value="-9">(GMT-09:00) Alaska</option><option value="-8">(GMT-08:00) Pacific Time (US &amp; Canada)</option><option value="-8">(GMT-08:00) Tijuana, Baja California</option><option value="-7">(GMT-07:00) Arizona</option><option value="-7">(GMT-07:00) Chihuahua, La Paz, Mazatlan</option><option value="-7">(GMT-07:00) Mountain Time (US &amp; Canada)</option><option value="-6">(GMT-06:00) Central America</option><option value="-6">(GMT-06:00) Central Time (US &amp; Canada)</option><option value="-6">(GMT-06:00) Guadalajara, Mexico City, Monterrey</option><option value="-6">(GMT-06:00) Saskatchewan</option><option value="-5">(GMT-05:00) Bogota, Lima, Quito, Rio Branco</option><option value="-5">(GMT-05:00) Eastern Time (US &amp; Canada)</option><option value="-5">(GMT-05:00) Indiana (East)</option><option value="-4">(GMT-04:00) Atlantic Time (Canada)</option><option value="-4">(GMT-04:00) Caracas, La Paz</option></select></div><div class="mb-3 col-md-6"><label for="currency" class="form-label">Currency</label><select id="currency" class="select2 form-select"><option value="">Select Currency</option><option value="usd">USD</option><option value="euro">Euro</option><option value="pound">Pound</option><option value="bitcoin">Bitcoin</option></select></div></div><div class="mt-2"><button type="submit" class="btn btn-primary me-2">Save changes</button><button type="reset" class="btn btn-outline-secondary">Cancel</button></div></form></div></div><div class="card"><h5 class="card-header">Delete Account</h5><div class="card-body"><div class="mb-3 col-12 mb-0"><div class="alert alert-warning"><h6 class="alert-heading fw-bold mb-1">Are you sure you want to delete your account?</h6><p class="mb-0">Once you delete your account, there is no going back. Please be certain.</p></div></div><form id="formAccountDeactivation" onsubmit="return!1"><div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="accountActivation" id="accountActivation"><label class="form-check-label" for="accountActivation">I confirm my account deactivation</label></div><button type="submit" class="btn btn-danger deactivate-account">Deactivate Account</button></form></div></div></div>');
  //   });
  // });

  //Update Profile
  $('document').ready(function() {
    $('#accounts').on('submit', function(event) {
      event.preventDefault();
      // var firstName = new FormData(this);
      // console.log(firstName);

      // var userData = $('#accounts').serialize() + '&submit=Submit';
      $.ajax({
        method: 'POST',
        url: 'Profile/updateUserData',
        data: new FormData(this),
        processData: false,
        contentType: false,
        cache: false,
        dataType: 'json',
        success: function(response) {
          console.log(response);
          if (response.status == 'error') {
            if (response.errors) {
              if (response.errors.fname) {
                $('#fnameError').html(response.errors.fname);
              }
            }
            if (response.errors) {
              if (response.errors.lname) {
                $('#lnameError').html(response.errors.lname);
              }
            }
            if (response.errors) {
              if (response.errors.email) {
                $('#emailError').html(response.errors.email);
              }
            }
            if (response.errors) {
              if (response.errors.mobile) {
                $('#mobileError').html(response.errors.mobile);
              }
            }
          } else if (response.status == 'success') {
            if (response.success_message) {
              console.log(response.success_message);
              alert(response.success_message);
            }
          }
        },
        error: function(error) {
          // Handle error
          console.log('Error:', error);
        }
      });
    });
  });

  // Reset Password 

  $('document').ready(function() {
    $('#passwordReset').click(function(event) {
      event.preventDefault();
      var passwordResetForm = $('#passwordResetForm').serialize() + '&submit=Submit';

      $.ajax({
        type: 'POST',
        url: 'Profile/passwordReset',
        data: passwordResetForm,
        dataType: 'JSON',
        success: function(response) {
          if (response.status == 'error') {
            if (response.errors) {
              if (response.errors.currentPassword !== "" || response.errors.newPassword !== "" || response.errors.confirmPassword !== "") {
                $('#current_password').html(response.errors.currentPassword);
                $('#new_password').html(response.errors.newPassword);
                $('#confirm_password').html(response.errors.confirmPassword);
              }
            }
          }
          if (response.status == 'currentPasswordNotMacthed') {
            $('#current_password').html(response.message);
          }
          if (response.status == "success") {
            alert(response.message);
            $('#passwordResetForm')[0].reset();

          }
          if (response.status == "updateFailed") {
            alert(response.message);
          }
          // if(response)

        },
        error: function(error) {
          // Handle error
          console.log('Error:', error);
        }


      });

      // console.log(passwordResetForm);
    })
  });

  // #Deactive Account 
  $('document').ready(function() {
    $('#deactiveAccount').click(function(event) {
      event.preventDefault();
      var confirm = $('#accountActivation').prop('checked');
      var formData = $('#formAccountDeactivation').serialize();
      console.log(formData);

      if (confirm == true) {
        $('#cheackBoxError').html("");
        $.ajax({
          type: 'POST',
          url: 'Profile/deactiveAccount',
          data: formData,
          dataType: 'JSON',
          success: function(response) {
            console.log(response);
            if (response.status == 'success') {
              location.reload('Login/index');
            }
            if (response.status == 'idNotMatched') {
              $('#cheackBoxError').html(response.message);
            }
            if (response.status == 'dberror') {
              $('#cheackBoxError').html(response.message);
            }

          },
          error: function(error) {
            // Handle error
            console.log('Error:', error);
          }
        })
      } else {
        $('#cheackBoxError').html('Please Confirm deactivation of your account');
      }

    });
  });

  // Edit Expenses *********
  $('document').ready(function() {
    $('.showEdit').click(function(event) {
      event.preventDefault();

      var expId = $(this).data("id");
      // console.log(expId);
      $.ajax({
        method: 'GET',
        url: 'editExp/' + expId,
        dataType: 'JSON',
        success: function(response) {
          if (response.status == 'success') {
            // console.log(response.expdata.Item);
            $('#showContent').html(`<div class="col-xxl">
  <div class="card mb-4">
    <div class="card-body">
      <form method="post" id="editExpensesData">
        <div class="row mb-3">
          <label class="col-sm-2 col-form-label">Date</label>
          <div class="col-sm-10">
            <div class="input-group input-group-merge">
              <span id="basic-icon-default-fullname2" class="input-group-text">
                <i class="bx bx-calendar"></i>
              </span>
              <input type="hidden" value="${response.expdata.expId}" name="id">
              <input value="${response.expdata.Date}" name="expDate" type="date" class="form-control" placeholder="">
            </div>
            <span class="error" id="Expense_Date"></span>
          </div>
        </div>
        <div class="row mb-3">
          <label class="col-sm-2 col-form-label">Item</label>
          <div class="col-sm-10">
            <div class="input-group input-group-merge">
              <span id="basic-icon-default-company2" class="input-group-text">
                <i class="bx bx-check-square"></i>
              </span>
              <input value="${response.expdata.Item}" name="itemName" type="text" class="form-control" placeholder="Enter Item Name">
            </div>
            <span class="error" id="Item_Name"></span>
          </div>
        </div>
        <div class="row mb-3">
          <label class="col-sm-2 col-form-label">Cost</label>
          <div class="col-sm-10">
            <div class="input-group input-group-merge">
              <span class="input-group-text">
                <i class="bx bx-money"></i>
              </span>
              <input value="${response.expdata.Cost}" name="expCost" type="text" id="basic-icon-default-email" class="form-control" placeholder="Cost">
            </div>
            <span class="error" id="Expense_Cost"></span>
          </div>
        </div>
        <div class="row justify-content-end">
          <div class="col-sm-10">
            <button name="submit" type="submit" class="btn btn-primary">Save</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>`);
          }
          if (response.status == 'error') {
            $('expError').html(response.message);
          }
        },
        error: function(error) {
          // Handle error
          console.log('Error:', error);
        }
      });


      $('document').ready(function() {
        $('#showContent').on('submit', '#editExpensesData', function(e) {
          e.preventDefault();
          // console.log('Form submitted');

          const formData = $('#editExpensesData').serialize() + '&submit=Submit';
          $.ajax({
            type: 'POST',
            url: 'editUserExpenseData',
            data: formData,
            dataType: 'JSON',
            success: function(response) {
              console.log(response);

              if (response.status == 'error') {
                if (response.message) {
                  alert(response.message);
                }
                if (response.errors) {
                  if (response.errors.expDate !== "" || response.errors.itemName !== "" || response.errors.expCost !== "") {
                    $('#Expense_Date').html(response.errors.expDate);
                    $('#Item_Name').html(response.errors.itemName);
                    $('#Expense_Cost').html(response.errors.expCost);
                  }
                }
              }
              if (response.status == 'success_msg') {
                alert(response.message);
                // $('#addExpenses')[0].reset();
              }
              if (response.status == 'DB_Error') {
                alert(response.message);
              }
              err
            },
            error: function(error) {
              console.log(error);
            }
          });
        });
      });

      // $('#showContent').html('<div class="col-xxl"><div class="card mb-4"><div class="card-body"><form method="post" id="editExpenses"><div class="row mb-3"><label class="col-sm-2 col-form-label">Date</label><div class="col-sm-10"><div class="input-group input-group-merge"><span id="basic-icon-default-fullname2" class="input-group-text"><i class="bx bx-calendar"></i></span><input name="expDate" type="date" class="form-control" placeholder=""></div><span class="error" id="Expense_Date"></span></div></div><div class="row mb-3"><label class="col-sm-2 col-form-label">Item</label><div class="col-sm-10"><div class="input-group input-group-merge"><span id="basic-icon-default-company2" class="input-group-text"><i class="bx bx-check-square"></i></span><input name="itemName" type="text" class="form-control" placeholder="Enter Item Name"></div><span class="error" id="Item_Name"></span></div></div><div class="row mb-3"><label class="col-sm-2 col-form-label">Cost</label><div class="col-sm-10"><div class="input-group input-group-merge"><span class="input-group-text"><i class="bx bx-money"></i></span><input name="expCost" type="text" id="basic-icon-default-email" class="form-control" placeholder="Cost"></div><span class="error" id="Expense_Cost"></span></div></div><div class="row justify-content-end"><div class="col-sm-10"><button name="submit" type="submit" class="btn btn-primary">Save</button></div></div></form></div></div></div>');
    });
  });

  // Add expense 
  $('document').ready(function() {
    $('#addExpenses').on('submit', function(e) {
      e.preventDefault();
      const formData = $('#addExpenses').serialize() + '&submit=Submit';
      $.ajax({
        type: 'POST',
        url: 'addUserExpense',
        data: formData,
        dataType: 'JSON',
        success: function(response) {
          if (response.status == 'error') {
            if (response.errors) {
              if (response.errors.expDate !== "" || response.errors.itemName !== "" || response.errors.expCost !== "") {
                $('#Expense_Date').html(response.errors.expDate);
                $('#Item_Name').html(response.errors.itemName);
                $('#Expense_Cost').html(response.errors.expCost);
              }
            }
          }
          if (response.status == 'success_msg') {
            alert(response.message);
            $('#addExpenses')[0].reset();
          }
          if (response.status == 'DB_Error') {
            alert(response.message);
          }
        },
        error: function(error) {
          console.log(error);
        }
      });

    });
  });


  // delete Expense 
  $('document').ready(function() {
    $('.deleteExp').click(function(event) {
      event.preventDefault();
      var expId = $(this).data("delid");

      $.ajax({
        method: 'GET',
        url: 'delExp/' + expId,
        dataType: 'JSON',
        success: function(response) {
          if (response.status == 'success') {
            alert(response.message);
          }
          if (response.status == 'DB_Error') {
            alert(response.message);
          }
          if (response.status == 'Access_Error') {
            alert(response.message);
          }
          // console.log(response);
        },
        error: function(error) {
          console.log(error);

        }


      });
    });
  });


  //Reports----------------------------------------------------------------------------
  // Year wise report -----------
  $('document').ready(function() {
    $('#yearhwiseReport').on('submit', function(e) {
      e.preventDefault();
      console.log('hello');
      const formData = $('#yearhwiseReport').serialize() + '&submit=Submit';
      //  console.log(formData);
      $.ajax({
        method: 'POST',
        url: 'getYearwise',
        data: formData,
        dataType: 'JSON',
        success: function(response) {
          //console.log(response);
          if (response.status == 'error') {
            if (response.errors) {
              if (response.errors.fromDate !== "" || response.errors.toDate !== "") {
                $('#from_Date').html(response.errors.fromDate);
                $('#to_Date').html(response.errors.toDate);
              }
            }
          }
          if (response.status == "success_msg") {
            if (response.data) {
              //console.log(response.data.yearwiseReport);
              let table = `<div class="card">
                    <h5 class="card-header">Expense Table</h5>

                    <div class="table-responsive text-nowrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>S.no</th>
                                
                                    <th>Expense Year</th>
                                    <th>Expense Cost</th>

                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                    `
              $.each(response.data.yearwiseReport, function(key, value) {
                table += ` <tr>
                                        <td><i class="fab fa-react fa-lg text-info me-3"></i> <strong>
                                               ${key + 1}
                                            </strong>
                                        </td>
                                      
                                        <td>
                                        ${value.year}
                                        </td>
                                        <td><span class="badge bg-label-success me-1">
                                        ${value.totalCost}
                                            </span></td>

                                    </tr>`;
              });
              table +=
                `<tr>
                <td colspan="2">
             <b> Total </b>
                </td>
                <td>
                ${response.data.totalCost.ExpenseCost}
                </td>
                </tr>
                 </tbody>
                        </table>
                    </div>
                </div>`;
              // console.log(table);
              $('#showYearContent').html(table);
            }
          }
        },
        error: function(error) {
          console.log(error);
        }
      });

    });
  });


  // Month wise Reports----------------------------------
  $('document').ready(function() {
    $('#monthwiseReport').on('submit', function(e) {
      e.preventDefault();
      console.log('hello');
      const formData = $('#monthwiseReport').serialize() + '&submit=Submit';
      console.log(formData);
      $.ajax({
        method: 'POST',
        url: 'getMonthwise',
        data: formData,
        dataType: 'JSON',
        success: function(response) {
          //console.log(response);
          if (response.status == 'error') {
            if (response.errors) {
              if (response.errors.fromDate !== "" || response.errors.toDate !== "") {
                $('#from_Date').html(response.errors.fromDate);
                $('#to_Date').html(response.errors.toDate);
              }
            }
          }
          if (response.status == "success_msg") {
            if (response.data) {
              console.log(response.data.monthwiseReport);
              let table = `<div class="card">
                    <h5 class="card-header">Expense Table</h5>

                    <div class="table-responsive text-nowrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>S.no</th>
                                    <th>Expense Month</th>
                                    <th>Expense Year</th>
                                    <th>Expense Cost</th>

                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                    `
              $.each(response.data.monthwiseReport, function(key, value) {
                table += ` <tr>
                                        <td><i class="fab fa-react fa-lg text-info me-3"></i> <strong>
                                               ${key + 1}
                                            </strong>
                                        </td>
                                        <td>
                                            ${value.month}
                                        </td>
                                        <td>
                                        ${value.year}
                                        </td>
                                        <td><span class="badge bg-label-success me-1">
                                        ${value.totalCost}
                                            </span></td>

                                    </tr>`;
              });
              table +=
                `<tr>
                <td colspan="3">
              Total
                </td>
                <td>
                ${response.data.totalCost.ExpenseCost}
                </td>
                </tr>
                 </tbody>
                        </table>
                    </div>
                </div>`;
              // console.log(table);
              $('#showMonthContent').html(table);
            }
          }
        },
        error: function(error) {
          console.log(error);
        }
      });

    });
  });

  //Day wise report--------

  $('document').ready(function() {
    $('#daywiseReport').on('submit', function(e) {
      e.preventDefault();
      // console.log('hello');
      const formData = $('#daywiseReport').serialize() + '&submit=Submit';
      console.log(formData);
      $.ajax({
        method: 'POST',
        url: 'getDaywise',
        data: formData,
        dataType: 'JSON',
        success: function(response) {
          //console.log(response);
          if (response.status == 'error') {
            if (response.errors) {
              if (response.errors.fromDate !== "" || response.errors.toDate !== "") {
                $('#from_Date').html(response.errors.fromDate);
                $('#to_Date').html(response.errors.toDate);
              }
            }
          }
          if (response.status == "success_msg") {
            if (response.data) {
              console.log(response.data.totalCost);
              let table = `<div class="card">
                    <h5 class="card-header">Expense Table</h5>

                    <div class="table-responsive text-nowrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>S.no</th>
                                    <th>Expense item</th>
                                    <th>Expense Cost</th>
                                    <th>Expense Date</th>
                                   
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                    `
              $.each(response.data.datewiseReport, function(key, value) {
                table += ` <tr>
                                        <td><i class="fab fa-react fa-lg text-info me-3"></i> <strong>
                                               ${key + 1}
                                            </strong>
                                        </td>
                                        <td>
                                            ${value.ExpenseItem}
                                        </td>
                                        <td>
                                        ${value.ExpenseCost}
                                        </td>
                                        <td><span class="badge bg-label-success me-1">
                                        ${value.ExpenseDate}
                                            </span></td>
                        
                                    </tr>`;
              });
              table +=
                `<tr>
                <td colspan="3">
              Total
                </td>
                <td>
                ${response.data.totalCost.ExpenseCost}
                </td>
                </tr>
                 </tbody>
                        </table>
                    </div>
                </div>`;
              // console.log(table);
              $('#showContent').html(table);
            }
          }
        },
        error: function(error) {
          console.log(error);
        }
      });

    });
  });



  // Manage Expense ******
  // $('document').ready(function () {
  //   $('#manageExpense').click(function (event) {
  //     event.preventDefault();
  //     $('#showsection').html('<div class="card"><h5 class="card-header">Table Basic</h5><div class="table-responsive text-nowrap"><table class="table"><thead><tr><th>Project</th><th>Client</th><th>Users</th><th>Status</th><th>Actions</th></tr></thead><tbody class="table-border-bottom-0"><tr><td><i class="fab fa-angular fa-lg text-danger me-3"></i><strong>Angular Project</strong></td><td>Albert Cook</td><td><ul class="list-unstyled users-list m-0 avatar-group d-flex align-items-center"><li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar avatar-xs pull-up" title="" data-bs-original-title="Lilian Fuller"><img src="../assets/img/avatars/5.png" alt="Avatar" class="rounded-circle"></li><li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar avatar-xs pull-up" title="" data-bs-original-title="Sophia Wilkerson"><img src="../assets/img/avatars/6.png" alt="Avatar" class="rounded-circle"></li><li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar avatar-xs pull-up" title="" data-bs-original-title="Christina Parker"><img src="../assets/img/avatars/7.png" alt="Avatar" class="rounded-circle"></li></ul></td><td><span class="badge bg-label-primary me-1">Active</span></td><td><div class="dropdown"><button type="button" class="btn p-0 dropdown-toggle hide-arrow show" data-bs-toggle="dropdown" aria-expanded="true"><i class="bx bx-dots-vertical-rounded"></i></button><div class="dropdown-menu show" data-popper-placement="bottom-start" style="position:absolute;inset:0 auto auto 0;margin:0;transform:translate(-50px,27px)"><a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-edit-alt me-1"></i>Edit</a><a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-trash me-1"></i>Delete</a></div></div></td></tr><tr><td><i class="fab fa-react fa-lg text-info me-3"></i><strong>React Project</strong></td><td>Barry Hunter</td><td><ul class="list-unstyled users-list m-0 avatar-group d-flex align-items-center"><li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar avatar-xs pull-up" title="" data-bs-original-title="Lilian Fuller"><img src="../assets/img/avatars/5.png" alt="Avatar" class="rounded-circle"></li><li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar avatar-xs pull-up" title="" data-bs-original-title="Sophia Wilkerson"><img src="../assets/img/avatars/6.png" alt="Avatar" class="rounded-circle"></li><li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar avatar-xs pull-up" title="" data-bs-original-title="Christina Parker"><img src="../assets/img/avatars/7.png" alt="Avatar" class="rounded-circle"></li></ul></td><td><span class="badge bg-label-success me-1">Completed</span></td><td><div class="dropdown"><button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="bx bx-dots-vertical-rounded"></i></button><div class="dropdown-menu"><a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-edit-alt me-2"></i>Edit</a><a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-trash me-2"></i>Delete</a></div></div></td></tr><tr><td><i class="fab fa-vuejs fa-lg text-success me-3"></i><strong>VueJs Project</strong></td><td>Trevor Baker</td><td><ul class="list-unstyled users-list m-0 avatar-group d-flex align-items-center"><li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar avatar-xs pull-up" title="" data-bs-original-title="Lilian Fuller"><img src="../assets/img/avatars/5.png" alt="Avatar" class="rounded-circle"></li><li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar avatar-xs pull-up" title="" data-bs-original-title="Sophia Wilkerson"><img src="../assets/img/avatars/6.png" alt="Avatar" class="rounded-circle"></li><li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar avatar-xs pull-up" title="" data-bs-original-title="Christina Parker"><img src="../assets/img/avatars/7.png" alt="Avatar" class="rounded-circle"></li></ul></td><td><span class="badge bg-label-info me-1">Scheduled</span></td><td><div class="dropdown"><button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="bx bx-dots-vertical-rounded"></i></button><div class="dropdown-menu" style=""><a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-edit-alt me-2"></i>Edit</a><a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-trash me-2"></i>Delete</a></div></div></td></tr><tr><td><i class="fab fa-bootstrap fa-lg text-primary me-3"></i><strong>Bootstrap Project</strong></td><td>Jerry Milton</td><td><ul class="list-unstyled users-list m-0 avatar-group d-flex align-items-center"><li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar avatar-xs pull-up" title="" data-bs-original-title="Lilian Fuller"><img src="../assets/img/avatars/5.png" alt="Avatar" class="rounded-circle"></li><li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar avatar-xs pull-up" title="" data-bs-original-title="Sophia Wilkerson"><img src="../assets/img/avatars/6.png" alt="Avatar" class="rounded-circle"></li><li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar avatar-xs pull-up" title="" data-bs-original-title="Christina Parker"><img src="../assets/img/avatars/7.png" alt="Avatar" class="rounded-circle"></li></ul></td><td><span class="badge bg-label-warning me-1">Pending</span></td><td><div class="dropdown"><button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="bx bx-dots-vertical-rounded"></i></button><div class="dropdown-menu" style=""><a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-edit-alt me-2"></i>Edit</a><a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-trash me-2"></i>Delete</a></div></div></td></tr></tbody></table></div></div>');
  //   });
  // });
</script>
</body>

</html>