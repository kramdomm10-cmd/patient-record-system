<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="<?php echo URLROOT; ?>/css/style.css">
    <title><?php echo SITENAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <nav class="navbar">
        <div class="container">
            <a href="<?php echo URLROOT; ?>" class="brand">
                <i class="fa-solid fa-heart-pulse"></i> <?php echo SITENAME; ?>
            </a>

            <ul>
                <li>
                    <a href="<?php echo URLROOT; ?>/h_882/index" 
                       class="<?php echo (strpos($_SERVER['REQUEST_URI'], 'h_882/index') !== false) ? 'active-link' : ''; ?>">
                       Patients
                    </a>
                </li>

                <li>
                    <a href="<?php echo URLROOT; ?>/h_882/register" 
                       class="<?php echo (strpos($_SERVER['REQUEST_URI'], 'h_882/register') !== false) ? 'active-link' : ''; ?>">
                       Add Patient
                    </a>
                </li>

                <?php if (isset($_SESSION['user_id'])) : ?>
                    <li>
                        <a href="<?php echo URLROOT; ?>/sys_log/logs" 
                           class="<?php echo (strpos($_SERVER['REQUEST_URI'], 'sys_log') !== false) ? 'active-link' : ''; ?>">
                           Audit
                        </a>
                    </li>

                    <li><a href="<?php echo URLROOT; ?>/rep_gen/index">Analytics</a></li>

                    <li>
                        <a href="<?php echo URLROOT; ?>/auth_usr/logout" style="color: #ef4444;">Logout</a>
                    </li>

                <?php else : ?>
                    <li>
                        <a href="<?php echo URLROOT; ?>/auth_usr/login" 
                           class="btn btn-primary <?php echo (strpos($_SERVER['REQUEST_URI'], 'login') !== false) ? 'active-btn' : ''; ?>" 
                           style="padding: 6px 15px; color: white;">
                           Login
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <div class="container main-content">