<?php 
// Ensure config.php (where _t() is defined) is included in your main page *before* including header.php

// Check if the user is logged in
if (isset($_SESSION['id']) && $_SESSION['id']) { 
?>
    <div class="brand clearfix main-header">

        <div class="header-left">
            <span class="menu-btn"><i class="fa fa-bars"></i></span>
            <ul class="ts-profile-nav">
                <li class="ts-account">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <img src="img/ts-avatar.jpg" class="ts-avatar hidden-side" alt=""> <?php echo _t('account'); ?> <i class="fa fa-angle-down hidden-side"></i>
                    </a>
                    <ul class="dropdown-menu"> <li><a href="my-profile.php"><?php echo _t('my_profile'); ?></a></li>
                        <li><a href="logout.php"><?php echo _t('logout'); ?></a></li>
                    </ul>
                </li>
            </ul>
        </div>

        <div class="header-center">
            <img src="img/parul_logo.png" alt="Parul University Logo" class="header-logo">
        </div>

        <div class="header-right">
        </div>

    </div>

<?php
} else { 
?>
    <div class="brand clearfix main-header">

        <div class="header-left">
            <span class="menu-btn"><i class="fa fa-bars"></i></span>
        </div>

        <div class="header-center">
            <img src="img/parul_logo.png" alt="Parul University Logo" class="header-logo">
        </div>

        <div class="header-right">
        </div>

    </div>
<?php 
} 
?>