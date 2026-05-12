<?php
require_once '../includes/header.php';
requireLogin();

$user_id = $_SESSION['user_id'];

// Fetch real metrics from unified database
$user_data = fetchOne("SELECT streak, study_hours FROM users WHERE id = ?", [$user_id], "i");
$streak = $user_data['streak'] ?? 0;
$hours = $user_data['study_hours'] ?? 0;

// Total lessons and completed lessons
$total_lessons = fetchOne("SELECT COUNT(*) as total FROM lessons")['total'];
$completed_lessons = fetchOne("SELECT COUNT(*) as total FROM progress WHERE user_id = ? AND completed = 1", [$user_id], "i")['total'];

$completion_rate = ($total_lessons > 0) ? round(($completed_lessons / $total_lessons) * 100) : 0;

// Define dynamic achievements list
$achievements = [
    // Streak Badges
    [
        'id' => 'streak_1',
        'title' => 'First Spark',
        'desc' => 'Maintain a daily learning streak of 1 day.',
        'icon' => 'fas fa-fire-flame-simple',
        'color' => 'from-amber-400 to-orange-500',
        'bg' => 'bg-orange-50 text-orange-500',
        'target' => 1,
        'current' => $streak,
        'unit' => 'Days',
        'category' => 'Consistency'
    ],
    [
        'id' => 'streak_3',
        'title' => 'Flame Keeper',
        'desc' => 'Keep the fire burning with a 3-day streak.',
        'icon' => 'fas fa-fire',
        'color' => 'from-orange-500 to-red-500',
        'bg' => 'bg-red-50 text-red-500',
        'target' => 3,
        'current' => $streak,
        'unit' => 'Days',
        'category' => 'Consistency'
    ],
    [
        'id' => 'streak_7',
        'title' => 'Consistency Master',
        'desc' => 'Achieve a legendary 7-day learning streak.',
        'icon' => 'fas fa-bolt',
        'color' => 'from-purple-500 to-indigo-600',
        'bg' => 'bg-indigo-50 text-indigo-500',
        'target' => 7,
        'current' => $streak,
        'unit' => 'Days',
        'category' => 'Consistency'
    ],
    
    // Completion Badges
    [
        'id' => 'lesson_1',
        'title' => 'First Step',
        'desc' => 'Complete your very first lesson on the platform.',
        'icon' => 'fas fa-flag-checkered',
        'color' => 'from-emerald-400 to-teal-500',
        'bg' => 'bg-teal-50 text-teal-500',
        'target' => 1,
        'current' => $completed_lessons,
        'unit' => 'Lessons',
        'category' => 'Milestones'
    ],
    [
        'id' => 'completion_50',
        'title' => 'Halfway Scholar',
        'desc' => 'Complete 50% of all available platform lessons.',
        'icon' => 'fas fa-graduation-cap',
        'color' => 'from-blue-500 to-cyan-500',
        'bg' => 'bg-blue-50 text-blue-500',
        'target' => 50,
        'current' => $completion_rate,
        'unit' => '%',
        'category' => 'Milestones'
    ],
    [
        'id' => 'completion_100',
        'title' => 'Knowledge Apex',
        'desc' => 'Achieve 100% mastery across all active lessons.',
        'icon' => 'fas fa-trophy',
        'color' => 'from-yellow-400 to-amber-500',
        'bg' => 'bg-yellow-50 text-yellow-500',
        'target' => 100,
        'current' => $completion_rate,
        'unit' => '%',
        'category' => 'Milestones'
    ],

    // Dedication Badges
    [
        'id' => 'hours_2',
        'title' => 'Focused Thinker',
        'desc' => 'Accumulate 2 total study hours on video training.',
        'icon' => 'fas fa-hourglass-half',
        'color' => 'from-pink-500 to-rose-500',
        'bg' => 'bg-rose-50 text-rose-500',
        'target' => 2,
        'current' => $hours,
        'unit' => 'Hours',
        'category' => 'Dedication'
    ],
    [
        'id' => 'hours_5',
        'title' => 'Elite Scholar',
        'desc' => 'Surpass 5 hours of intensive core learning immersion.',
        'icon' => 'fas fa-brain',
        'color' => 'from-violet-500 to-purple-600',
        'bg' => 'bg-purple-50 text-purple-500',
        'target' => 5,
        'current' => $hours,
        'unit' => 'Hours',
        'category' => 'Dedication'
    ]
];

// Calculate metrics
$unlocked_count = 0;
foreach ($achievements as $ach) {
    if ($ach['current'] >= $ach['target']) {
        $unlocked_count++;
    }
}
$total_badges = count($achievements);
$unlock_percentage = round(($unlocked_count / $total_badges) * 100);
?>

<div class="max-w-7xl mx-auto space-y-10">
    <!-- Header Banner -->
    <div class="relative bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 p-8 md:p-12 rounded-3xl overflow-hidden shadow-xl border border-slate-800">
        <!-- Abstract Glass Element -->
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute left-1/3 top-0 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 grid grid-cols-1 md:grid-cols-3 gap-8 items-center">
            <div class="md:col-span-2 space-y-4">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 text-xs font-semibold uppercase tracking-wider">
                    <i class="fas fa-sparkles"></i> Rewards & Milestones
                </span>
                <h1 class="text-3xl md:text-4xl font-extrabold text-white tracking-tight">Your Trophy Room</h1>
                <p class="text-slate-400 text-base max-w-xl">
                    Unlock exclusive smart badges and track your persistent progression as you conquer challenges and complete premium PHP curriculums.
                </p>
            </div>

            <!-- Overall Unlock Progress Box -->
            <div class="bg-white/5 backdrop-blur-xl border border-white/10 p-6 rounded-2xl text-center space-y-3">
                <span class="text-xs text-slate-400 uppercase tracking-widest font-semibold block">Collection Status</span>
                <div class="inline-flex items-baseline gap-2">
                    <span class="text-4xl font-extrabold text-white"><?= $unlocked_count ?></span>
                    <span class="text-slate-500 font-bold">/ <?= $total_badges ?></span>
                </div>
                <div class="w-full bg-white/10 h-2 rounded-full overflow-hidden">
                    <div class="bg-gradient-to-r from-accent via-indigo-400 to-purple-400 h-full rounded-full transition-all duration-1000" style="width: <?= $unlock_percentage ?>%"></div>
                </div>
                <span class="text-xs text-indigo-300 font-bold block"><?= $unlock_percentage ?>% Trophies Acquired</span>
            </div>
        </div>
    </div>

    <!-- Category Headers & Badge Layout Grid -->
    <?php 
    $categories = ['Consistency', 'Milestones', 'Dedication'];
    foreach ($categories as $cat): 
    ?>
        <div class="space-y-6">
            <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                <h2 class="text-xl font-bold text-slate-900"><?= $cat ?> Rewards</h2>
                <span class="text-xs bg-slate-100 text-slate-600 font-bold px-2.5 py-0.5 rounded-full">
                    <?= count(array_filter($achievements, fn($a) => $a['category'] === $cat)) ?>
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($achievements as $ach): 
                    if ($ach['category'] !== $cat) continue;
                    
                    $is_unlocked = $ach['current'] >= $ach['target'];
                    $progress_percent = $is_unlocked ? 100 : min(100, round(($ach['current'] / $ach['target']) * 100));
                ?>
                    <div class="relative bg-white rounded-3xl p-6 border transition-all duration-300 <?= $is_unlocked ? 'border-slate-100 shadow-sm hover:shadow-md hover:border-indigo-100' : 'border-dashed border-slate-200 opacity-75' ?>">
                        
                        <!-- Top State Badges -->
                        <div class="flex justify-between items-start mb-6">
                            <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-2xl shadow-inner <?= $is_unlocked ? 'bg-gradient-to-br ' . $ach['color'] . ' text-white shadow-indigo-100' : 'bg-slate-100 text-slate-400' ?>">
                                <i class="<?= $ach['icon'] ?>"></i>
                            </div>

                            <?php if ($is_unlocked): ?>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-600 text-xs font-bold border border-emerald-100 animate-fade-in">
                                    <i class="fas fa-check-circle"></i> Unlocked
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-50 text-slate-400 text-xs font-semibold border border-slate-100">
                                    <i class="fas fa-lock text-[10px]"></i> Locked
                                </span>
                            <?php endif; ?>
                        </div>

                        <!-- Content Details -->
                        <div class="space-y-2 mb-6">
                            <h3 class="font-bold text-slate-900 text-base flex items-center gap-2">
                                <?= $ach['title'] ?>
                            </h3>
                            <p class="text-slate-500 text-xs leading-relaxed">
                                <?= $ach['desc'] ?>
                            </p>
                        </div>

                        <!-- Progress Section -->
                        <div class="pt-4 border-t border-slate-50 space-y-2">
                            <div class="flex justify-between text-xs font-medium">
                                <span class="text-slate-400">Progress</span>
                                <span class="<?= $is_unlocked ? 'text-indigo-600 font-bold' : 'text-slate-500' ?>">
                                    <?= is_float($ach['current']) ? number_format($ach['current'], 1) : $ach['current'] ?> / <?= $ach['target'] ?> <?= $ach['unit'] ?>
                                </span>
                            </div>

                            <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                                <div class="h-full rounded-full transition-all duration-500 <?= $is_unlocked ? 'bg-gradient-to-r ' . $ach['color'] : 'bg-slate-300' ?>" style="width: <?= $progress_percent ?>%"></div>
                            </div>
                        </div>

                        <!-- Decorative Ambient Glow on Hover for Unlocked Items -->
                        <?php if ($is_unlocked): ?>
                            <div class="absolute inset-0 bg-gradient-to-br <?= $ach['color'] ?> opacity-0 hover:opacity-[0.02] rounded-3xl transition-opacity pointer-events-none"></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
