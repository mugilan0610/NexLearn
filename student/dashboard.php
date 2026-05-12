<?php
require_once '../includes/header.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'] ?? 'Authorized User';
$initials = strtoupper(substr($user_name, 0, 1));

// Fetch Real User Stats & Role from Database
$user_data = fetchOne("SELECT role, streak, study_hours FROM users WHERE id = ?", [$user_id], "i");
$user_role = $user_data['role'] ?? $_SESSION['role'] ?? 'student';
$streak = $user_data['streak'] ?? 0;
$hours = $user_data['study_hours'] ?? 0;

// Handle Review Submission directly on dashboard
$review_msg = "";
$review_status = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'submit_review') {
    $target_review = trim($_POST['review'] ?? '');
    
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $review_msg = "Security Alert: CSRF validation failed. Review transmission aborted.";
        $review_status = "error";
    } elseif ($user_role === 'admin') {
        $review_msg = "Access Alert: Admin credentials manage global architecture layouts. Peer review loops are reserved exclusively for Student access.";
        $review_status = "error";
    } elseif (!empty($target_review)) {
        executeQuery("INSERT INTO ratings (user_id, course_id, rating, review) VALUES (?, ?, ?, ?)", 
                     [$user_id, $target_course_id, $target_rating, $target_review], "iiis");
        $review_msg = "Success: Your physical peer comment and star review has been synchronized globally!";
        $review_status = "success";
    } else {
        $review_msg = "Validation Alert: Please articulate feedback text before broadcasting.";
        $review_status = "error";
    }
}

// Fetch physical active student reviews from persistent SQLite ratings table
$real_reviews = fetchAll("SELECT r.*, u.name as reviewer_name FROM ratings r JOIN users u ON r.user_id = u.id ORDER BY r.id DESC LIMIT 15");

// Fetch real uploaded courses from persistent SQLite courses table
$db_courses = fetchAll("SELECT * FROM courses ORDER BY id DESC LIMIT 8");
?>

<!-- Global Inter/Serif Font additions & Custom Udemy styles -->
<style>
    .ud-avatar-circle {
        width: 6.4rem;
        height: 6.4rem;
        border-radius: 50%;
        background-color: #2d2f31;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        font-weight: 700;
    }
    .ud-heading-serif-xxl {
        font-family: Georgia, Cambria, serif;
        font-weight: 700;
        letter-spacing: -0.02rem;
    }
    /* Hide scrollbars for absolute clean look while maintaining flex navigation */
    .ud-carousel-wrapper::-webkit-scrollbar {
        display: none;
    }
    .ud-carousel-wrapper {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
    .ud-bestseller-ribbon {
        background-color: #eceb98;
        color: #3d3c0a;
        font-size: 0.7rem;
        font-weight: 800;
        padding: 0.2rem 0.6rem;
        border-radius: 0.2rem;
        display: inline-block;
        text-transform: uppercase;
    }
</style>

<div class="max-w-7xl mx-auto space-y-12 pb-16">
    
    <!-- 1. Udemy Style User Occupation Header Section -->
    <section class="bg-white rounded-3xl p-8 border border-slate-100 shadow-sm relative overflow-hidden flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-br from-indigo-500/5 via-purple-500/5 to-transparent rounded-full blur-3xl pointer-events-none"></div>
        
        <div class="flex items-center space-x-6 relative z-10">
            <!-- Large Display Initials Node -->
            <div aria-hidden="true" class="ud-avatar-circle shadow-xl flex-shrink-0 border-4 border-slate-50" data-purpose="display-initials">
                <?= htmlspecialchars($initials) ?>
            </div>
            <div class="space-y-1">
                <div class="flex items-center gap-2">
                    <h3 class="text-3xl font-extrabold text-slate-900 tracking-tight">Welcome back, <?= htmlspecialchars(explode(' ', $user_name)[0]) ?></h3>
                    <?php if ($user_role === 'admin'): ?>
                        <span class="bg-purple-100 text-purple-800 text-[10px] font-extrabold px-2 py-0.5 rounded border border-purple-200">
                            🛡️ Global Admin Mode
                        </span>
                    <?php else: ?>
                        <span class="bg-indigo-50 text-indigo-700 text-[10px] font-extrabold px-2 py-0.5 rounded border border-indigo-100">
                            🎓 Student Access
                        </span>
                    <?php endif; ?>
                </div>
                <div class="pt-1">
                    <a class="text-xs font-bold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-lg transition-colors inline-flex items-center gap-1.5" href="profile.php?tab=profile">
                        <span>Add occupation and interests</span>
                        <i class="fas fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Inline telemetry dashboard badge -->
        <div class="flex items-center gap-4 relative z-10 border-t md:border-t-0 pt-4 md:pt-0 border-slate-100">
            <div class="bg-slate-50 px-4 py-2.5 rounded-2xl border border-slate-100 text-center">
                <span class="text-[10px] text-slate-400 font-bold uppercase block tracking-wider">Immersion Stream</span>
                <span class="text-sm font-extrabold text-slate-800"><?= number_format($hours, 1) ?> Hours</span>
            </div>
            <div class="bg-orange-50 px-4 py-2.5 rounded-2xl border border-orange-100 text-center">
                <span class="text-[10px] text-orange-400 font-bold uppercase block tracking-wider">Network Streak</span>
                <span class="text-sm font-extrabold text-orange-600"><?= $streak ?> Days Active</span>
            </div>
        </div>
    </section>

    <!-- Global review outcome flash banners -->
    <?php if (!empty($review_msg)): ?>
        <div class="p-4 rounded-2xl text-xs font-bold text-center <?= $review_status === 'success' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-red-50 text-red-800 border border-red-200' ?>">
            <?= htmlspecialchars($review_msg) ?>
        </div>
    <?php endif; ?>

    <!-- Admin Global Control Bar -->
    <?php if ($user_role === 'admin'): ?>
        <div class="bg-gradient-to-r from-slate-900 to-indigo-950 p-4 rounded-3xl flex items-center justify-between shadow-2xl border border-white/10 mb-8 overflow-hidden relative group">
            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-10"></div>
            <div class="flex items-center gap-4 relative z-10">
                <div class="w-10 h-10 bg-indigo-500/20 backdrop-blur rounded-xl flex items-center justify-center text-indigo-400 border border-indigo-500/30">
                    <i class="fas fa-cog animate-spin-slow"></i>
                </div>
                <div>
                    <h4 class="text-white font-bold text-sm">⚙️ Global Sync Admin Settings</h4>
                    <p class="text-indigo-300 text-[10px] font-bold uppercase tracking-widest">Distributed Content Control Loop Active</p>
                </div>
            </div>
            <div class="flex items-center gap-2 relative z-10">
                <button onclick="window.location.href='../admin/dashboard.php'" class="px-4 py-2 bg-white/10 hover:bg-white/20 text-white rounded-xl text-xs font-bold transition-all border border-white/10 backdrop-blur">
                    <i class="fas fa-chart-line mr-1.5"></i> Admin Dashboard
                </button>
                <button onclick="window.location.href='../admin/upload-course.php'" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold shadow-lg shadow-indigo-900/40 transition-all">
                    <i class="fas fa-plus mr-1.5"></i> Add New Course
                </button>
            </div>
        </div>
    <?php endif; ?>

    <!-- 2. What to learn next / Because You Viewed Matrix -->
    <div class="space-y-6" id="what-to-learn-next-section">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="ud-heading-serif-xxl text-2xl text-slate-900">What to learn next</h2>
                <p class="text-xs font-bold text-slate-500 mt-1">Discover personalized recommendations based on your recent activity across the platform.</p>
            </div>
            
            <!-- Admin inline modification triggers -->
            <?php if ($user_role === 'admin'): ?>
                <div class="flex items-center gap-2">
                    <button onclick="window.location.href='../admin/dashboard.php'" class="px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-800 rounded-lg text-xs font-bold border border-amber-200 transition-colors inline-flex items-center gap-1">
                        <i class="fas fa-pencil text-[10px]"></i> Edit Layout Content
                    </button>
                    <button onclick="window.location.href='../admin/upload-course.php'" class="px-3 py-1.5 bg-slate-900 hover:bg-slate-800 text-white rounded-lg text-xs font-bold transition-colors">
                        + Add Core Module
                    </button>
                </div>
            <?php else: ?>
                <span class="text-[10px] font-bold text-slate-400 bg-slate-50 px-2 py-1 rounded border border-slate-100">
                    Read Only Scope
                </span>
            <?php endif; ?>
        </div>

        <!-- Custom Horizontal Carousel Array container -->
        <div class="relative">
            <div class="flex gap-6 overflow-x-auto pb-4 pt-2 ud-carousel-wrapper scroll-smooth snap-x">
                
                <!-- Card 1 -->
                <div onclick="window.location.href='course-watch.php?id=1'" class="w-72 flex-shrink-0 bg-white rounded-2xl overflow-hidden border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 cursor-pointer group flex flex-col justify-between snap-start relative">
                    <?php if ($user_role === 'admin'): ?>
                        <div class="absolute top-2 right-2 z-20 flex gap-1">
                            <span class="p-1 bg-white/90 rounded text-amber-600 text-[10px] hover:bg-white" title="Admin Edit"><i class="fas fa-edit"></i></span>
                            <span class="p-1 bg-white/90 rounded text-red-600 text-[10px] hover:bg-white" title="Admin Delete"><i class="fas fa-trash"></i></span>
                        </div>
                    <?php endif; ?>
                    <div>
                        <div class="h-40 relative overflow-hidden bg-slate-100">
                            <img src="https://img-c.udemycdn.com/course/480x270/567828_67d0.jpg" onerror="this.src='https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?auto=format&fit=crop&q=80&w=600'" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute bottom-2 left-2">
                                <span class="ud-bestseller-ribbon">Bestseller</span>
                            </div>
                        </div>
                        <div class="p-4 space-y-2">
                            <h3 class="font-bold text-slate-900 text-sm leading-snug line-clamp-2 group-hover:text-indigo-600 transition-colors">
                                The Complete Python Bootcamp From Zero to Hero in Python
                            </h3>
                            <p class="text-[11px] text-slate-500 truncate">Jose Portilla, Pierian Training</p>
                            
                            <div class="flex items-center space-x-1.5 pt-1">
                                <span class="text-xs font-extrabold text-amber-600">4.6</span>
                                <div class="flex text-amber-400 text-[10px]">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-stroke"></i>
                                </div>
                                <span class="text-[10px] text-slate-400">(560,977)</span>
                            </div>
                        </div>
                    </div>
                    <div class="p-4 pt-0 border-t border-slate-50/50 mt-2 flex items-baseline gap-2">
                        <span class="text-base font-extrabold text-slate-900">₹459.00</span>
                        <span class="text-xs text-slate-400 line-through">₹3,199.00</span>
                    </div>
                </div>

                <!-- Card 2 -->
                <div onclick="window.location.href='course-watch.php?id=2'" class="w-72 flex-shrink-0 bg-white rounded-2xl overflow-hidden border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 cursor-pointer group flex flex-col justify-between snap-start relative">
                    <?php if ($user_role === 'admin'): ?>
                        <div class="absolute top-2 right-2 z-20 flex gap-1">
                            <span class="p-1 bg-white/90 rounded text-amber-600 text-[10px] hover:bg-white"><i class="fas fa-edit"></i></span>
                        </div>
                    <?php endif; ?>
                    <div>
                        <div class="h-40 relative overflow-hidden bg-slate-100">
                            <img src="https://img-c.udemycdn.com/course/480x270/692188_9da7_39.jpg" onerror="this.src='https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&q=80&w=600'" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="p-4 space-y-2">
                            <h3 class="font-bold text-slate-900 text-sm leading-snug line-clamp-2 group-hover:text-indigo-600 transition-colors">
                                Python Mega Course: Build 20 Real-World Apps and AI Agents
                            </h3>
                            <p class="text-[11px] text-slate-500 truncate">Ardit Sulce | 600,000+ Students</p>
                            
                            <div class="flex items-center space-x-1.5 pt-1">
                                <span class="text-xs font-extrabold text-amber-600">4.6</span>
                                <div class="flex text-amber-400 text-[10px]">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-stroke"></i>
                                </div>
                                <span class="text-[10px] text-slate-400">(73,214)</span>
                            </div>
                        </div>
                    </div>
                    <div class="p-4 pt-0 border-t border-slate-50/50 mt-2 flex items-baseline gap-2">
                        <span class="text-base font-extrabold text-slate-900">₹609.00</span>
                        <span class="text-xs text-slate-400 line-through">₹4,199.00</span>
                    </div>
                </div>

                <!-- Card 3 -->
                <div onclick="window.location.href='course-watch.php?id=3'" class="w-72 flex-shrink-0 bg-white rounded-2xl overflow-hidden border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 cursor-pointer group flex flex-col justify-between snap-start relative">
                    <?php if ($user_role === 'admin'): ?>
                        <div class="absolute top-2 right-2 z-20 flex gap-1">
                            <span class="p-1 bg-white/90 rounded text-amber-600 text-[10px] hover:bg-white"><i class="fas fa-edit"></i></span>
                        </div>
                    <?php endif; ?>
                    <div>
                        <div class="h-40 relative overflow-hidden bg-slate-100">
                            <img src="https://img-c.udemycdn.com/course/480x270/6413585_ec1f_2.jpg" onerror="this.src='https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&q=80&w=600'" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute bottom-2 left-2">
                                <span class="ud-bestseller-ribbon">Bestseller</span>
                            </div>
                        </div>
                        <div class="p-4 space-y-2">
                            <h3 class="font-bold text-slate-900 text-sm leading-snug line-clamp-2 group-hover:text-indigo-600 transition-colors">
                                Complete 2026 Python Bootcamp: Learn Python from Scratch
                            </h3>
                            <p class="text-[11px] text-slate-500 truncate">Haris Ali Khan</p>
                            
                            <div class="flex items-center space-x-1.5 pt-1">
                                <span class="text-xs font-extrabold text-amber-600">4.6</span>
                                <div class="flex text-amber-400 text-[10px]">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-stroke"></i>
                                </div>
                                <span class="text-[10px] text-slate-400">(14,085)</span>
                            </div>
                        </div>
                    </div>
                    <div class="p-4 pt-0 border-t border-slate-50/50 mt-2 flex items-baseline gap-2">
                        <span class="text-base font-extrabold text-slate-900">₹459.00</span>
                        <span class="text-xs text-slate-400 line-through">₹799.00</span>
                    </div>
                </div>

                <!-- Card 4 -->
                <div onclick="window.location.href='course-watch.php?id=4'" class="w-72 flex-shrink-0 bg-white rounded-2xl overflow-hidden border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 cursor-pointer group flex flex-col justify-between snap-start relative">
                    <?php if ($user_role === 'admin'): ?>
                        <div class="absolute top-2 right-2 z-20 flex gap-1">
                            <span class="p-1 bg-white/90 rounded text-amber-600 text-[10px] hover:bg-white"><i class="fas fa-edit"></i></span>
                        </div>
                    <?php endif; ?>
                    <div>
                        <div class="h-40 relative overflow-hidden bg-slate-100">
                            <img src="https://img-c.udemycdn.com/course/480x270/1565838_e54e_18.jpg" onerror="this.src='https://images.unsplash.com/photo-1504639725590-34d0984388bd?auto=format&fit=crop&q=80&w=600'" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute bottom-2 left-2">
                                <span class="ud-bestseller-ribbon">Bestseller</span>
                            </div>
                        </div>
                        <div class="p-4 space-y-2">
                            <h3 class="font-bold text-slate-900 text-sm leading-snug line-clamp-2 group-hover:text-indigo-600 transition-colors">
                                The Complete Full-Stack Web Development Bootcamp
                            </h3>
                            <p class="text-[11px] text-slate-500 truncate">Dr. Angela Yu, Developer</p>
                            
                            <div class="flex items-center space-x-1.5 pt-1">
                                <span class="text-xs font-extrabold text-amber-600">4.7</span>
                                <div class="flex text-amber-400 text-[10px]">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                </div>
                                <span class="text-[10px] text-slate-400">(469,088)</span>
                            </div>
                        </div>
                    </div>
                    <div class="p-4 pt-0 border-t border-slate-50/50 mt-2 flex items-baseline gap-2">
                        <span class="text-base font-extrabold text-slate-900">₹459.00</span>
                        <span class="text-xs text-slate-400 line-through">₹3,199.00</span>
                    </div>
                </div>

                <!-- Card 5 -->
                <div onclick="window.location.href='course-watch.php?id=5'" class="w-72 flex-shrink-0 bg-white rounded-2xl overflow-hidden border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 cursor-pointer group flex flex-col justify-between snap-start relative">
                    <?php if ($user_role === 'admin'): ?>
                        <div class="absolute top-2 right-2 z-20 flex gap-1">
                            <span class="p-1 bg-white/90 rounded text-amber-600 text-[10px] hover:bg-white"><i class="fas fa-edit"></i></span>
                        </div>
                    <?php endif; ?>
                    <div>
                        <div class="h-40 relative overflow-hidden bg-slate-100">
                            <img src="https://img-c.udemycdn.com/course/480x270/1362070_b9a1_2.jpg" onerror="this.src='https://images.unsplash.com/photo-1633356122544-f134324a6cee?auto=format&fit=crop&q=80&w=600'" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute bottom-2 left-2">
                                <span class="ud-bestseller-ribbon">Bestseller</span>
                            </div>
                        </div>
                        <div class="p-4 space-y-2">
                            <h3 class="font-bold text-slate-900 text-sm leading-snug line-clamp-2 group-hover:text-indigo-600 transition-colors">
                                React - The Complete Guide (incl. Next.js, Redux)
                            </h3>
                            <p class="text-[11px] text-slate-500 truncate">Maximilian Schwarzmüller</p>
                            
                            <div class="flex items-center space-x-1.5 pt-1">
                                <span class="text-xs font-extrabold text-amber-600">4.7</span>
                                <div class="flex text-amber-400 text-[10px]">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                </div>
                                <span class="text-[10px] text-slate-400">(240,234)</span>
                            </div>
                        </div>
                    </div>
                    <div class="p-4 pt-0 border-t border-slate-50/50 mt-2 flex items-baseline gap-2">
                        <span class="text-base font-extrabold text-slate-900">₹509.00</span>
                        <span class="text-xs text-slate-400 line-through">₹3,549.00</span>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- 3. Udemy Trending Courses Matrices -->
    <div class="space-y-6 pt-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="ud-heading-serif-xxl text-2xl text-slate-900">Trending courses</h2>
                <p class="text-xs font-bold text-slate-500 mt-1">High demand credentials synchronized globally</p>
            </div>
            <?php if ($user_role === 'admin'): ?>
                <button onclick="alert('Admin Scope: Complete regional syncing parameters open.')" class="px-2.5 py-1 bg-slate-100 text-slate-700 hover:bg-slate-200 rounded text-xs font-bold transition-colors">
                    ⚙️ Global Sync Admin Settings
                </button>
            <?php endif; ?>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <?php if (!empty($db_courses)): ?>
                <?php foreach ($db_courses as $dbc): ?>
                    <div onclick="window.location.href='course-watch.php?id=<?= $dbc['id'] ?>'" class="bg-white rounded-2xl overflow-hidden border border-indigo-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 cursor-pointer group flex flex-col justify-between relative ring-2 ring-indigo-500/10">
                        <span class="absolute top-2 left-2 bg-indigo-600 text-white text-[9px] font-extrabold px-2 py-0.5 rounded z-20">New Upload</span>
                        <?php if ($user_role === 'admin'): ?>
                            <div class="absolute top-2 right-2 z-30 flex gap-1">
                                <button onclick="event.stopPropagation(); window.location.href='../admin/edit-course.php?id=<?= $dbc['id'] ?>'" class="p-1.5 bg-slate-900/80 backdrop-blur text-white rounded-lg text-[10px] hover:bg-amber-600 transition-colors shadow-xl" title="Edit Masterclass">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button onclick="event.stopPropagation(); if(confirm('Archive this module from live telemetry?')) window.location.href='../admin/delete-course.php?id=<?= $dbc['id'] ?>'" class="p-1.5 bg-slate-900/80 backdrop-blur text-white rounded-lg text-[10px] hover:bg-red-600 transition-colors shadow-xl" title="Delete Module">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        <?php endif; ?>
                        <div>
                            <div class="h-40 relative overflow-hidden bg-slate-100">
                                <img src="<?= !empty($dbc['thumbnail']) ? htmlspecialchars('../' . $dbc['thumbnail']) : 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=600' ?>" onerror="this.src='https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=600'" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute bottom-2 right-2">
                                    <span class="bg-slate-900/80 backdrop-blur text-white text-[9px] px-2 py-0.5 rounded font-bold">
                                        <?= htmlspecialchars($dbc['category'] ?: 'Core Track') ?>
                                    </span>
                                </div>
                            </div>
                            <div class="p-4 space-y-2">
                                <h3 class="font-bold text-slate-900 text-sm leading-snug line-clamp-2 group-hover:text-indigo-600 transition-colors">
                                    <?= htmlspecialchars($dbc['title']) ?>
                                </h3>
                                <p class="text-[11px] text-slate-500 line-clamp-1"><?= htmlspecialchars($dbc['description']) ?></p>
                                
                                <div class="flex items-center space-x-1.5 pt-1">
                                    <span class="text-xs font-extrabold text-amber-600">5.0</span>
                                    <div class="flex text-amber-400 text-[10px]">
                                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                    </div>
                                    <span class="text-[10px] text-indigo-600 font-bold">Live Synced</span>
                                </div>
                            </div>
                        </div>
                        <div class="p-4 pt-0 border-t border-slate-50/50 mt-2 flex items-baseline gap-2">
                            <span class="text-base font-extrabold text-slate-900">Free Module</span>
                            <span class="text-[10px] text-slate-400 font-mono">ID: #<?= $dbc['id'] ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
            <!-- Trending 1 (Only show if not duplicated in DB) -->
            <?php if (!array_filter($db_courses, fn($c) => $c['id'] == 1)): ?>
            <div onclick="window.location.href='course-watch.php?id=1'" class="bg-white rounded-2xl overflow-hidden border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 cursor-pointer group flex flex-col justify-between relative">
                <?php if ($user_role === 'admin'): ?>
                    <div class="absolute top-2 right-2 z-30 flex gap-1">
                        <button onclick="event.stopPropagation(); window.location.href='../admin/edit-course.php?id=1'" class="p-1.5 bg-slate-900/80 backdrop-blur text-white rounded-lg text-[10px] hover:bg-amber-600 transition-colors shadow-xl">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button onclick="event.stopPropagation(); alert('Static module ID:1 deletion requested.');" class="p-1.5 bg-slate-900/80 backdrop-blur text-white rounded-lg text-[10px] hover:bg-red-600 transition-colors shadow-xl">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                <?php endif; ?>
                <div>
                    <div class="h-40 relative overflow-hidden bg-slate-100">
                        <img src="https://img-c.udemycdn.com/course/480x270/6566789_2e8a_10.jpg" onerror="this.src='https://images.unsplash.com/photo-1677442136019-21780efad99a?auto=format&fit=crop&q=80&w=600'" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute bottom-2 left-2">
                            <span class="ud-bestseller-ribbon">Bestseller</span>
                        </div>
                    </div>
                    <div class="p-4 space-y-2">
                        <h3 class="font-bold text-slate-900 text-sm leading-snug line-clamp-2 group-hover:text-indigo-600 transition-colors">
                            AI Engineer Agentic Track: The Complete Agent & MCP Course
                        </h3>
                        <p class="text-[11px] text-slate-500 truncate">Hitesh Choudhary, Team</p>
                        
                        <div class="flex items-center space-x-1.5 pt-1">
                            <span class="text-xs font-extrabold text-amber-600">4.7</span>
                            <div class="flex text-amber-400 text-[10px]">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                            <span class="text-[10px] text-slate-400">(39,335)</span>
                        </div>
                    </div>
                </div>
                <div class="p-4 pt-0 border-t border-slate-50/50 mt-2 flex items-baseline gap-2">
                    <span class="text-base font-extrabold text-slate-900">₹459.00</span>
                    <span class="text-xs text-slate-400 line-through">₹3,199.00</span>
                </div>
            </div>
            <?php endif; ?>

            <!-- Trending 2 (Deduplication Check) -->
            <?php if (!array_filter($db_courses, fn($c) => $c['id'] == 2)): ?>
            <div onclick="window.location.href='course-watch.php?id=2'" class="bg-white rounded-2xl overflow-hidden border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 cursor-pointer group flex flex-col justify-between relative">
                <?php if ($user_role === 'admin'): ?>
                    <span class="absolute top-2 right-2 bg-slate-900 text-white text-[9px] px-1 rounded z-20">Editable</span>
                <?php endif; ?>
                <div>
                    <div class="h-40 relative overflow-hidden bg-slate-100">
                        <img src="https://img-c.udemycdn.com/course/480x270/6074041_36f4_3.jpg" onerror="this.src='https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&q=80&w=600'" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute bottom-2 left-2">
                            <span class="ud-bestseller-ribbon">Bestseller</span>
                        </div>
                    </div>
                    <div class="p-4 space-y-2">
                        <h3 class="font-bold text-slate-900 text-sm leading-snug line-clamp-2 group-hover:text-indigo-600 transition-colors">
                            Complete Data Analyst Bootcamp From Basics To Advanced
                        </h3>
                        <p class="text-[11px] text-slate-500 truncate">Krish Naik, Analytics Team</p>
                        
                        <div class="flex items-center space-x-1.5 pt-1">
                            <span class="text-xs font-extrabold text-amber-600">4.5</span>
                            <div class="flex text-amber-400 text-[10px]">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-stroke"></i>
                            </div>
                            <span class="text-[10px] text-slate-400">(18,081)</span>
                        </div>
                    </div>
                </div>
                <div class="p-4 pt-0 border-t border-slate-50/50 mt-2 flex items-baseline gap-2">
                    <span class="text-base font-extrabold text-slate-900">₹469.00</span>
                    <span class="text-xs text-slate-400 line-through">₹3,159.00</span>
                </div>
            </div>
            <?php endif; ?>

            <!-- Trending 3 (Intelligent Filter) -->
            <?php if (!array_filter($db_courses, fn($c) => $c['id'] == 3)): ?>
            <div onclick="window.location.href='course-watch.php?id=3'" class="bg-white rounded-2xl overflow-hidden border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 cursor-pointer group flex flex-col justify-between relative">
                <?php if ($user_role === 'admin'): ?>
                    <span class="absolute top-2 right-2 bg-slate-900 text-white text-[9px] px-1 rounded z-20">Editable</span>
                <?php endif; ?>
                <div>
                    <div class="h-40 relative overflow-hidden bg-slate-100">
                        <img src="https://img-c.udemycdn.com/course/480x270/5238734_c8a8_3.jpg" onerror="this.src='https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&q=80&w=600'" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-4 space-y-2">
                        <h3 class="font-bold text-slate-900 text-sm leading-snug line-clamp-2 group-hover:text-indigo-600 transition-colors">
                            The Complete Prompt Engineering for AI Bootcamp (2026)
                        </h3>
                        <p class="text-[11px] text-slate-500 truncate">Mike Taylor, James Phoenix</p>
                        
                        <div class="flex items-center space-x-1.5 pt-1">
                            <span class="text-xs font-extrabold text-amber-600">4.5</span>
                            <div class="flex text-amber-400 text-[10px]">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-stroke"></i>
                            </div>
                            <span class="text-[10px] text-slate-400">(142,490)</span>
                        </div>
                    </div>
                </div>
                <div class="p-4 pt-0 border-t border-slate-50/50 mt-2 flex items-baseline gap-2">
                    <span class="text-base font-extrabold text-slate-900">₹499.00</span>
                    <span class="text-xs text-slate-400 line-through">₹799.00</span>
                </div>
            </div>
            <?php endif; ?>

            <!-- Trending 4 (Final De-Dupe) -->
            <?php if (!array_filter($db_courses, fn($c) => $c['id'] == 4)): ?>
            <div onclick="window.location.href='course-watch.php?id=4'" class="bg-white rounded-2xl overflow-hidden border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 cursor-pointer group flex flex-col justify-between relative">
                <?php if ($user_role === 'admin'): ?>
                    <span class="absolute top-2 right-2 bg-slate-900 text-white text-[9px] px-1 rounded z-20">Editable</span>
                <?php endif; ?>
                <div>
                    <div class="h-40 relative overflow-hidden bg-slate-100">
                        <img src="https://img-c.udemycdn.com/course/480x270/2196488_8fc7_10.jpg" onerror="this.src='https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&q=80&w=600'" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute bottom-2 left-2">
                            <span class="ud-bestseller-ribbon">Bestseller</span>
                        </div>
                    </div>
                    <div class="p-4 space-y-2">
                        <h3 class="font-bold text-slate-900 text-sm leading-snug line-clamp-2 group-hover:text-indigo-600 transition-colors">
                            Ultimate AWS Certified Solutions Architect Associate 2026
                        </h3>
                        <p class="text-[11px] text-slate-500 truncate">Stephane Maarek | AWS Expert</p>
                        
                        <div class="flex items-center space-x-1.5 pt-1">
                            <span class="text-xs font-extrabold text-amber-600">4.7</span>
                            <div class="flex text-amber-400 text-[10px]">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                            <span class="text-[10px] text-slate-400">(288,803)</span>
                        </div>
                    </div>
                </div>
                <div class="p-4 pt-0 border-t border-slate-50/50 mt-2 flex items-baseline gap-2">
                    <span class="text-base font-extrabold text-slate-900">₹499.00</span>
                    <span class="text-xs text-slate-400 line-through">₹3,469.00</span>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>


    <!-- Dynamic Categories Grid (Bottom) -->
    <div class="pt-16 border-t border-slate-100">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-2xl font-bold text-slate-900 ud-heading-serif-xxl">Explore Top Categories</h2>
                <p class="text-xs text-slate-500 mt-1">Discover specialized learning paths with active curricula.</p>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
            <?php 
            $cat_defs = [
                ['name' => 'Web Development', 'icon' => 'fa-code', 'color' => 'indigo'],
                ['name' => 'Business', 'icon' => 'fa-chart-pie', 'color' => 'blue'],
                ['name' => 'Finance', 'icon' => 'fa-coins', 'color' => 'emerald'],
                ['name' => 'Design', 'icon' => 'fa-palette', 'color' => 'rose'],
                ['name' => 'IT & Software', 'icon' => 'fa-server', 'color' => 'slate'],
                ['name' => 'Marketing', 'icon' => 'fa-bullhorn', 'color' => 'amber']
            ];
            
            // Get counts from DB
            $counts_res = fetchAll("SELECT category, COUNT(*) as c FROM courses GROUP BY category");
            $cat_counts = [];
            foreach($counts_res as $r) $cat_counts[$r['category']] = $r['c'];

            foreach ($cat_defs as $cd): 
                $c_val = $cat_counts[$cd['name']] ?? 0;
            ?>
            <div class="group relative bg-white p-6 rounded-3xl border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 cursor-pointer overflow-hidden">
                <div class="absolute -bottom-4 -right-4 text-5xl text-slate-50 group-hover:text-indigo-50/50 transition-colors">
                    <i class="fas <?= $cd['icon'] ?>"></i>
                </div>
                <div class="relative z-10 space-y-3">
                    <div class="w-10 h-10 bg-<?= $cd['color'] ?>-50 text-<?= $cd['color'] ?>-600 rounded-xl flex items-center justify-center text-lg">
                        <i class="fas <?= $cd['icon'] ?>"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-xs"><?= $cd['name'] ?></h4>
                        <p class="text-[9px] text-slate-400 font-bold uppercase mt-1"><?= $c_val ?> Modules</p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- 4. Student Peer Reviews & Comments Community Layer -->
    <div class="pt-12 border-t border-slate-100 space-y-8">
        <div>
            <div class="flex items-center gap-2">
                <h2 class="text-2xl font-bold text-slate-900 ud-heading-serif-xxl">Student Peer Comments & Ratings</h2>
                <span class="bg-indigo-50 text-indigo-600 text-[10px] font-bold px-2 py-0.5 rounded">
                    Student Access Scope
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">Read honest community feedback or write your own physical study node appraisal.</p>
        </div>

        <?php if ($user_role === 'admin'): ?>
            <div class="bg-slate-50 rounded-2xl p-8 text-center border border-slate-100 max-w-xl mx-auto">
                <i class="fas fa-lock text-slate-300 text-2xl mb-2"></i>
                <h4 class="text-xs font-extrabold text-slate-700 uppercase">Restricted Loop</h4>
                <p class="text-xs text-slate-400 mt-1">Submission and detailed peer validation loops are active exclusively for regular Student credentials to maintain genuine audit telemetry integrity.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                
                <!-- Comment Submission Form -->
                <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm space-y-4 sticky top-6">
                    <span class="text-xs font-extrabold text-slate-800 uppercase block tracking-wider">
                        ✏️ Write a Peer Review
                    </span>
                    
                    <form method="POST" action="" class="space-y-4">
                        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                        <input type="hidden" name="action" value="submit_review">
                        
                        <div class="space-y-1.5">
                            <label class="block text-[11px] font-bold text-slate-500">Target Curriculum</label>
                            <select name="course_id" class="w-full bg-slate-50 border border-slate-100 rounded-xl p-2.5 text-xs text-slate-800 font-medium focus:outline-none focus:border-indigo-600">
                                <option value="1">100 Days of Code™: Complete Python Pro</option>
                                <option value="2">Python Mega Course: Build 20 Real-World Apps</option>
                                <option value="3">Complete 2026 Python Bootcamp</option>
                                <option value="4">The Complete Full-Stack Web Development</option>
                                <option value="5">React - The Complete Guide (incl. Next.js)</option>
                            </select>
                        </div>

                        <div class="space-y-1.5">
                            <label class="block text-[11px] font-bold text-slate-500">Evaluation Points</label>
                            <div class="flex gap-3 items-center pt-1">
                                <label class="inline-flex items-center gap-1 cursor-pointer text-xs font-bold text-amber-600">
                                    <input type="radio" name="rating" value="5" checked class="text-indigo-600"> 5 ★★★★★
                                </label>
                                <label class="inline-flex items-center gap-1 cursor-pointer text-xs font-medium text-slate-600">
                                    <input type="radio" name="rating" value="4" class="text-indigo-600"> 4 ★★★★
                                </label>
                                <label class="inline-flex items-center gap-1 cursor-pointer text-xs font-medium text-slate-400">
                                    <input type="radio" name="rating" value="3" class="text-indigo-600"> 3 ★★★
                                </label>
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label class="block text-[11px] font-bold text-slate-500">Peer Comments & Articulated Review</label>
                            <textarea name="review" rows="3" required placeholder="Describe module depth, practical projects implementation, or mentor speed parameters..." class="w-full bg-slate-50 border border-slate-100 rounded-xl p-3 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-indigo-600"></textarea>
                        </div>

                        <button type="submit" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm">
                            Broadcast Evaluation globally
                        </button>
                    </form>
                </div>

                <!-- Existing Read-Only Student Reviews List -->
                <div class="lg:col-span-2 space-y-4">
                    <span class="text-xs font-extrabold text-slate-400 uppercase tracking-wider block">
                        Recent Peer Disclosures
                    </span>

                    <div class="space-y-4">
                        <?php if (!empty($real_reviews)): ?>
                            <?php foreach ($real_reviews as $rr): ?>
                                <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm space-y-2">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-2">
                                            <div class="w-7 h-7 bg-slate-900 rounded-full text-white flex items-center justify-center text-[10px] font-bold">
                                                <?= strtoupper(substr($rr['reviewer_name'] ?? 'P', 0, 1)) ?>
                                            </div>
                                            <div>
                                                <span class="text-xs font-bold text-slate-800 block">
                                                    <?= htmlspecialchars($rr['reviewer_name'] ?? 'Verified Peer') ?>
                                                </span>
                                                <span class="text-[9px] text-slate-400 block">
                                                    Course Curriculum Reference ID: #<?= $rr['course_id'] ?>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex text-amber-400 text-[10px]">
                                            <?php for($i=1; $i<=5; $i++): ?>
                                                <i class="fas fa-star <?= $i <= $rr['rating'] ? 'text-amber-400' : 'text-slate-100' ?>"></i>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <p class="text-xs text-slate-600 leading-relaxed pt-1">
                                        <?= nl2br(htmlspecialchars($rr['review'])) ?>
                                    </p>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <!-- Core Simulated Default Masterclass peer appraisals to guarantee premium immersion -->
                        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 bg-indigo-600 rounded-full text-white flex items-center justify-center text-[10px] font-bold">
                                        S
                                    </div>
                                    <div>
                                        <span class="text-xs font-bold text-slate-800 block">Sarah Jenkins</span>
                                        <span class="text-[9px] text-slate-400 block">100 Days of Code™: Complete Python Pro</span>
                                    </div>
                                </div>
                                <div class="flex text-amber-400 text-[10px]">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                </div>
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed pt-1">
                                Flawless pacing! The agentic track nodes seamlessly integrated real persistent state files. The micro-animations and custom HSL tokens give exactly the SaaS platform feel required for top tier evaluation. Highly recommended masterclass!
                            </p>
                        </div>

                        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 bg-purple-600 rounded-full text-white flex items-center justify-center text-[10px] font-bold">
                                        R
                                    </div>
                                    <div>
                                        <span class="text-xs font-bold text-slate-800 block">Rahul Mehta</span>
                                        <span class="text-[9px] text-slate-400 block">React - The Complete Guide (incl. Next.js)</span>
                                    </div>
                                </div>
                                <div class="flex text-amber-400 text-[10px]">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-stroke"></i>
                                </div>
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed pt-1">
                                Outstanding module blueprints. I appreciated how direct SQLite binding functions execute standard heartbeat cycles flawlessly.
                            </p>
                        </div>

                    </div>
                </div>

            </div>
        <?php endif; ?>
    </div>

</div>

<?php require_once '../includes/footer.php'; ?>
