<!-- Side bar and all css here /////////////////////////////////////////////////////// -->
<?php include(APPPATH . 'views/templates/sidebar.php'); ?>

<div class="layout-page">
  <!-- Seacrh bar and profile section here //////////////////////////////////////////////////-->
  <?php include(APPPATH . 'views/templates/header.php'); ?>

  <div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
      <div class="row" id="showsection">
        <?php if ($this->session->flashdata('success_msg')) { ?>
          <div class="alert alert-success alert-dismissible" role="alert">
            <?= $this->session->flashdata('success_msg'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        <?php } ?>

      </div>
      <div class="row">
        <h1>
        </h1>

        <div class="row">
          <div class="col-lg-4 col-md-12 col-6 mb-4">
            <div class="card">
              <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                  <div class="avatar flex-shrink-0">

                  </div>

                </div>
                <span class="fw-semibold d-block mb-1">Total Expense</span>
                <h3 class="card-title mb-2">Rs.
                  <?php echo ($totalexp !== '') ? $totalexp['ExpenseCost'] : ''; ?>
                </h3>
                <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> +72.80%</small>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-12 col-6 mb-4">
            <div class="card">
              <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                  <div class="avatar flex-shrink-0">

                  </div>

                </div>
                <span class="fw-semibold d-block mb-1">Today Expense</span>
                <h3 class="card-title mb-2"> Rs.
                  <?php echo ($todayexp !== '') ? $todayexp['ExpenseCost'] : ''; ?>
                </h3>
                <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> +72.80%</small>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-12 col-6 mb-4">
            <div class="card">
              <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                  <div class="avatar flex-shrink-0">

                  </div>

                </div>
                <span class="fw-semibold d-block mb-1">Yesterday Expense</span>
                <h3 class="card-title mb-2">
                  Rs.
                  <?php echo ($yesterdayexp !== '') ? $yesterdayexp['ExpenseCost'] : ''; ?>
                </h3>
                <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> +72.80%</small>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-4 col-md-12 col-6 mb-4">
            <div class="card">
              <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                  <div class="avatar flex-shrink-0">

                  </div>

                </div>
                <span class="fw-semibold d-block mb-1">Last 7 Day's Expense</span>
                <h3 class="card-title mb-2">
                  Rs.
                  <?php echo ($lastSevenDayExp !== '') ? $lastSevenDayExp['ExpenseCost'] : ''; ?>
                </h3>
                <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> +72.80%</small>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-12 col-6 mb-4">
            <div class="card">
              <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                  <div class="avatar flex-shrink-0">

                  </div>

                </div>
                <span class="fw-semibold d-block mb-1">Last 30 day's Expense</span>
                <h3 class="card-title mb-2"> Rs.
                  <?php echo ($lastThirtyDayExp !== '') ? $lastThirtyDayExp['ExpenseCost'] : ''; ?>
                </h3>
                <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> +72.80%</small>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-12 col-6 mb-4">
            <div class="card">
              <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                  <div class="avatar flex-shrink-0">

                  </div>

                </div>
                <span class="fw-semibold d-block mb-1">Current Year Expense</span>
                <h3 class="card-title mb-2"> Rs.
                  <?php echo ($currentYearExp !== '') ? $currentYearExp['ExpenseCost'] : ''; ?>
                </h3>
                <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> +72.80%</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <!-- footer and all scripts here  //////////////////////////////////////////////////-->
    <?php include(APPPATH . 'views/templates/footer.php'); ?>