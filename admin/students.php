<?php
require_once '../includes/header.php';
requireAdmin();

$students = fetchAll("SELECT *, 
                     (SELECT COUNT(*) FROM progress p WHERE p.user_id = users.id AND p.completed = 1) as lessons_done
                     FROM users WHERE role = 'student' ORDER BY created_at DESC");
?>

<div class="max-w-7xl mx-auto">
    <div class="mb-10">
        <h1 class="text-3xl font-bold text-slate-900">Student Management</h1>
        <p class="text-slate-500 mt-2">Monitor student progress and engagement metrics.</p>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100">
                    <th class="px-8 py-5 text-sm font-bold text-slate-600 uppercase tracking-wider">Student</th>
                    <th class="px-8 py-5 text-sm font-bold text-slate-600 uppercase tracking-wider">Streak</th>
                    <th class="px-8 py-5 text-sm font-bold text-slate-600 uppercase tracking-wider">Lessons Done</th>
                    <th class="px-8 py-5 text-sm font-bold text-slate-600 uppercase tracking-wider">Joined Date</th>
                    <th class="px-8 py-5 text-sm font-bold text-slate-600 uppercase tracking-wider text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                <?php foreach ($students as $student): ?>
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-8 py-6">
                        <div class="flex items-center space-x-4">
                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($student['name']) ?>&background=random" class="w-10 h-10 rounded-full">
                            <div>
                                <p class="font-bold text-slate-900"><?= $student['name'] ?></p>
                                <p class="text-xs text-slate-500"><?= $student['email'] ?></p>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <span class="inline-flex items-center px-3 py-1 bg-orange-50 text-orange-600 rounded-full text-xs font-bold">
                            <i class="fas fa-fire mr-1.5"></i> <?= $student['streak'] ?>
                        </span>
                    </td>
                    <td class="px-8 py-6">
                        <span class="text-sm font-bold text-slate-700"><?= $student['lessons_done'] ?> Lessons</span>
                    </td>
                    <td class="px-8 py-6 text-sm text-slate-500">
                        <?= date('M d, Y', strtotime($student['created_at'])) ?>
                    </td>
                    <td class="px-8 py-6 text-right">
                        <button class="text-slate-400 hover:text-indigo-600 transition-colors p-2">
                            <i class="fas fa-ellipsis-h"></i>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
