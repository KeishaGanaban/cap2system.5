
<?php
  include('assets/inc/config.php');
  include('assets/inc/checklogin.php');
  check_login();
  $pat_id = $_SESSION['pat_id'];
  $pat_number = $_SESSION['pat_number'];
?>

<!DOCTYPE html>
    <html lang="en">

    <?php include('assets/inc/head.php');?>

    <body>

        <!-- Begin page -->
        <div id="wrapper">

            <!-- Topbar Start -->
             <?php include("assets/inc/nav.php");?>
            <!-- end Topbar -->

            <!-- ========== Left Sidebar Start ========== -->
                <?php include("assets/inc/sidebar.php");?>
            <!-- Left Sidebar End -->

            <!-- ============================================================== -->
            <!-- Start Page Content here -->
            <!-- ============================================================== -->

            <!--Get Details Of A Single User And Display Them Here-->
            <?php
                $pat_number = $_SESSION['pat_number'];

                $ret = "SELECT * FROM his_patients WHERE pat_number = ?";
                $stmt = $mysqli->prepare($ret);
                $stmt->bind_param('s', $pat_number); // 's' for string, not 'i'
                $stmt->execute();
                $res = $stmt->get_result();

                while ($row = $res->fetch_object()) {
                    // display info
                

            ?>
            <div class="content-page">
                <div class="content">

                    <!-- Start Content-->
                    <div class="container-fluid">

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box">
                                    <h4 class="page-title"><?php echo $row->pat_fname;?> <?php echo $row->pat_lname;?>'s Profile</h4>
                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-lg-6 col-xl-6">
                                <div class="card-box text-center">
                                    <img src="../police/assets/images/users/<?php echo $row->pat_dpic;?>" class="rounded-circle avatar-lg img-thumbnail"
                                        alt="profile-image">

                                    
                                    <div class="text-centre mt-3">
                                        
                                        <p class="text-muted mb-2 font-13"><strong>Full Name :</strong> <span class="ml-2"><?php echo $row->pat_fname;?> <?php echo $row->pat_lname;?></span></p>
                                       <p class="text-muted mb-2 font-13"><strong>Rank/Position :</strong> <span class="ml-2"><?php echo $row->pat_position;?></span></p>
                                        <p class="text-muted mb-2 font-13"><strong>Account Code :</strong> <span class="ml-2"><?php echo $row->pat_number;?></span></p>
                                        <p class="text-muted mb-2 font-13"><strong>Email :</strong> <span class="ml-2"><?php echo $row->pat_email;?></span></p>


                                    </div>

                                </div> <!-- end card-box -->

                            </div> <!-- end col-->
                            <!--Vitals-->
                            <div class="col-lg-6 col-xl-6">
                                <div class="table-responsive">
                                    <table class="table table-borderless mb-0">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Body Temperature</th>
                                                <th>Heart Rate/Pulse</th>
                                                <th>Respiratory Rate</th>
                                                <th>Blood Pressure</th>
                                                <th>Date Recorded</th>
                                            </tr>
                                        </thead>
                                        <?php
                                            $vit_pat_number = $_SESSION['pat_number'];
                                            $ret = "SELECT * FROM his_vitals WHERE vit_pat_number = ?";
                                            $stmt = $mysqli->prepare($ret);
                                            $stmt->bind_param('s', $vit_pat_number);
                                            $stmt->execute();
                                            $vitals = $stmt->get_result();
                                        ?>
                                            <tbody>
                                                <?php while ($v = $vitals->fetch_object()) { ?>
                                                <tr>
                                                    <td><?php echo $v->vit_bodytemp; ?>°C</td>
                                                    <td><?php echo $v->vit_heartpulse; ?> BPM</td>
                                                    <td><?php echo $v->vit_resprate; ?> bpm</td>
                                                    <td><?php echo $v->vit_bloodpress; ?> mmHg</td>
                                                    <td><?php echo date("Y-m-d", strtotime($v->vit_daterec)); ?></td>
                                                </tr>
                                                <?php } ?>
                                            </tbody>

                                        <?php }?>
                                    </table>
                                    </div>
                                </div> <!-- end col-->
                        </div>
                        <!-- end row-->

                    </div> <!-- container -->

                </div> <!-- content -->

                <!-- Footer Start -->
                <?php include('assets/inc/footer.php');?>
                <!-- end Footer -->

            </div>

            <!-- ============================================================== -->
            <!-- End Page content -->
            <!-- ============================================================== -->


        </div>
        <!-- END wrapper -->

        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <!-- Vendor js -->
        <script src="assets/js/vendor.min.js"></script>

        <!-- App js -->
        <script src="assets/js/app.min.js"></script>

    </body>


</html>