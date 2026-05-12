<?php
require_once 'session.php';
require_once 'db.php';
require_once 'functions.php';

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMS Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .sidebar-link.active {
            background: #f1f5f9;
            color: #4f46e5;
            border-right: 4px solid #4f46e5;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-800">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r border-slate-200 flex-shrink-0 hidden md:flex flex-col sticky top-0 h-screen">
            <div class="p-6">
                <a href="#" class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <span class="text-xl font-bold tracking-tight">NexLearn</span>
                </a>
            </div>
            
            <nav class="flex-1 px-4 space-y-1">
                <?php if (isAdmin()): ?>
                    <a href="../admin/dashboard.php" class="sidebar-link flex items-center px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-50 transition-all <?= $current_page == 'dashboard.php' && strpos($_SERVER['PHP_SELF'], '/admin/') !== false ? 'active' : '' ?>">
                        <i class="fas fa-chart-line w-6"></i>
                        <span>Admin Dashboard</span>
                    </a>
                    <a href="../admin/upload-course.php" class="sidebar-link flex items-center px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-50 transition-all <?= $current_page == 'upload-course.php' ? 'active' : '' ?>">
                        <i class="fas fa-plus-circle w-6"></i>
                        <span>Upload Course</span>
                    </a>
                    <a href="../admin/students.php" class="sidebar-link flex items-center px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-50 transition-all <?= $current_page == 'students.php' ? 'active' : '' ?>">
                        <i class="fas fa-users w-6"></i>
                        <span>Students</span>
                    </a>
                    <a href="../student/profile.php" class="sidebar-link flex items-center px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-50 transition-all <?= $current_page == 'profile.php' ? 'active' : '' ?>">
                        <i class="fas fa-user-cog w-6"></i>
                        <span>Admin Profile</span>
                    </a>
                    <a href="../student/dashboard.php" class="sidebar-link flex items-center px-4 py-3 rounded-xl text-indigo-600 bg-indigo-50 font-bold border-r-4 border-indigo-600 transition-all">
                        <i class="fas fa-edit w-6"></i>
                        <span>Edit & Delete</span>
                    </a>
                <?php else: ?>
                    <a href="../student/dashboard.php" class="sidebar-link flex items-center px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-50 transition-all <?= $current_page == 'dashboard.php' && strpos($_SERVER['PHP_SELF'], '/student/') !== false ? 'active' : '' ?>">
                        <i class="fas fa-th-large w-6"></i>
                        <span>My Dashboard</span>
                    </a>
                    <a href="../student/my-learning.php" class="sidebar-link flex items-center px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-50 transition-all <?= $current_page == 'my-learning.php' ? 'active' : '' ?>">
                        <i class="fas fa-play-circle w-6"></i>
                        <span>My Learning</span>
                    </a>
                    <a href="../student/achievements.php" class="sidebar-link flex items-center px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-50 transition-all <?= $current_page == 'achievements.php' ? 'active' : '' ?>">
                        <i class="fas fa-award w-6"></i>
                        <span>Achievements</span>
                    </a>
                    <a href="../student/profile.php" class="sidebar-link flex items-center px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-50 transition-all <?= $current_page == 'profile.php' ? 'active' : '' ?>">
                        <i class="fas fa-user-edit w-6"></i>
                        <span>Profile Settings</span>
                    </a>
                <?php endif; ?>
                
                <a href="../index.php" class="sidebar-link flex items-center px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-50 transition-all <?= $current_page == 'index.php' ? 'active' : '' ?>">
                    <i class="fas fa-search w-6"></i>
                    <span>Browse Courses</span>
                </a>
            </nav>

            <div class="p-4 border-t border-slate-100">
                <a href="../auth/logout.php" class="flex items-center px-4 py-3 rounded-xl text-red-500 hover:bg-red-50 transition-all">
                    <i class="fas fa-sign-out-alt w-6"></i>
                    <span>Logout</span>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <!-- Top Navbar -->
            <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-8 flex-shrink-0 sticky top-0 z-10">
                <div class="flex-1 flex items-center">
                    <div class="relative w-96">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" class="block w-full pl-10 pr-3 py-2 border border-slate-200 rounded-xl leading-5 bg-slate-50 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-1 focus:ring-indigo-500 sm:text-sm transition-all" placeholder="Search for courses, lessons...">
                    </div>
                </div>

                <div class="flex items-center space-x-6">
                    <button class="text-slate-400 hover:text-indigo-600 transition-colors relative">
                        <i class="far fa-bell text-xl"></i>
                        <span class="absolute top-0 right-0 block h-2 w-2 rounded-full bg-red-500 ring-2 ring-white"></span>
                    </button>
                    
                    <a href="../student/profile.php" class="flex items-center space-x-3 border-l pl-6 border-slate-200 hover:opacity-80 transition-opacity group cursor-pointer" title="Click to view and edit profile">
                        <div class="text-right">
                            <p class="text-sm font-semibold text-slate-900 group-hover:text-indigo-600 transition-colors"><?= $_SESSION['name'] ?? 'User' ?></p>
                            <p class="text-xs text-slate-500 capitalize"><?= $_SESSION['role'] ?? 'Student' ?></p>
                        </div>
                        <div class="relative">
                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['name'] ?? 'U') ?>&background=4f46e5&color=fff" class="w-10 h-10 rounded-full border-2 border-white shadow-sm">
                            <span class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-emerald-500 border-2 border-white rounded-full"></span>
                        </div>
                    </a>
                </div>
            </header>

            <!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-8">
