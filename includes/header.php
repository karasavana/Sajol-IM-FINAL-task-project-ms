<?php
/**
 * Header Template
 * 
 * Includes HTML head, Google Fonts, and top header bar
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProTrack - Project Management System</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="/task-project management system/assets/style.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html, body {
            font-family: 'Inter', sans-serif;
            background-color: #f1f5f9;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="app-container">
        <!-- Top Header Bar -->
        <header class="top-header">
            <div class="header-content">
                <h1 class="page-title">Dashboard</h1>
                <div class="header-right">
                    <span class="user-info">
                        <span class="user-avatar">A</span>
                        <span class="user-name">Admin User</span>
                    </span>
                </div>
            </div>
        </header>
