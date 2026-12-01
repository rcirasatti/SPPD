<script>
    var LEVEL = "<?php echo $session['LEVEL']; ?>"
</script>
<aside class="left-sidebar">
    <!-- Sidebar scroll-->
    <div class="scroll-sidebar">
        <!-- User profile -->
        <div class="user-profile">
            <!-- User profile image -->
            <div class="profile-img"> <!-- <img src="<?= base_url();?>assets/images/users/profile.png" alt="user" /> -->
                <!-- this is blinking heartbit-->
                <div class="notify setpos"> <span class="heartbit"></span> <span class="point"></span> </div>
            </div>
            <!-- User profile text-->
            <div class="profile-text">
                <small style="text-transform: lowercase;"><?php echo $session['JABATAN'];?></small>
                <h5><?php echo $session['NAMALENGKAP']; ?></h5>

                <a href="<?= base_url('Welcome/logout');?>" class="" data-toggle="tooltip" title="Logout"><i class="mdi mdi-power"></i></a>
            </div>
        </div>
        <!-- End User profile text-->
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav">
            <ul id="sidebarnav">
                <li class="nav-devider"></li>
                <li> <a href="<?= base_url();?>Welcome" aria-expanded="false"><i class="fa fa-dashboard"></i><span class="hide-menu">Dashboard</span></a>
                    <li> <a class="has-arrow waves-effect waves-dark" href="#" aria-expanded="false"><i class="mdi mdi-table"></i><span class="hide-menu">App SPPD</span></a>
                        <ul aria-expanded="false" class="collapse">
                            <li><a href="<?= base_url();?>Permohonan">Permohonan SPPD</a></li>                  
                            <li><a href="<?= base_url();?>Laporan">Laporan SPPD</a></li>
                        </ul>
                    </li>
                    <!-- ko if : LEVEL  == 'ADMIN'-->
                    <li> <a class="has-arrow waves-effect waves-dark" href="#" aria-expanded="false"><i class="mdi mdi-file"></i><span class="hide-menu">Setting</span></a>
                        <ul aria-expanded="false" class="collapse">
                            <li><a href="<?= base_url();?>Pengguna">Pengguna</a></li>
                            <li><a href="<?= base_url();?>Users">Users</a></li>
                        </ul>
                    </li>
                    <!-- /ko -->

                </ul>
            </nav>
            <!-- End Sidebar navigation -->
        </div>
        <!-- End Sidebar scroll-->
    </aside>
    <!-- ============================================================== -->
    <!-- End Left Sidebar - style you can find in sidebar.scss  -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- Page wrapper  -->
    <!-- ============================================================== -->
    <div class="page-wrapper">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h3 class="text-themecolor">Dashboard</h3>
            </div>
        <!-- <div>
            <button class="right-side-toggle waves-effect waves-light btn-inverse btn btn-circle btn-sm pull-right m-l-10"><i class="ti-settings text-white"></i></button>
        </div> -->
    </div>

    <div class="container-fluid">
