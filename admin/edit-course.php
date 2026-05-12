<?php
require_once '../includes/header.php';
requireAdmin();

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: ../student/dashboard.php");
    exit();
}

$course = fetchOne("SELECT * FROM courses WHERE id = ?", [$id], "i");
if (!$course) {
    header("Location: ../student/dashboard.php");
    exit();
}

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = "Security validation failed.";
    } else {
        $title = trim($_POST['title']);
        $description = trim($_POST['description']);
        $category = trim($_POST['category']);

        if (empty($title)) {
            $error = "Title is required.";
        } else {
            // Update logic here...
            $stmt = executeQuery("UPDATE courses SET title = ?, description = ?, category = ? WHERE id = ?", 
                                 [$title, $description, $category, $id], "sssi");
            if ($stmt) {
                $success = "Course updated successfully!";
                $course = fetchOne("SELECT * FROM courses WHERE id = ?", [$id], "i");
            } else {
                $error = "Update failed.";
            }
        }
    }
}
?>

<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8">
        <h2 class="text-2xl font-bold text-slate-900 mb-8">Edit Course: <?= htmlspecialchars($course['title']) ?></h2>

        <?php if ($success): ?>
            <div class="bg-green-50 text-green-600 p-4 rounded-xl mb-6 text-sm"><?= $success ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6 text-sm"><?= $error ?></div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-6">
            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Course Title</label>
                <input type="text" name="title" value="<?= htmlspecialchars($course['title']) ?>" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Category</label>
                <select name="category" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none">
                    <?php 
                    $cats = ['Web Development', 'Business', 'Finance', 'Design', 'IT & Software', 'Marketing'];
                    foreach($cats as $c) {
                        $sel = ($course['category'] == $c) ? 'selected' : '';
                        echo "<option $sel>$c</option>";
                    }
                    ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Description</label>
                <textarea name="description" rows="4" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none"><?= htmlspecialchars($course['description']) ?></textarea>
            </div>
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-2xl transition-all">
                Update Course Details
            </button>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
