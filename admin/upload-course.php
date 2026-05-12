<?php
require_once '../includes/header.php';
requireAdmin();

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content_length = intval($_SERVER['CONTENT_LENGTH'] ?? 0);
    $post_max_size = ini_get('post_max_size');
    
    // Check if total uploaded packet stream exceeded post_max_size resulting in cleared $_POST parameters
    if (empty($_POST) && $content_length > 0) {
        $mb_size = round($content_length / 1048576, 2);
        $error = "Payload Limit Alert: The submitted file payload ($mb_size MB) exceeds the active server post_max_size configuration ($post_max_size). PHP has safely truncated the payload stream. Please upload smaller media assets or adjust server configuration parameters.";
    } elseif (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = "Security Alert: CSRF Token mismatch. Transaction aborted to protect system integrity.";
    } else {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $category = trim($_POST['category'] ?? 'Web Development');
        $user_id = $_SESSION['user_id'] ?? 1;

        if (empty($title)) {
            $error = "Validation Error: Course Title is required.";
        } else {
            // Handle Thumbnail Upload
            $thumbnail_path = "";
            if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === 0) {
                $allowed_img = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
                $ext = strtolower(pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION));
                
                if (!in_array($ext, $allowed_img)) {
                    $error = "Security Violation: Invalid image format ($ext). Only JPG, PNG, WEBP, and GIF are permitted.";
                } else {
                    $thumbnail_name = time() . "_thumb." . $ext;
                    $target = "../uploads/thumbnails/" . $thumbnail_name;
                    if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], $target)) {
                        $thumbnail_path = "uploads/thumbnails/" . $thumbnail_name;
                    }
                }
            }

            if (empty($error)) {
                // Insert Course
                $stmt = executeQuery("INSERT INTO courses (title, description, category, thumbnail, created_by) VALUES (?, ?, ?, ?, ?)", 
                                     [$title, $description, $category, $thumbnail_path, $user_id], "ssssi");
                
                if ($stmt) {
                    $course_id = getLastId();
                    
                    // Handle Lessons (if any)
                    if (isset($_POST['lesson_titles']) && is_array($_POST['lesson_titles'])) {
                        foreach ($_POST['lesson_titles'] as $index => $lesson_title) {
                            $lesson_title = trim($lesson_title ?? '');
                            if (empty($lesson_title)) continue;
                            
                            $video_url = "";
                            if (isset($_FILES['lesson_videos']['name'][$index]) && $_FILES['lesson_videos']['error'][$index] === 0) {
                                $allowed_vid = ['mp4', 'webm', 'ogg'];
                                $v_ext = strtolower(pathinfo($_FILES['lesson_videos']['name'][$index], PATHINFO_EXTENSION));
                                
                                if (in_array($v_ext, $allowed_vid)) {
                                    $v_name = time() . "_lesson_$index." . $v_ext;
                                    $v_target = "../uploads/videos/" . $v_name;
                                    if (move_uploaded_file($_FILES['lesson_videos']['tmp_name'][$index], $v_target)) {
                                        $video_url = "uploads/videos/" . $v_name;
                                    }
                                }
                            }
                            
                            executeQuery("INSERT INTO lessons (course_id, title, video_url, order_index) VALUES (?, ?, ?, ?)", 
                                         [$course_id, $lesson_title, $video_url, $index], "issi");
                        }
                    }
                    $success = "Course uploaded successfully!";
                } else {
                    $error = "Failed to upload course. Please try again.";
                }
            }
        }
    }
}
?>

<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8">
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-slate-900">Upload New Course</h2>
            <p class="text-xs font-bold text-slate-400 mt-1">
                Server limits: <span class="text-indigo-600">post_max_size = <?= ini_get('post_max_size') ?></span> | <span class="text-indigo-600">upload_max_filesize = <?= ini_get('upload_max_filesize') ?></span>
            </p>
        </div>

        <?php if ($success): ?>
            <div class="bg-green-50 text-green-600 p-4 rounded-xl mb-6 text-sm"><?= $success ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6 text-sm"><?= $error ?></div>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data" class="space-y-8">
            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Course Title</label>
                        <input type="text" name="title" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none transition-all" placeholder="e.g. Master PHP Development">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Category</label>
                        <select name="category" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none">
                            <option>Web Development</option>
                            <option>Business</option>
                            <option>Finance</option>
                            <option>Design</option>
                            <option>IT & Software</option>
                            <option>Marketing</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Course Thumbnail</label>
                    <div class="border-2 border-dashed border-slate-200 rounded-2xl p-6 text-center hover:border-indigo-400 transition-colors cursor-pointer relative">
                        <input type="file" name="thumbnail" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                        <i class="fas fa-image text-4xl text-slate-300 mb-3"></i>
                        <p class="text-sm text-slate-500">Click or drag image to upload</p>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Description</label>
                <textarea name="description" rows="4" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none transition-all" placeholder="What will students learn?"></textarea>
            </div>

            <!-- Lessons Section -->
            <div class="border-t border-slate-100 pt-8">
                <h3 class="text-lg font-bold text-slate-900 mb-6 flex items-center justify-between">
                    Course Lessons
                    <button type="button" id="add-lesson" class="text-sm bg-indigo-50 text-indigo-600 px-4 py-2 rounded-lg hover:bg-indigo-100 transition-colors">
                        + Add Lesson
                    </button>
                </h3>
                
                <div id="lessons-container" class="space-y-6">
                    <div class="lesson-item bg-slate-50 p-6 rounded-2xl relative">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <input type="text" name="lesson_titles[]" placeholder="Lesson Title" class="w-full px-4 py-2 rounded-lg border border-slate-200 outline-none">
                            <div>
                                <input type="file" name="lesson_videos[]" accept="video/mp4,video/webm" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                                <span class="text-[10px] text-slate-400 block mt-1 font-bold">Type: MP4/WebM | Max Stream: <?= ini_get('post_max_size') ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-2xl shadow-lg shadow-indigo-100 transition-all transform hover:-translate-y-0.5">
                Publish Course
            </button>
        </form>
    </div>
</div>

<script>
document.getElementById('add-lesson').addEventListener('click', function() {
    const container = document.getElementById('lessons-container');
    const newLesson = document.createElement('div');
    newLesson.className = 'lesson-item bg-slate-50 p-6 rounded-2xl relative';
    newLesson.innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <input type="text" name="lesson_titles[]" placeholder="Lesson Title" class="w-full px-4 py-2 rounded-lg border border-slate-200 outline-none">
            <div>
                <input type="file" name="lesson_videos[]" accept="video/mp4,video/webm" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                <span class="text-[10px] text-slate-400 block mt-1 font-bold">Type: MP4/WebM | Max Stream: <?= ini_get('post_max_size') ?></span>
            </div>
        </div>
        <button type="button" class="remove-lesson absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center text-xs shadow-sm hover:bg-red-600">
            <i class="fas fa-times"></i>
        </button>
    `;
    container.appendChild(newLesson);
    
    newLesson.querySelector('.remove-lesson').addEventListener('click', () => newLesson.remove());
});
</script>

<?php require_once '../includes/footer.php'; ?>
