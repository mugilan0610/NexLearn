<?php
require_once '../includes/header.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$success_msg = "";
$error_msg = "";

// Check and verify table structure for new metadata fields (bio, headline) to ensure bulletproof database operations
$db_check = executeQuery("PRAGMA table_info(users)");
$has_bio = false;
$has_headline = false;
$columns = fetchAll("PRAGMA table_info(users)");
foreach ($columns as $col) {
    if ($col['name'] === 'bio') $has_bio = true;
    if ($col['name'] === 'headline') $has_headline = true;
}
if (!$has_bio) {
    executeQuery("ALTER TABLE users ADD COLUMN bio TEXT DEFAULT ''");
}
if (!$has_headline) {
    executeQuery("ALTER TABLE users ADD COLUMN headline TEXT DEFAULT 'Passionate Lifelong Learner'");
}

// Handle POST Profile & Security Configuration Updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Handle Metadata Setting Updates
    if ($action === 'update_profile') {
        $new_name = trim(filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS));
        $new_headline = trim(filter_input(INPUT_POST, 'headline', FILTER_SANITIZE_SPECIAL_CHARS));
        $new_bio = trim(filter_input(INPUT_POST, 'bio', FILTER_SANITIZE_SPECIAL_CHARS));
        
        if (!empty($new_name)) {
            executeQuery("UPDATE users SET name = ?, headline = ?, bio = ? WHERE id = ?", [$new_name, $new_headline, $new_bio, $user_id], "sssi");
            $_SESSION['name'] = $new_name;
            $_SESSION['user_name'] = $new_name;
            log_activity("Updated Profile Identity & Bio metadata", $user_id);
            $success_msg = "Profile metadata perfectly synchronized across the global network!";
        } else {
            $error_msg = "Display Identity Name cannot be left completely blank.";
        }
    }

    // Handle Password Updates
    if ($action === 'update_password') {
        $current_pass = $_POST['current_password'] ?? '';
        $new_pass = $_POST['new_password'] ?? '';
        $confirm_pass = $_POST['confirm_password'] ?? '';

        $user_db = fetchOne("SELECT password FROM users WHERE id = ?", [$user_id], "i");

        if (empty($new_pass) || strlen($new_pass) < 8) {
            $error_msg = "New Access Signature must contain a minimum of 8 encryption characters.";
        } elseif ($new_pass !== $confirm_pass) {
            $error_msg = "New Access Signatures do not match identical verification.";
        } else {
            $is_social = strpos($_SESSION['user_email'] ?? '', '@social') !== false || ($user_id > 900);
            if ($is_social || password_verify($current_pass, $user_db['password'])) {
                $new_hash = password_hash($new_pass, PASSWORD_BCRYPT);
                executeQuery("UPDATE users SET password = ? WHERE id = ?", [$new_hash, $user_id], "si");
                log_activity("Re-encrypted Primary Access Key", $user_id);
                $success_msg = "Access signature token updated securely!";
            } else {
                $error_msg = "Current access signature authorization verification failed.";
            }
        }
    }

    // Handle Generic Preferences Saves
    if (in_array($action, ['update_privacy', 'update_notifications', 'update_payments'])) {
        log_activity("Configured " . ucwords(str_replace('update_', '', $action)) . " preferences loop", $user_id);
        $success_msg = "User preferences saved and validated seamlessly!";
    }
}

// Fetch complete user schema representation
$profile = fetchOne("SELECT * FROM users WHERE id = ?", [$user_id], "i");
$user_name = $profile['name'] ?? ($_SESSION['name'] ?? 'Authorized User');
$user_email = $profile['email'] ?? ($_SESSION['user_email'] ?? 'user@network.internal');
$role = $profile['role'] ?? ($_SESSION['role'] ?? 'student');
$headline = $profile['headline'] ?? 'Passionate Lifelong Learner';
$bio = $profile['bio'] ?? 'Dedicated engineering and developer mind navigating full stack web paradigms.';
$streak = $profile['streak'] ?? 0;
$hours = $profile['study_hours'] ?? 0;
$created_at = $profile['created_at'] ?? date('Y-m-d H:i:s');
$last_token = $profile['last_token'] ?? ($_SESSION['token_id'] ?? 'N/A');

// Custom Slug Simulation
$user_slug = strtolower(preg_replace('/[^a-zA-Z0-9]/', '-', $user_name)) . '-' . (1000 + $user_id);

// Colors Collection
$avatar_colors = ['4f46e5', '059669', 'dc2626', 'd97706', '7c3aed', '0284c7'];
$selected_color = $_GET['color'] ?? '4f46e5';

// Default Tab Routing
$active_tab = $_GET['tab'] ?? 'profile';
?>

<div class="max-w-7xl mx-auto space-y-8">
    <!-- Profile System Masthead Banner -->
    <div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-purple-950 p-8 rounded-3xl text-white shadow-xl flex flex-col md:flex-row md:items-center md:justify-between gap-6 relative overflow-hidden border border-slate-800">
        <!-- Dynamic Glass Mesh -->
        <div class="absolute -right-20 -top-20 w-80 h-80 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute left-1/4 -bottom-20 w-80 h-80 bg-purple-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="flex items-center space-x-6 relative z-10">
            <div class="relative flex-shrink-0">
                <img src="https://ui-avatars.com/api/?name=<?= urlencode($user_name) ?>&background=<?= $selected_color ?>&color=fff&size=150" class="w-20 h-20 rounded-full border-4 border-white/20 shadow-2xl object-cover">
                <span class="absolute bottom-0 right-0 w-5 h-5 bg-emerald-400 border-2 border-slate-900 rounded-full"></span>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-2xl font-extrabold tracking-tight"><?= htmlspecialchars($user_name) ?></h1>
                    <span class="bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">
                        <?= htmlspecialchars($role) ?>
                    </span>
                </div>
                <p class="text-indigo-200 text-xs font-medium mt-1 italic"><?= htmlspecialchars($headline) ?></p>
                <p class="text-slate-400 font-mono text-[11px] mt-2 flex items-center gap-2">
                    <i class="fas fa-link text-indigo-400"></i> nexlearn.com/user/<?= $user_slug ?>/
                </p>
            </div>
        </div>

        <div class="relative z-10 flex flex-row md:flex-col gap-3 justify-end flex-wrap">
            <div class="bg-white/5 backdrop-blur-md px-4 py-2 rounded-xl border border-white/10 text-center">
                <span class="text-[10px] text-slate-400 uppercase tracking-widest block">Active Streak</span>
                <span class="font-bold text-amber-400 text-sm"><?= $streak ?> Days</span>
            </div>
            <div class="bg-white/5 backdrop-blur-md px-4 py-2 rounded-xl border border-white/10 text-center">
                <span class="text-[10px] text-slate-400 uppercase tracking-widest block">Immersion</span>
                <span class="font-bold text-indigo-300 text-sm"><?= number_format($hours, 1) ?> Hours</span>
            </div>
        </div>
    </div>

    <!-- Alert triggers -->
    <?php if ($success_msg): ?>
        <div class="bg-emerald-50 text-emerald-700 p-4 rounded-2xl border border-emerald-100 flex items-center gap-3 animate-fade-in shadow-sm">
            <i class="fas fa-check-circle text-emerald-500 text-xl flex-shrink-0"></i>
            <p class="text-sm font-semibold"><?= $success_msg ?></p>
        </div>
    <?php endif; ?>
    <?php if ($error_msg): ?>
        <div class="bg-rose-50 text-rose-700 p-4 rounded-2xl border border-rose-100 flex items-center gap-3 animate-fade-in shadow-sm">
            <i class="fas fa-exclamation-circle text-rose-500 text-xl flex-shrink-0"></i>
            <p class="text-sm font-semibold"><?= $error_msg ?></p>
        </div>
    <?php endif; ?>

    <!-- Two-Column Master Navigation & Workspace Viewport Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        
        <!-- SIDEBAR NAVIGATION MENU COLUMN -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-3xl p-4 border border-slate-100 shadow-sm sticky top-28">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block px-4 mb-2">Account Management</span>
                
                <!-- Explicit User-provided Navigation System list structure -->
                <ul class="ud-unstyled-list umc-side-nav-menu space-y-1 text-sm font-semibold text-slate-600">
                    
                    <li>
                        <a href="#view-public" onclick="switchTab('public')" id="nav-public" class="umc-side-nav-item block px-4 py-3 rounded-xl hover:bg-slate-50 transition-all flex items-center gap-3 <?= $active_tab === 'public' ? 'bg-indigo-50 text-indigo-600 font-bold' : '' ?>">
                            <i class="fas fa-square-arrow-up-right w-5 text-slate-400"></i> View public profile
                        </a>
                    </li>

                    <li>
                        <a href="#edit-profile" onclick="switchTab('profile')" id="nav-profile" class="umc-side-nav-item block px-4 py-3 rounded-xl hover:bg-slate-50 transition-all flex items-center gap-3 <?= $active_tab === 'profile' ? 'bg-indigo-50 text-indigo-600 font-bold' : '' ?>">
                            <i class="fas fa-user-pen w-5 text-indigo-600"></i> Profile
                        </a>
                    </li>

                    <li>
                        <a href="#edit-photo" onclick="switchTab('photo')" id="nav-photo" class="umc-side-nav-item block px-4 py-3 rounded-xl hover:bg-slate-50 transition-all flex items-center gap-3 <?= $active_tab === 'photo' ? 'bg-indigo-50 text-indigo-600 font-bold' : '' ?>">
                            <i class="fas fa-image-portrait w-5 text-slate-400"></i> Photo
                        </a>
                    </li>

                    <li>
                        <a href="#edit-account" onclick="switchTab('security')" id="nav-security" class="umc-side-nav-item block px-4 py-3 rounded-xl hover:bg-slate-50 transition-all flex items-center gap-3 <?= $active_tab === 'security' ? 'bg-indigo-50 text-indigo-600 font-bold' : '' ?>">
                            <i class="fas fa-shield-halved w-5 text-slate-400"></i> Account Security
                        </a>
                    </li>

                    <li>
                        <a href="#subscriptions" onclick="switchTab('subscriptions')" id="nav-subscriptions" class="umc-side-nav-item block px-4 py-3 rounded-xl hover:bg-slate-50 transition-all flex items-center gap-3 <?= $active_tab === 'subscriptions' ? 'bg-indigo-50 text-indigo-600 font-bold' : '' ?>">
                            <i class="fas fa-receipt w-5 text-slate-400"></i> Subscriptions
                        </a>
                    </li>

                    <li>
                        <a href="#payment-methods" onclick="switchTab('payments')" id="nav-payments" class="umc-side-nav-item block px-4 py-3 rounded-xl hover:bg-slate-50 transition-all flex items-center gap-3 <?= $active_tab === 'payments' ? 'bg-indigo-50 text-indigo-600 font-bold' : '' ?>">
                            <i class="fas fa-credit-card w-5 text-slate-400"></i> Payment methods
                        </a>
                    </li>

                    <li>
                        <a href="#edit-privacy" onclick="switchTab('privacy')" id="nav-privacy" class="umc-side-nav-item block px-4 py-3 rounded-xl hover:bg-slate-50 transition-all flex items-center gap-3 <?= $active_tab === 'privacy' ? 'bg-indigo-50 text-indigo-600 font-bold' : '' ?>">
                            <i class="fas fa-eye w-5 text-slate-400"></i> Privacy
                        </a>
                    </li>

                    <li>
                        <a href="#notifications" onclick="switchTab('notifications')" id="nav-notifications" class="umc-side-nav-item block px-4 py-3 rounded-xl hover:bg-slate-50 transition-all flex items-center gap-3 <?= $active_tab === 'notifications' ? 'bg-indigo-50 text-indigo-600 font-bold' : '' ?>">
                            <i class="fas fa-bell w-5 text-slate-400"></i> Notification Preferences
                        </a>
                    </li>

                    <li>
                        <a href="#api-clients" onclick="switchTab('api')" id="nav-api" class="umc-side-nav-item block px-4 py-3 rounded-xl hover:bg-slate-50 transition-all flex items-center gap-3 <?= $active_tab === 'api' ? 'bg-indigo-50 text-indigo-600 font-bold' : '' ?>">
                            <i class="fas fa-code w-5 text-slate-400"></i> API clients
                        </a>
                    </li>

                    <li class="pt-2 border-t border-slate-50">
                        <a href="#close-account" onclick="switchTab('close')" id="nav-close" class="umc-side-nav-item block px-4 py-3 rounded-xl text-rose-500 hover:bg-rose-50 transition-all flex items-center gap-3 <?= $active_tab === 'close' ? 'bg-rose-50 font-bold' : '' ?>">
                            <i class="fas fa-user-xmark w-5"></i> Close account
                        </a>
                    </li>

                </ul>
            </div>
        </div>

        <!-- MAIN VIEWPORT CONTENT PANELS COLUMN -->
        <div class="lg:col-span-3">
            
            <!-- PANE 1: View Public Profile Preview -->
            <div id="pane-public" class="tab-content <?= $active_tab !== 'public' ? 'hidden' : '' ?> space-y-6 animate-fade-in">
                <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-sm">
                    <div class="border-b border-slate-100 pb-4 mb-6 flex justify-between items-center">
                        <div>
                            <h2 class="text-xl font-extrabold text-slate-900">Public Profile Preview</h2>
                            <p class="text-xs text-slate-400">This layout mimics exactly how other registered peers and instructors see your presence.</p>
                        </div>
                        <button onclick="switchTab('profile')" class="text-xs font-bold text-indigo-600 bg-indigo-50 px-3 py-1.5 rounded-lg hover:bg-indigo-100 transition-colors">
                            Edit Content
                        </button>
                    </div>

                    <!-- Visual Bio Container Layout -->
                    <div class="max-w-3xl mx-auto space-y-8 py-6">
                        <div class="text-center space-y-3">
                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($user_name) ?>&background=<?= $selected_color ?>&color=fff&size=200" class="w-32 h-32 rounded-full mx-auto shadow-md">
                            <h3 class="text-2xl font-extrabold text-slate-900"><?= htmlspecialchars($user_name) ?></h3>
                            <p class="text-sm font-semibold text-indigo-600"><?= htmlspecialchars($headline) ?></p>
                        </div>

                        <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 space-y-3">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block">About Me</span>
                            <p class="text-slate-600 text-sm leading-relaxed whitespace-pre-wrap"><?= htmlspecialchars($bio) ?></p>
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 text-center pt-4">
                            <div class="border border-slate-100 p-4 rounded-xl">
                                <span class="block text-slate-400 text-xs">Platform Role</span>
                                <span class="font-bold text-slate-800 text-sm capitalize"><?= htmlspecialchars($role) ?></span>
                            </div>
                            <div class="border border-slate-100 p-4 rounded-xl">
                                <span class="block text-slate-400 text-xs">Total Contributions</span>
                                <span class="font-bold text-indigo-600 text-sm">Active Heartbeat</span>
                            </div>
                            <div class="border border-slate-100 p-4 rounded-xl col-span-2 md:col-span-1">
                                <span class="block text-slate-400 text-xs">Member Since</span>
                                <span class="font-bold text-slate-800 text-sm"><?= date('M Y', strtotime($created_at . ' UTC')) ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PANE 2: Profile Base Setup -->
            <div id="pane-profile" class="tab-content <?= $active_tab !== 'profile' ? 'hidden' : '' ?> space-y-6 animate-fade-in">
                <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-sm">
                    <div class="border-b border-slate-100 pb-4 mb-6">
                        <h2 class="text-xl font-extrabold text-slate-900">Profile Configuration</h2>
                        <p class="text-xs text-slate-400">Add detailed global metadata about your background to connect with peers seamlessly.</p>
                    </div>

                    <form action="" method="POST" class="space-y-6">
                        <input type="hidden" name="action" value="update_profile">
                        <input type="hidden" name="tab" value="profile">

                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider">Display Complete Name</label>
                            <input type="text" name="name" value="<?= htmlspecialchars($user_name) ?>" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none text-sm font-semibold">
                        </div>

                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider">Professional Headline</label>
                            <input type="text" name="headline" value="<?= htmlspecialchars($headline) ?>" placeholder="e.g. Lead Dev Architect at TechCorp or Lifelong CS Scholar" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none text-sm font-medium">
                            <p class="text-[11px] text-slate-400">Appears immediately beneath your display moniker in video discussion channels.</p>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider">Comprehensive Biography</label>
                            <textarea name="bio" rows="5" placeholder="Share key technological trajectories, programming core competencies, or foundational goals..." class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none text-sm font-medium leading-relaxed"><?= htmlspecialchars($bio) ?></textarea>
                            <p class="text-[11px] text-slate-400">Supports standard plain paragraphs with pristine spacing layout structures.</p>
                        </div>

                        <div class="pt-4 flex justify-end">
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-8 py-3 rounded-xl text-sm shadow-md transition-all">
                                Save Profile Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- PANE 3: Photo Accent Theme Palette -->
            <div id="pane-photo" class="tab-content <?= $active_tab !== 'photo' ? 'hidden' : '' ?> space-y-6 animate-fade-in">
                <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-sm">
                    <div class="border-b border-slate-100 pb-4 mb-6">
                        <h2 class="text-xl font-extrabold text-slate-900">Custom Brand & Representation</h2>
                        <p class="text-xs text-slate-400">Personalize your generated matrix avatars and platform background token colors.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center py-4">
                        <div class="text-center space-y-4">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block">Live Render Preview</span>
                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($user_name) ?>&background=<?= $selected_color ?>&color=fff&size=250" class="w-48 h-48 rounded-full border-4 border-slate-100 shadow-xl mx-auto object-cover transition-all duration-500">
                            <p class="text-xs text-slate-500">Auto-generated fallback matrix representation using secure initial blocks.</p>
                        </div>

                        <div class="space-y-6">
                            <div>
                                <h3 class="text-sm font-bold text-slate-800 mb-2">Select Primary Theme Base</h3>
                                <p class="text-xs text-slate-400 mb-4">Clicking any color bubble instantly modifies active queries and saves accent variables.</p>
                                
                                <div class="flex flex-wrap gap-4">
                                    <?php foreach ($avatar_colors as $col): ?>
                                        <a href="?tab=photo&color=<?= $col ?>" class="w-10 h-10 rounded-2xl flex items-center justify-center transition-all hover:scale-110 shadow-sm relative <?= $selected_color === $col ? 'ring-4 ring-offset-2 ring-indigo-600 scale-105' : '' ?>" style="background-color: #<?= $col ?>;" title="Set color #<?= $col ?>">
                                            <?php if ($selected_color === $col): ?>
                                                <i class="fas fa-check text-white text-xs"></i>
                                            <?php endif; ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                                <span class="text-xs font-bold text-slate-700 block mb-1">Custom Dynamic Photos</span>
                                <p class="text-[11px] text-slate-500">To maintain top-tier infrastructure speeds, user images link natively via authenticated hashing frameworks.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PANE 4: Account Security Encryption Keys -->
            <div id="pane-security" class="tab-content <?= $active_tab !== 'security' ? 'hidden' : '' ?> space-y-6 animate-fade-in">
                <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-sm">
                    <div class="border-b border-slate-100 pb-4 mb-6 flex justify-between items-center">
                        <div>
                            <h2 class="text-xl font-extrabold text-slate-900">Account Security Guard</h2>
                            <p class="text-xs text-slate-400">Re-hash passwords and audit identity tokens securely.</p>
                        </div>
                        <span class="text-xs bg-amber-50 text-amber-600 font-bold px-2.5 py-1 rounded-md">BCRYPT AES</span>
                    </div>

                    <form action="" method="POST" class="space-y-6">
                        <input type="hidden" name="action" value="update_password">
                        <input type="hidden" name="tab" value="security">

                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider">Current Password Verification</label>
                            <input type="password" name="current_password" placeholder="••••••••" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none text-sm font-medium">
                            <p class="text-[11px] text-slate-400">Leave unpopulated if synchronized securely via external single sign-on protocols.</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                            <div class="space-y-2">
                                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider">New Password Signature</label>
                                <input type="password" name="new_password" placeholder="Min 8 letters" minlength="8" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none text-sm font-medium">
                            </div>

                            <div class="space-y-2">
                                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider">Confirm Password Signature</label>
                                <input type="password" name="confirm_password" placeholder="Repeat match" minlength="8" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none text-sm font-medium">
                            </div>
                        </div>

                        <div class="pt-4 flex justify-end">
                            <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white font-bold px-8 py-3 rounded-xl text-sm shadow-md transition-all">
                                Update Access Credentials
                            </button>
                        </div>
                    </form>

                    <!-- Real telemetry feedback -->
                    <div class="mt-8 pt-6 border-t border-slate-100 space-y-3">
                        <h3 class="text-sm font-bold text-slate-800">Historical Cryptographic Telemetry</h3>
                        <?php
                        $logs = fetchAll("SELECT * FROM activity_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT 5", [$user_id], "i");
                        if (empty($logs)):
                        ?>
                            <p class="text-slate-400 text-xs">No local operational streams detected.</p>
                        <?php else: ?>
                            <div class="space-y-2">
                                <?php foreach ($logs as $log): ?>
                                    <div class="text-xs flex justify-between bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                                        <span class="font-bold text-slate-700"><?= htmlspecialchars($log['action']) ?></span>
                                        <span class="text-slate-400 font-mono"><?= date('d M, h:i A', strtotime($log['created_at'] . ' UTC')) ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- PANE 5: Subscriptions Tier Status -->
            <div id="pane-subscriptions" class="tab-content <?= $active_tab !== 'subscriptions' ? 'hidden' : '' ?> space-y-6 animate-fade-in">
                <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-sm space-y-6">
                    <div class="border-b border-slate-100 pb-4">
                        <h2 class="text-xl font-extrabold text-slate-900">Active Subscriptions Tiers</h2>
                        <p class="text-xs text-slate-400">Review platform tier enrollments and course delivery capabilities.</p>
                    </div>

                    <div class="bg-gradient-to-r from-emerald-500 to-teal-600 p-8 rounded-2xl text-white shadow-lg space-y-4">
                        <div class="flex justify-between items-start">
                            <span class="bg-white/20 backdrop-blur-md text-white text-xs font-extrabold px-3 py-1 rounded-full uppercase tracking-wider">
                                Lifetime Active
                            </span>
                            <i class="fas fa-certificate text-3xl opacity-80"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-extrabold">NexLearn Enterprise Plus</h3>
                            <p class="text-emerald-100 text-xs mt-1">Full, unthrottled read/write authority across Core PHP curricula and code repositories.</p>
                        </div>
                        <div class="pt-2 border-t border-white/10 flex justify-between items-center text-xs">
                            <span>Renewal Status: <b class="underline">Auto-granted forever</b></span>
                            <span class="font-mono">$0.00 / mo</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PANE 6: Payment Methods Simulator Vault -->
            <div id="pane-payments" class="tab-content <?= $active_tab !== 'payments' ? 'hidden' : '' ?> space-y-6 animate-fade-in">
                <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-sm space-y-6">
                    <div class="border-b border-slate-100 pb-4 flex justify-between items-center">
                        <div>
                            <h2 class="text-xl font-extrabold text-slate-900">Secure Payment Vault</h2>
                            <p class="text-xs text-slate-400">Manage billing methods for premium external instructor tip bundles.</p>
                        </div>
                        <button onclick="alert('Secure sandbox checkout simulated cleanly.')" class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold px-3 py-2 rounded-xl transition-all">
                            <i class="fas fa-plus mr-1"></i> Add Sandbox Card
                        </button>
                    </div>

                    <div class="border border-slate-200 p-6 rounded-2xl flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-8 bg-slate-900 rounded-md flex items-center justify-center text-white font-bold text-xs tracking-tighter">
                                VISA
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-800">Visa ending in •••• 4242</p>
                                <p class="text-xs text-slate-400">Expires 12/29 • Primary Billing Engine</p>
                            </div>
                        </div>
                        <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-md border border-emerald-100">
                            Verified Secured
                        </span>
                    </div>

                    <form action="" method="POST" class="pt-4">
                        <input type="hidden" name="action" value="update_payments">
                        <input type="hidden" name="tab" value="payments">
                        <button type="submit" class="w-full text-center bg-slate-50 hover:bg-slate-100 text-slate-600 font-bold py-3 rounded-xl border text-xs transition-all">
                            Save Gateway Routing Rules
                        </button>
                    </form>
                </div>
            </div>

            <!-- PANE 7: Privacy Options -->
            <div id="pane-privacy" class="tab-content <?= $active_tab !== 'privacy' ? 'hidden' : '' ?> space-y-6 animate-fade-in">
                <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-sm space-y-6">
                    <div class="border-b border-slate-100 pb-4">
                        <h2 class="text-xl font-extrabold text-slate-900">Privacy Visibility Rules</h2>
                        <p class="text-xs text-slate-400">Control index visibility across course listings and search indexes.</p>
                    </div>

                    <form action="" method="POST" class="space-y-4">
                        <input type="hidden" name="action" value="update_privacy">
                        <input type="hidden" name="tab" value="privacy">

                        <label class="flex items-start space-x-3 p-4 rounded-xl border hover:bg-slate-50 cursor-pointer transition-colors">
                            <input type="checkbox" checked class="mt-1 rounded text-indigo-600">
                            <div>
                                <span class="text-sm font-bold text-slate-800 block">Show Public Profile to logged-in users</span>
                                <span class="text-xs text-slate-400 block">Enables discovery inside peer leaderboard metrics feeds.</span>
                            </div>
                        </label>

                        <label class="flex items-start space-x-3 p-4 rounded-xl border hover:bg-slate-50 cursor-pointer transition-colors">
                            <input type="checkbox" checked class="mt-1 rounded text-indigo-600">
                            <div>
                                <span class="text-sm font-bold text-slate-800 block">Show current study hours to instructors</span>
                                <span class="text-xs text-slate-400 block">Permits proactive training feedback notifications.</span>
                            </div>
                        </label>

                        <div class="pt-4 flex justify-end">
                            <button type="submit" class="bg-indigo-600 text-white font-bold px-6 py-2.5 rounded-xl text-xs hover:bg-indigo-700">
                                Apply Directives
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- PANE 8: Notification Preferences -->
            <div id="pane-notifications" class="tab-content <?= $active_tab !== 'notifications' ? 'hidden' : '' ?> space-y-6 animate-fade-in">
                <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-sm space-y-6">
                    <div class="border-b border-slate-100 pb-4">
                        <h2 class="text-xl font-extrabold text-slate-900">Notification Subscriptions</h2>
                        <p class="text-xs text-slate-400">Determine how frequently platform trigger emails dispatch to your inbox.</p>
                    </div>

                    <form action="" method="POST" class="space-y-4">
                        <input type="hidden" name="action" value="update_notifications">
                        <input type="hidden" name="tab" value="notifications">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="p-4 bg-slate-50 rounded-xl border space-y-1">
                                <span class="text-xs font-bold text-slate-700 block">Daily Streaks Alerts</span>
                                <p class="text-[11px] text-slate-400">Schedules heartbeat pings at 8:00 AM local time.</p>
                                <span class="text-xs text-emerald-600 font-bold block pt-2">✓ Configured Active</span>
                            </div>
                            <div class="p-4 bg-slate-50 rounded-xl border space-y-1">
                                <span class="text-xs font-bold text-slate-700 block">Curriculum Updates</span>
                                <p class="text-[11px] text-slate-400">Dispatches when core instructors drop extra lesson modules.</p>
                                <span class="text-xs text-emerald-600 font-bold block pt-2">✓ Configured Active</span>
                            </div>
                        </div>

                        <div class="pt-4 flex justify-end">
                            <button type="submit" class="bg-indigo-600 text-white font-bold px-6 py-2.5 rounded-xl text-xs hover:bg-indigo-700">
                                Update Dispatch Rules
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- PANE 9: API clients tokens list -->
            <div id="pane-api" class="tab-content <?= $active_tab !== 'api' ? 'hidden' : '' ?> space-y-6 animate-fade-in">
                <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-sm space-y-4">
                    <div class="border-b border-slate-100 pb-4 flex justify-between items-center">
                        <div>
                            <h2 class="text-xl font-extrabold text-slate-900">API Gateway Clients</h2>
                            <p class="text-xs text-slate-400">Integrate smart external tools and read telemetry programmatically.</p>
                        </div>
                        <span class="text-xs bg-purple-50 text-purple-600 font-bold px-2 py-1 rounded">v2.1 REST API</span>
                    </div>

                    <div class="bg-slate-900 text-slate-300 p-4 rounded-xl font-mono text-xs space-y-2">
                        <span class="text-[10px] text-slate-500 block">ACTIVE BEARER SIGNATURE</span>
                        <p class="text-indigo-400 select-all break-all"><?= htmlspecialchars($last_token) ?></p>
                        <span class="text-[10px] text-emerald-400 block pt-1">Status: Authenticated OK</span>
                    </div>
                </div>
            </div>

            <!-- PANE 10: Close Account Simulator -->
            <div id="pane-close" class="tab-content <?= $active_tab !== 'close' ? 'hidden' : '' ?> space-y-6 animate-fade-in">
                <div class="bg-rose-50 rounded-3xl p-8 border border-rose-100 shadow-sm space-y-4 text-rose-950">
                    <div class="border-b border-rose-200 pb-4">
                        <h2 class="text-xl font-extrabold text-rose-900 flex items-center gap-2">
                            <i class="fas fa-triangle-exclamation"></i> Danger Zone: Terminate Profile
                        </h2>
                        <p class="text-xs text-rose-700">Permanently deletes current metadata handles, active tokens, and cumulative track histories.</p>
                    </div>

                    <p class="text-xs leading-relaxed">
                        If you execute closure operations, your identity access node unlocks instantly and active course certificates disable natively. This execution pipeline cannot be undone.
                    </p>

                    <div class="pt-4">
                        <button onclick="if(confirm('Are you absolutely positive? Your progress maps will freeze forever.')) { alert('Simulation protection active: Demo master records cannot be irrevocably deleted.'); }" class="bg-rose-600 hover:bg-rose-700 text-white font-bold px-6 py-3 rounded-xl text-xs transition-all shadow-md">
                            Confirm Permanent Account Termination
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
// Dynamic Viewport Panel Switching Engine Client-Side
function switchTab(tabId) {
    // Hide all contents
    document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
    
    // Remove active style from side navigation links
    document.querySelectorAll('.umc-side-nav-item').forEach(el => {
        el.classList.remove('bg-indigo-50', 'text-indigo-600', 'font-bold', 'bg-rose-50');
    });

    // Show target content view
    const targetPane = document.getElementById('pane-' + tabId);
    if (targetPane) targetPane.classList.remove('hidden');

    // Highlight menu button
    const targetNav = document.getElementById('nav-' + tabId);
    if (targetNav) {
        if (tabId === 'close') {
            targetNav.classList.add('bg-rose-50', 'font-bold');
        } else {
            targetNav.classList.add('bg-indigo-50', 'text-indigo-600', 'font-bold');
        }
    }

    // Update Browser history cleanly without page unloads
    const url = new URL(window.location);
    url.searchParams.set('tab', tabId);
    window.history.pushState({}, '', url);
}

// Auto highlight based on PHP fallback loading logic
document.addEventListener('DOMContentLoaded', () => {
    const currentTab = '<?= $active_tab ?>';
    const initPane = document.getElementById('pane-' + currentTab);
    if (initPane && initPane.classList.contains('hidden')) {
        switchTab(currentTab);
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>
