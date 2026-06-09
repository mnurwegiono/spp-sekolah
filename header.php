<?php
require_once 'config.php';
require_once 'auth.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' - ' : '' ?>PAUD Mandiri</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <!-- Custom CSS to preserve branding from DESIGN.md -->
    <style>
        :root {
            --bs-primary: #13293d;
            --bs-primary-rgb: 19, 41, 61;
            --primary-navy: #13293d;
            --secondary-teal: #006b58;
            --teal-light: #6df6d4;
            --bg-neutral: #f8fafb;
            --border-light: #e2e8f0;
            --surface-card: #ffffff;
            --text-main: #191c1d;
            --text-muted: #43474c;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-neutral);
            color: var(--text-main);
            overflow-x: hidden;
        }

        .btn-primary {
            background-color: var(--primary-navy);
            border-color: var(--primary-navy);
        }
        .btn-primary:hover, .btn-primary:focus {
            background-color: #0d1e2e;
            border-color: #0d1e2e;
        }

        .btn-success {
            background-color: var(--secondary-teal);
            border-color: var(--secondary-teal);
        }
        .btn-success:hover, .btn-success:focus {
            background-color: #005646;
            border-color: #005646;
        }

        .bg-primary-navy {
            background-color: var(--primary-navy) !important;
        }

        .bg-secondary-teal {
            background-color: var(--secondary-teal) !important;
        }

        .text-primary-navy {
            color: var(--primary-navy) !important;
        }

        .text-secondary-teal {
            color: var(--secondary-teal) !important;
        }

        /* Layout styles */
        #wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }

        #sidebar {
            min-width: 240px;
            max-width: 240px;
            background-color: var(--primary-navy);
            color: #ffffff;
            min-height: 100vh;
            transition: all 0.3s;
            position: fixed;
            z-index: 1000;
        }

        #content {
            width: 100%;
            padding-left: 240px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }

        .sidebar-header {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-menu {
            padding: 1rem 0;
            list-style: none;
            margin: 0;
        }

        .sidebar-menu li a {
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: #c3c6cd;
            text-decoration: none;
            transition: all 0.2s;
            border-left: 4px solid transparent;
        }

        .sidebar-menu li a:hover, .sidebar-menu li.active a {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.05);
        }

        .sidebar-menu li.active a {
            border-left-color: var(--teal-light);
            background-color: rgba(255, 255, 255, 0.1);
        }

        /* Cards and table customization */
        .card {
            border: 1px solid var(--border-light);
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
            border-radius: 0.5rem;
        }

        .table thead {
            background-color: #f1f5f9;
        }
        
        .badge-pill {
            border-radius: 50rem;
            padding: 0.35em 0.65em;
        }
    </style>
</head>
<body>
<div id="wrapper">
