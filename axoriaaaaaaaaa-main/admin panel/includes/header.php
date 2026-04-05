<?php
// Include the security check to ensure only admins can access these pages
include_once 'auth_check.php';

// Include the database connection from the root directory
include_once '../db.php';

function getPageTitle($default = "Admin Panel") {
    return isset($GLOBALS['pageTitle']) ? $GLOBALS['pageTitle'] . " | Admin Panel" : $default;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo getPageTitle(); ?></title>
    <link rel="stylesheet" href="style.css">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="admin-layout">
