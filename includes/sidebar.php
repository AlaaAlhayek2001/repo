<nav class="ts-sidebar">
    <ul class="ts-sidebar-menu">

        <?php 
        // Ensure config.php (where _t() is defined) is included in your main page *before* including sidebar.php
        if(isset($_SESSION['id'])) { 
        ?> 
            <li class="ts-label"><?php echo _t('main'); ?></li> 
            <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> <?php echo _t('dashboard'); ?></a></li>
            <li><a href="my-profile.php"><i class="fa fa-user"></i> <?php echo _t('my_profile'); ?></a></li>
            <li><a href="change-password.php"><i class="fa fa-key"></i> <?php echo _t('change_password'); ?></a></li>
            <li><a href="book-hostel.php"><i class="fa fa-bed"></i> <?php echo _t('book_hostel'); ?></a></li>
            <li><a href="room-details.php"><i class="fa fa-info-circle"></i> <?php echo _t('room_details'); ?></a></li>
            <li><a href="access-log.php"><i class="fa fa-history"></i> <?php echo _t('access_log'); ?></a></li>
            <li><a href="change-language.php"><i class="fa fa-language"></i> <?php echo _t('change_language'); ?></a></li>
            
            <li><a href="#"><i class="fa fa-ticket"></i> <?php echo _t('gate_pass'); ?></a>
                <ul>
                    <li><a href="request-gatepass.php"><?php echo _t('request_gatepass'); ?></a></li>
                    <li><a href="view-gatepass.php"><?php echo _t('view_gatepass_status'); ?></a></li>
                </ul>
            </li>

            <li><a href="hostel-details.php"><i class="fa fa-building"></i> <?php echo _t('hostels'); ?></a></li>

        <?php 
        } else { 
        ?>
            <li class="ts-label"><?php echo _t('menu'); ?></li>
            <li><a href="index.php"><i class="fa fa-sign-in"></i> <?php echo _t('user_login'); ?></a></li>
            <li><a href="registration.php"><i class="fa fa-user-plus"></i> <?php echo _t('user_registration'); ?></a></li>
            <li><a href="admin"><i class="fa fa-user-secret"></i> <?php echo _t('admin_login'); ?></a></li>
            <li><a href="change-language.php"><i class="fa fa-language"></i> <?php echo _t('change_language'); ?></a></li>
        <?php 
        } 
        ?>

</ul>
</nav>