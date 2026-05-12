<?php
require_once 'includes/db.php';
require_once 'includes/session.php';
require_once 'includes/functions.php';

$courses = fetchAll("SELECT c.*, u.name as instructor, 
                    (SELECT COUNT(*) FROM lessons l WHERE l.course_id = c.id) as lesson_count,
                    (SELECT AVG(rating) FROM ratings r WHERE r.course_id = c.id) as avg_rating
                    FROM courses c 
                    JOIN users u ON c.created_by = u.id 
                    ORDER BY c.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NexLearn | Online Learning Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#f8fafc]">
    <!-- Navbar -->
    <nav class="bg-white border-b border-slate-100 px-8 h-20 flex items-center justify-between sticky top-0 z-50">
        <div class="flex items-center space-x-12">
            <a href="index.php" class="flex items-center space-x-2">
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <span class="text-xl font-bold tracking-tight">NexLearn</span>
            </a>
            <div class="hidden md:flex items-center space-x-8 text-sm font-semibold text-slate-600 relative">
                <!-- Categories Dropdown Trigger -->
                <div class="relative group">
                    <button onclick="toggleCategoriesMenu()" class="hover:text-indigo-600 flex items-center gap-1.5 focus:outline-none py-2 cursor-pointer">
                        <span>Categories</span>
                        <i class="fas fa-chevron-down text-[10px] transition-transform duration-300 group-hover:rotate-180"></i>
                    </button>
                    <!-- Floating Mega Menu -->
                    <div id="mega-categories" class="absolute left-0 top-full mt-2 w-80 bg-white rounded-2xl shadow-2xl border border-slate-100 p-4 grid grid-cols-1 gap-1 hidden z-50 animate-fade-in">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest px-3 py-1 block">Curriculum Paths</span>
                        <a href="index.php?cat=Web" onclick="alert('Filtered path: High-Performance Web Development curations.')" class="px-3 py-2.5 rounded-xl hover:bg-slate-50 flex items-center justify-between group/item transition-colors">
                            <span class="text-slate-700 font-bold group-hover/item:text-indigo-600 text-xs">🌐 Web Development</span>
                            <span class="text-[10px] bg-indigo-50 text-indigo-600 font-extrabold px-2 py-0.5 rounded-full">12 Bundles</span>
                        </a>
                        <a href="index.php?cat=Business" onclick="alert('Filtered path: Agile Engineering & Executive Management.')" class="px-3 py-2.5 rounded-xl hover:bg-slate-50 flex items-center justify-between group/item transition-colors">
                            <span class="text-slate-700 font-bold group-hover/item:text-indigo-600 text-xs">💼 Business Operations</span>
                            <span class="text-[10px] bg-slate-100 text-slate-600 font-extrabold px-2 py-0.5 rounded-full">8 Bundles</span>
                        </a>
                        <a href="index.php?cat=Design" onclick="alert('Filtered path: Modern Interface & Architecture Paradigms.')" class="px-3 py-2.5 rounded-xl hover:bg-slate-50 flex items-center justify-between group/item transition-colors">
                            <span class="text-slate-700 font-bold group-hover/item:text-indigo-600 text-xs">🎨 UI/UX Design Systems</span>
                            <span class="text-[10px] bg-slate-100 text-slate-600 font-extrabold px-2 py-0.5 rounded-full">5 Bundles</span>
                        </a>
                        <a href="index.php?cat=Finance" onclick="alert('Filtered path: Global Economics & FinTech Modeling.')" class="px-3 py-2.5 rounded-xl hover:bg-slate-50 flex items-center justify-between group/item transition-colors">
                            <span class="text-slate-700 font-bold group-hover/item:text-indigo-600 text-xs">📊 Financial Strategies</span>
                            <span class="text-[10px] bg-slate-100 text-slate-600 font-extrabold px-2 py-0.5 rounded-full">6 Bundles</span>
                        </a>
                    </div>
                </div>

                <a href="#teach-modal" onclick="showTeachModal()" class="hover:text-indigo-600 flex items-center gap-1 transition-colors">
                    <span>Teach on NexLearn</span>
                    <span class="w-1.5 h-1.5 bg-indigo-600 rounded-full animate-ping"></span>
                </a>

                <a href="#business-modal" onclick="showBusinessModal()" class="hover:text-indigo-600 flex items-center gap-1 transition-colors">
                    <span>NexLearn Business</span>
                    <span class="bg-amber-50 text-amber-600 border border-amber-200 text-[9px] font-extrabold px-1.5 py-0.5 rounded uppercase">B2B</span>
                </a>
            </div>
        </div>
        
        <div class="flex items-center space-x-4">
            <?php if (isLoggedIn()): ?>
                <a href="<?= isAdmin() ? 'admin/dashboard.php' : 'student/dashboard.php' ?>" class="px-6 py-2.5 bg-indigo-600 text-white rounded-xl font-bold text-sm shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition-all">My Dashboard</a>
            <?php else: ?>
                <a href="auth/login.php" class="text-slate-600 font-bold text-sm hover:text-indigo-600">Sign In</a>
                <a href="auth/register.php" class="px-6 py-2.5 bg-indigo-600 text-white rounded-xl font-bold text-sm shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition-all">Sign Up</a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="relative bg-white pt-24 pb-32 overflow-hidden">
        <div class="max-w-7xl mx-auto px-8 relative z-10">
            <div class="max-w-2xl">
                <h1 class="text-6xl font-extrabold text-slate-900 leading-tight">Master New Skills <br><span class="text-indigo-600">Anytime, Anywhere.</span></h1>
                <p class="text-slate-500 text-xl mt-6 leading-relaxed">Join over 15 million learners and start your journey today. High-quality courses designed by industry experts.</p>
                <div class="mt-10 flex items-center space-x-4">
                    <div class="relative w-96 shadow-2xl shadow-indigo-100">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" class="block w-full pl-12 pr-4 py-4 rounded-2xl border-none bg-slate-50 ring-1 ring-slate-100 focus:ring-2 focus:ring-indigo-500 outline-none transition-all" placeholder="What do you want to learn?">
                    </div>
                    <button class="bg-indigo-600 text-white px-8 py-4 rounded-2xl font-bold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-200">Search</button>
                </div>
            </div>
        </div>
        <!-- Decorative blobs -->
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-[600px] h-[600px] bg-indigo-50 rounded-full blur-3xl opacity-50"></div>
    </header>

    <!-- Categories -->
    <section class="max-w-7xl mx-auto px-8 -mt-16 relative z-20">
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
            <?php 
            $cats = ['Web Dev', 'Business', 'Finance', 'Design', 'IT & Software', 'Marketing'];
            $icons = ['code', 'briefcase', 'chart-pie', 'paint-brush', 'server', 'bullhorn'];
            foreach($cats as $i => $cat): ?>
            <div class="bg-white p-6 rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-50 text-center hover:transform hover:-translate-y-2 transition-all cursor-pointer group">
                <div class="w-12 h-12 bg-slate-50 text-slate-400 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:bg-indigo-50 group-hover:text-indigo-600 transition-all">
                    <i class="fas fa-<?= $icons[$i] ?> text-xl"></i>
                </div>
                <span class="text-sm font-bold text-slate-700"><?= $cat ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </section>



    <!-- Browse Categories Section -->
    <section class="max-w-7xl mx-auto px-8 py-16">
        <div class="flex items-center justify-between mb-10">
            <div>
                <h2 class="text-3xl font-bold text-slate-900">Explore Top Categories</h2>
                <p class="text-slate-500 mt-2">Discover professional masterclasses across critical industry domains.</p>
            </div>
            <a href="#" class="text-sm font-bold text-indigo-600 hover:underline">View All Paths</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-6">
            <?php 
            $cats = [
                ['name' => 'Web Development', 'icon' => 'fa-code', 'color' => 'indigo'],
                ['name' => 'Business', 'icon' => 'fa-chart-pie', 'color' => 'blue'],
                ['name' => 'Finance', 'icon' => 'fa-coins', 'color' => 'emerald'],
                ['name' => 'Design', 'icon' => 'fa-palette', 'color' => 'rose'],
                ['name' => 'IT & Software', 'icon' => 'fa-server', 'color' => 'slate'],
                ['name' => 'Marketing', 'icon' => 'fa-bullhorn', 'color' => 'amber']
            ];
            
            // Fetch real counts from DB
            $counts_raw = fetchAll("SELECT category, COUNT(*) as c FROM courses GROUP BY category");
            $counts = [];
            foreach($counts_raw as $cr) $counts[$cr['category']] = $cr['c'];

            foreach ($cats as $c): 
                $count = $counts[$c['name']] ?? 0;
            ?>
            <div class="group relative bg-white p-6 rounded-3xl border border-slate-100 hover:shadow-2xl hover:shadow-indigo-100 hover:-translate-y-2 transition-all duration-500 cursor-pointer overflow-hidden">
                <div class="absolute -bottom-4 -right-4 text-6xl text-slate-50 group-hover:text-<?= $c['color'] ?>-50 transition-colors duration-500">
                    <i class="fas <?= $c['icon'] ?>"></i>
                </div>
                <div class="relative z-10 space-y-4">
                    <div class="w-12 h-12 bg-<?= $c['color'] ?>-50 text-<?= $c['color'] ?>-600 rounded-2xl flex items-center justify-center text-xl transition-transform group-hover:scale-110">
                        <i class="fas <?= $c['icon'] ?>"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-sm"><?= $c['name'] ?></h4>
                        <p class="text-[10px] text-slate-400 font-bold uppercase mt-1 tracking-wider"><?= $count ?> Courses Published</p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Top Courses Section -->
    <section class="max-w-7xl mx-auto px-8 py-12">
        <div class="flex items-center justify-between mb-12">
            <h2 class="text-3xl font-extrabold text-slate-900">Recommended for you</h2>
            <div class="flex space-x-2">
                <button class="p-3 rounded-full bg-white shadow-md text-slate-400 hover:text-indigo-600 transition-all"><i class="fas fa-chevron-left"></i></button>
                <button class="p-3 rounded-full bg-white shadow-md text-slate-400 hover:text-indigo-600 transition-all"><i class="fas fa-chevron-right"></i></button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php foreach($courses as $course): ?>
            <div class="bg-white rounded-[2.5rem] overflow-hidden shadow-xl shadow-slate-200/30 border border-slate-50 group hover:shadow-2xl hover:shadow-indigo-100 transition-all duration-500">
                <div class="h-48 relative overflow-hidden">
                    <img src="<?= $course['thumbnail'] ?: 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=600' ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    <div class="absolute top-4 left-4">
                        <span class="bg-white/90 backdrop-blur-md px-3 py-1 rounded-full text-[10px] font-bold text-indigo-600 uppercase tracking-wider"><?= $course['category'] ?></span>
                    </div>
                </div>
                <div class="p-8">
                    <h3 class="font-bold text-slate-900 text-lg leading-snug group-hover:text-indigo-600 transition-colors h-14 overflow-hidden mb-2"><?= $course['title'] ?></h3>
                    <p class="text-slate-400 text-xs font-medium mb-4">By <span class="text-slate-600 font-bold"><?= $course['instructor'] ?></span></p>
                    
                    <div class="flex items-center space-x-1 mb-6">
                        <div class="flex text-yellow-400 text-xs">
                            <?php 
                            $rating = round($course['avg_rating'] ?: 0);
                            for($i=1; $i<=5; $i++) echo '<i class="'.($i<=$rating?'fas':'far').' fa-star"></i>'; 
                            ?>
                        </div>
                        <span class="text-xs font-bold text-slate-400">(<?= number_format($course['avg_rating'] ?: 0, 1) ?>)</span>
                    </div>

                    <div class="flex items-center justify-between pt-6 border-t border-slate-50">
                        <div class="flex items-center space-x-2">
                            <i class="far fa-clock text-slate-400 text-xs"></i>
                            <span class="text-xs font-bold text-slate-500"><?= $course['lesson_count'] ?> Lessons</span>
                        </div>
                        <a href="student/course-watch.php?id=<?= $course['id'] ?>" class="text-sm font-bold text-indigo-600 flex items-center group-hover:mr-2 transition-all">
                            View Course <i class="fas fa-arrow-right ml-2 text-[10px]"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <footer class="bg-slate-900 text-slate-500 py-16 px-8 mt-24">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-12">
            <div class="col-span-1 md:col-span-2">
                <div class="flex items-center space-x-2 text-white mb-8">
                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <span class="text-xl font-bold tracking-tight">NexLearn</span>
                </div>
                <p class="max-w-md leading-relaxed">Empowering learners worldwide through high-quality education and expert mentorship. Built by engineers, for future engineers.</p>
            </div>
            <div>
                <h4 class="text-white font-bold mb-6">Platform</h4>
                <ul class="space-y-4 text-sm">
                    <li><a href="#" class="hover:text-white transition-colors">About Us</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Courses</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Instructors</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Pricing</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold mb-6">Support</h4>
                <ul class="space-y-4 text-sm">
                    <li><a href="#" class="hover:text-white transition-colors">Help Center</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Terms of Service</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Privacy Policy</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Contact</a></li>
                </ul>
            </div>
        </div>
        <div class="max-w-7xl mx-auto border-t border-slate-800 mt-16 pt-8 text-xs text-center">
            &copy; 2026 NexLearn LMS. All rights reserved. Built with Core PHP & Tailwind CSS.
        </div>
    </footer>
    <!-- Dynamic Modals / Showcases Layer -->
    <div id="teach-modal-layer" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden animate-fade-in">
        <div class="bg-white w-full max-w-lg rounded-3xl p-8 border shadow-2xl relative space-y-6 mx-4">
            <button onclick="document.getElementById('teach-modal-layer').classList.add('hidden')" class="absolute top-6 right-6 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500">
                <i class="fas fa-times"></i>
            </button>
            <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center text-xl font-bold">
                <i class="fas fa-chalkboard-user"></i>
            </div>
            <div>
                <h3 class="text-xl font-extrabold text-slate-900">Become an Instructor Node</h3>
                <p class="text-xs text-slate-500 mt-1">Transform live knowledge repositories into distributed video matrices.</p>
            </div>
            <div class="bg-slate-50 p-4 rounded-2xl border text-xs space-y-2">
                <p class="font-bold text-slate-700">✓ Premium Video Hosting Core Provided</p>
                <p class="font-bold text-slate-700">✓ Real-time royalty analytics telemetry metrics</p>
                <p class="font-bold text-slate-700">✓ Global decentralized edge load routing access</p>
            </div>
            <div class="pt-2">
                <button onclick="alert('Instructor profile node registration logic unlocked!'); document.getElementById('teach-modal-layer').classList.add('hidden');" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs transition-all shadow-md">
                    Initialize Creator Handshake
                </button>
            </div>
        </div>
    </div>

    <div id="business-modal-layer" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden animate-fade-in">
        <div class="bg-white w-full max-w-lg rounded-3xl p-8 border shadow-2xl relative space-y-6 mx-4">
            <button onclick="document.getElementById('business-modal-layer').classList.add('hidden')" class="absolute top-6 right-6 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500">
                <i class="fas fa-times"></i>
            </button>
            <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center text-xl font-bold">
                <i class="fas fa-building-circle-check"></i>
            </div>
            <div>
                <h3 class="text-xl font-extrabold text-slate-900">NexLearn Business Matrices</h3>
                <p class="text-xs text-slate-500 mt-1">Upskill technical organizations at infinite concurrent pipeline speeds.</p>
            </div>
            <div class="p-4 bg-gradient-to-br from-slate-900 to-indigo-950 text-white rounded-2xl text-xs space-y-2.5">
                <p class="font-semibold text-amber-400">⚡ Automated B2B SSO Provisioning</p>
                <p class="text-slate-300">⚡ Immutable activity tracking arrays for executive reporting</p>
                <p class="text-slate-300">⚡ Unmetered team seat licenses starting at $29/node</p>
            </div>
            <div class="pt-2">
                <button onclick="alert('Enterprise matrix deployment protocol triggered.'); document.getElementById('business-modal-layer').classList.add('hidden');" class="w-full py-3 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-xl text-xs transition-all shadow-md">
                    Request Enterprise Whitepaper
                </button>
            </div>
        </div>
    </div>

    <script>
    function toggleCategoriesMenu() {
        const menu = document.getElementById('mega-categories');
        if (menu) menu.classList.toggle('hidden');
    }
    function showTeachModal() {
        const layer = document.getElementById('teach-modal-layer');
        if (layer) layer.classList.remove('hidden');
    }
    function showBusinessModal() {
        const layer = document.getElementById('business-modal-layer');
        if (layer) layer.classList.remove('hidden');
    }
    // Dismiss mega menu clicking outside
    document.addEventListener('click', (e) => {
        const menu = document.getElementById('mega-categories');
        if (menu && !e.target.closest('.group')) {
            menu.classList.add('hidden');
        }
    });
    </script>
</body>
</html>

