<!-- Side bar and all css here /////////////////////////////////////////////////////// -->
<?php include(APPPATH . 'views/templates/sidebar.php'); ?>

<div class="layout-page">
    <!-- Seacrh bar and profile section here //////////////////////////////////////////////////-->
    <?php include(APPPATH . 'views/templates/header.php'); ?>

    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Expenses/</span> Manage Expense</h4>

            <div class="row" id="showContent">
                <div class="card">
                    <h5 class="card-header">Expense Table</h5>

                    <div class="table-responsive text-nowrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>S.no</th>
                                    <th>Expense item</th>
                                    <th>Expense Cost</th>
                                    <th>Expense Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                <?php
                                $sno = 1;
                                // print_r()
                                foreach ($data as $row) {
                                    ?>
                                    <tr>
                                        <td><i class="fab fa-react fa-lg text-info me-3"></i> <strong>
                                                <?= $sno; ?>
                                            </strong>
                                        </td>
                                        <td>
                                            <?= $row['ExpenseItem']; ?>
                                        </td>
                                        <td>
                                            <?= $row['ExpenseCost']; ?>
                                        </td>
                                        <td><span class="badge bg-label-success me-1">
                                                <?= $row['ExpenseDate']; ?>
                                            </span></td>
                                        <td>
                                            <div class="dropdown">
                                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                    data-bs-toggle="dropdown">
                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item showEdit" data-id="<?= $row['ID']; ?>"><i
                                                            class="bx bx-edit-alt me-2"></i> Edit</a>
                                                    <a class="dropdown-item deleteExp" data-delid="<?= $row['ID']; ?>"><i
                                                            class="bx bx-trash me-2"></i> Delete</a>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php $sno++;
                                } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <!-- footer and all scripts here  //////////////////////////////////////////////////-->
        <?php include(APPPATH . 'views/templates/footer.php'); ?>