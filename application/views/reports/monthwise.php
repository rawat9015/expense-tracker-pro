 <!-- Side bar and all css here /////////////////////////////////////////////////////// -->
 <?php include(APPPATH . 'views/templates/sidebar.php'); ?>

 <div class="layout-page">
     <!-- Seacrh bar and profile section here //////////////////////////////////////////////////-->
     <?php include(APPPATH . 'views/templates/header.php'); ?>

     <div class="content-wrapper">
         <div class="container-xxl flex-grow-1 container-p-y">
             <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Reports /</span> Month Wise</h4>

             <div class="row" id="showMonthContent">
                 <div class="col-xxl">
                     <div class="card mb-4">

                         <div class="card-body">
                             <form method="post" id="monthwiseReport">
                                 <div class="row mb-3">
                                     <label class="col-sm-2 col-form-label">From Date</label>
                                     <div class="col-sm-10">
                                         <div class="input-group input-group-merge">
                                             <span id="basic-icon-default-fullname2" class="input-group-text"><i
                                                     class="bx bx-calendar"></i></span>
                                             <input name="fromDate" type="date" class="form-control" placeholder="">
                                         </div>
                                         <span class="error" id="from_Date"></span>
                                     </div>
                                 </div>
                                 <div class="row mb-3">
                                     <label class="col-sm-2 col-form-label">To Date</label>
                                     <div class="col-sm-10">
                                         <div class="input-group input-group-merge">
                                             <span id="basic-icon-default-fullname2" class="input-group-text"><i
                                                     class="bx bx-calendar"></i></span>
                                             <input name="toDate" type="date" class="form-control" placeholder="">
                                         </div>
                                         <span class="error" id="to_Date"></span>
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