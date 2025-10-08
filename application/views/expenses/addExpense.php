<!-- Side bar and all css here /////////////////////////////////////////////////////// -->
<?php include(APPPATH . 'views/templates/sidebar.php'); ?>

<div class="layout-page">
    <!-- Seacrh bar and profile section here //////////////////////////////////////////////////-->
    <?php include(APPPATH . 'views/templates/header.php'); ?>

    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Expenses /</span> Add Expense</h4>

            <div class="row">
                <div class="col-xxl">
                    <div class="card mb-4">

                        <div class="card-body">
                            <form method="post" id="addExpenses">
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Date</label>
                                    <div class="col-sm-10">
                                        <div class="input-group input-group-merge">
                                            <span id="basic-icon-default-fullname2" class="input-group-text"><i
                                                    class="bx bx-calendar"></i></span>
                                            <input name="expDate" type="date" class="form-control" placeholder="">
                                        </div>
                                        <span class="error" id="Expense_Date"></span>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Item</label>
                                    <div class="col-sm-10">
                                        <div class="input-group input-group-merge">
                                            <span id="basic-icon-default-company2" class="input-group-text"><i
                                                    class="bx bx-check-square"></i></span>
                                            <input name="itemName" type="text" class="form-control"
                                                placeholder="Enter Item Name">
                                        </div>
                                        <span class="error" id="Item_Name"></span>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Cost</label>
                                    <div class="col-sm-10">
                                        <div class="input-group input-group-merge">
                                            <span class="input-group-text"><i class="bx bx-money"></i></span>
                                            <input name="expCost" type="text" id="basic-icon-default-email"
                                                class="form-control" placeholder="Cost">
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
                </div>
            </div>
        </div>

        <!-- Footer -->
        <!-- footer and all scripts here  //////////////////////////////////////////////////-->
        <?php include(APPPATH . 'views/templates/footer.php'); ?>