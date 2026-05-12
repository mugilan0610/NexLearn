<?php
require_once '../includes/db.php';
require_once '../includes/session.php';
require_once '../includes/functions.php';

requireLogin();

$course_id = $_GET['id'] ?? null;
if (!$course_id) {
    header("Location: dashboard.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get Course Details
$course = fetchOne("SELECT * FROM courses WHERE id = ?", [$course_id], "i");
if (!$course) {
    header("Location: dashboard.php");
    exit();
}

// Get Lessons
$lessons = fetchAll("SELECT * FROM lessons WHERE course_id = ? ORDER BY order_index ASC", [$course_id], "i");

// Current Lesson
$current_lesson_id = $_GET['lesson'] ?? ($lessons[0]['id'] ?? null);
$current_lesson = null;
foreach ($lessons as $l) {
    if ($l['id'] == $current_lesson_id) {
        $current_lesson = $l;
        break;
    }
}

// Handle Mark as Completed
if (isset($_POST['complete_lesson'])) {
    $lesson_to_complete = $_POST['complete_lesson'];
    executeQuery("INSERT INTO progress (user_id, lesson_id, completed, completed_at) 
                 VALUES (?, ?, 1, CURRENT_TIMESTAMP) 
                 ON CONFLICT(user_id, lesson_id) DO UPDATE SET completed = 1, completed_at = CURRENT_TIMESTAMP", 
                 [$user_id, $lesson_to_complete]);
    
    // Refresh page to show update
    header("Location: course-watch.php?id=$course_id&lesson=$lesson_to_complete");
    exit();
}

// Get Completed Lessons for this user
$completed_lessons = fetchAll("SELECT lesson_id FROM progress WHERE user_id = ? AND completed = 1", [$user_id], "i");
$completed_ids = array_column($completed_lessons, 'lesson_id');

require_once '../includes/header.php';
?>

<div class="max-w-7xl mx-auto">
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Main Video Area -->
        <div class="lg:col-span-2 flex-1">
            <div class="bg-black rounded-3xl overflow-hidden shadow-2xl aspect-video mb-8">
                <?php if ($current_lesson && $current_lesson['video_url']): ?>
                    <video controls class="w-full h-full">
                        <source src="../<?= $current_lesson['video_url'] ?>" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                <?php else: ?>
                    <div class="w-full h-full flex items-center justify-center text-slate-500 bg-slate-900">
                        <div class="text-center">
                            <i class="fas fa-play-circle text-6xl mb-4 opacity-20"></i>
                            <p>No video available for this lesson.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="bg-white rounded-3xl p-8 shadow-sm border border-slate-100">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900"><?= $current_lesson['title'] ?? 'Select a lesson' ?></h1>
                        <p class="text-slate-500 mt-1"><?= $course['title'] ?></p>
                    </div>
                    <?php if ($current_lesson && !in_array($current_lesson['id'], $completed_ids)): ?>
                    <form method="POST">
                        <button type="submit" name="complete_lesson" value="<?= $current_lesson['id'] ?>" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-6 rounded-xl transition-all flex items-center">
                            <i class="fas fa-check-circle mr-2"></i> Mark as Completed
                        </button>
                    </form>
                    <?php elseif ($current_lesson): ?>
                        <span class="bg-green-50 text-green-600 font-bold py-2 px-6 rounded-xl flex items-center border border-green-100">
                            <i class="fas fa-check-circle mr-2"></i> Completed
                        </span>
                    <?php endif; ?>
                </div>
                
                <div class="prose prose-slate max-w-none">
                    <h3 class="text-lg font-bold mb-4">About this course</h3>
                    <p class="text-slate-600"><?= nl2br($course['description']) ?></p>
                </div>

                <!-- Rating System -->
                <div class="mt-12 pt-8 border-t border-slate-100">
                    <h3 class="text-lg font-bold mb-6">Leave a Review</h3>
                    <form action="submit-rating.php" method="POST" class="space-y-4">
                        <input type="hidden" name="course_id" value="<?= $course_id ?>">
                        <div class="flex space-x-2 text-2xl text-slate-300" id="star-rating">
                            <?php for($i=1; $i<=5; $i++): ?>
                                <i class="fas fa-star cursor-pointer hover:text-yellow-400 transition-colors" data-rating="<?= $i ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <input type="hidden" name="rating" id="rating-input" value="0">
                        <textarea name="review" placeholder="What did you think of this course?" class="w-full p-4 rounded-xl border border-slate-200 outline-none focus:ring-2 focus:ring-indigo-500 transition-all"></textarea>
                        <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-indigo-700 transition-all">Submit Review</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Lesson Sidebar -->
        <div class="w-full lg:w-96 flex-shrink-0">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden sticky top-28">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="font-bold text-slate-900">Course Content</h3>
                    <span class="text-xs font-bold text-slate-400"><?= count($lessons) ?> Lessons</span>
                </div>
                <div class="max-h-[calc(100vh-350px)] overflow-y-auto">
                    <?php foreach ($lessons as $index => $lesson): 
                        $is_completed = in_array($lesson['id'], $completed_ids);
                        $is_active = $lesson['id'] == $current_lesson_id;
                    ?>
                    <a href="?id=<?= $course_id ?>&lesson=<?= $lesson['id'] ?>" class="flex items-start p-4 hover:bg-slate-50 transition-colors border-b border-slate-50 <?= $is_active ? 'bg-indigo-50/50' : '' ?>">
                        <div class="mr-4 mt-1 flex-shrink-0">
                            <?php if ($is_completed): ?>
                                <div class="w-6 h-6 bg-green-500 text-white rounded-full flex items-center justify-center text-[10px]">
                                    <i class="fas fa-check"></i>
                                </div>
                            <?php else: ?>
                                <div class="w-6 h-6 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center text-xs font-bold">
                                    <?= $index + 1 ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-bold <?= $is_active ? 'text-indigo-600' : 'text-slate-800' ?>"><?= $lesson['title'] ?></p>
                            <p class="text-xs text-slate-500 mt-1 flex items-center">
                                <i class="far fa-play-circle mr-1"></i> Video Lesson
                            </p>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Star Rating Interaction
const stars = document.querySelectorAll('#star-rating i');
const ratingInput = document.getElementById('rating-input');

stars.forEach(star => {
    star.addEventListener('click', function() {
        const rating = this.getAttribute('data-rating');
        ratingInput.value = rating;
        
        stars.forEach(s => {
            if (s.getAttribute('data-rating') <= rating) {
                s.classList.remove('text-slate-300');
                s.classList.add('text-yellow-400');
            } else {
                s.classList.remove('text-yellow-400');
                s.classList.add('text-slate-300');
            }
        });
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>
