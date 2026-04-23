
<?php
session_start();
$id = $_SESSION['user'];
if (isset($_SESSION['username'])) { ?>


<!DOCTYPE html>
<html
    lang="en"
    class="light-style layout-menu-fixed"
    dir="ltr"
    data-theme="theme-default"
    data-assets-path="assets/"
    data-template="vertical-menu-template-free">
    <title>Remitence</title>

    <head>
    <?php include "lib/head.php" ?>
    </head>

    <?php include 'config/SYD_Class.php';
    $coder = new sydClass();
    ?>

    <body >
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">

        <!-- Menu -->
            <?php include "lib/sidebar.php" ?>
        <!-- / Menu -->

        <!-- Layout container -->
        <div class="layout-page">

        <!-- Navbar -->
            <?php include "lib/navbar.php" ?>
        <!-- / Navbar -->

            <!-- Content wrapper -->
            <div class="content-wrapper">

            <!-- Content -->

            <div class="tab-content" id="mytabContent">

                <?php include "mydata/home.php" ?>

                </div>

            <!-- / Content -->


            <!-- Footer -->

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



</body>
</html>

 <!-- Core JS -->
 <?php   include "mydata/script.php" ?>
    <!-- Core JS -->

    <!-- model -->
     <?php  include "mydata/model.php" ?>
     <!-- model -->

     <?php  include "mydata/events.php" ?>

<script>
  // $('#mainsection').click(function(){
  //  $('.nav-link ').removeClass('active');
  //  $(this).addclass('active');
  // })

  $(".nav-link").click(function() {
    $(".nav-link").removeClass("active");
    $(this).addClass('active');
  })
</script>

<?php  }
else{
    header('Location: login.php');
}
?>


