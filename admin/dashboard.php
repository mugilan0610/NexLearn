<?php
require_once '../includes/header.php';
requireAdmin();

// Get Admin Stats
$total_students = fetchOne("SELECT COUNT(*) as total FROM users WHERE role = 'student'")['total'];
$total_courses = fetchOne("SELECT COUNT(*) as total FROM courses")['total'];
$avg_rating = fetchOne("SELECT AVG(rating) as avg FROM ratings")['avg'] ?: 0;
$total_lessons = fetchOne("SELECT COUNT(*) as total FROM lessons")['total'];

// Recent Students
$recent_students = fetchAll("SELECT name, email, streak, created_at FROM users WHERE role = 'student' ORDER BY created_at DESC LIMIT 5");

// Recent Courses
$recent_courses = fetchAll("SELECT title, category, created_at FROM courses ORDER BY created_at DESC LIMIT 5");
?>

<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="flex items-center justify-between mb-10">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Admin Command Center 🛡️</h1>
            <p class="text-slate-500 mt-2">Managing the platform's growth and engagement.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="../student/dashboard.php" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold py-3 px-6 rounded-2xl flex items-center transition-all border border-slate-200">
                <i class="fas fa-eye mr-2"></i>
                Student View
            </a>
            <a href="upload-course.php" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-2xl shadow-lg shadow-indigo-100 flex items-center transition-all">
                <i class="fas fa-plus mr-2"></i>
                Create New Course
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
            <div class="w-12 h-12 bg-blue-50 text-blue-500 rounded-2xl flex items-center justify-center text-xl mb-4">
                <i class="fas fa-user-graduate"></i>
            </div>
            <p class="text-slate-500 text-sm font-medium">Total Students</p>
            <h3 class="text-2xl font-bold text-slate-900"><?= $total_students ?></h3>
        </div>
        
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
            <div class="w-12 h-12 bg-indigo-50 text-indigo-500 rounded-2xl flex items-center justify-center text-xl mb-4">
                <i class="fas fa-book"></i>
            </div>
            <p class="text-slate-500 text-sm font-medium">Active Courses</p>
            <h3 class="text-2xl font-bold text-slate-900"><?= $total_courses ?></h3>
        </div>

        <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
            <div class="w-12 h-12 bg-orange-50 text-orange-500 rounded-2xl flex items-center justify-center text-xl mb-4">
                <i class="fas fa-star"></i>
            </div>
            <p class="text-slate-500 text-sm font-medium">Average Rating</p>
            <h3 class="text-2xl font-bold text-slate-900"><?= number_format($avg_rating, 1) ?>/5.0</h3>
        </div>

        <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
            <div class="w-12 h-12 bg-green-50 text-green-500 rounded-2xl flex items-center justify-center text-xl mb-4">
                <i class="fas fa-video"></i>
            </div>
            <p class="text-slate-500 text-sm font-medium">Video Lessons</p>
            <h3 class="text-2xl font-bold text-slate-900"><?= $total_lessons ?></h3>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Student Performance Chart -->
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
            <h3 class="text-xl font-bold text-slate-900 mb-6">Enrollment Growth</h3>
            <div class="h-80">
                <canvas id="growthChart"></canvas>
            </div>
        </div>

        <!-- Recent Activity Tabs -->
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
            <h3 class="text-xl font-bold text-slate-900 mb-6">Newest Students</h3>
            <div class="space-y-6">
                <?php foreach ($recent_students as $student): ?>
                <div class="flex items-center justify-between border-b border-slate-50 pb-4">
                    <div class="flex items-center space-x-4">
                        <img src="https://ui-avatars.com/api/?name=<?= urlencode($student['name']) ?>&background=random" class="w-10 h-10 rounded-full">
                        <div>
                            <p class="font-bold text-slate-900"><?= $student['name'] ?></p>
                            <p class="text-xs text-slate-500"><?= $student['email'] ?></p>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="inline-block px-3 py-1 bg-orange-50 text-orange-600 rounded-full text-xs font-bold">
                            <i class="fas fa-fire mr-1"></i> <?= $student['streak'] ?>
                        </span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <a href="students.php" class="mt-6 block text-center text-sm font-bold text-indigo-600 hover:underline">Manage All Students</a>
        </div>
    </div>
</div>

<script>
const ctxGrowth = document.getElementById('growthChart').getContext('2d');
new Chart(ctxGrowth, {
    type: 'bar',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
            label: 'New Enrollments',
            data: [12, 19, 3, 5, 2, 3],
            backgroundColor: '#4f46e5',
            borderRadius: 8,
            barThickness: 20
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { borderDash: [5, 5] } },
            x: { grid: { display: false } }
        },
        responsive: true,
        maintainAspectRatio: false
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>
