<?php
require_once '../includes/config.php';

$success_message = '';
$error_message = '';
$category = null;

// Get category ID from URL
$category_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($category_id <= 0) {
    header('Location: index.php');
    exit;
}

// Fetch category data
try {
    $stmt = $pdo->prepare("SELECT id, name, description FROM categories WHERE id = ?");
    $stmt->execute([$category_id]);
    $category = $stmt->fetch();
    
    if (!$category) {
        header('Location: index.php');
        exit;
    }
} catch (PDOException $e) {
    header('Location: index.php?error=' . urlencode('Lỗi database: ' . $e->getMessage()));
    exit;
}

// Handle delete confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    try {
        // Delete the category
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $result = $stmt->execute([$category_id]);
        
        if ($result) {
            // Redirect with success message
            header('Location: index.php?success=' . urlencode('Danh mục "' . $category['name'] . '" đã được xóa thành công!'));
            exit;
        } else {
            $error_message = 'Có lỗi xảy ra khi xóa danh mục!';
        }
        
    } catch (PDOException $e) {
        $error_message = 'Lỗi database: ' . $e->getMessage();
    }
}

include '../includes/header.php'; 
?>

<body class="font-inter bg-slate-50 dark:bg-slate-900 transition-colors duration-300">
    <!-- Sidebar -->
    <div id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-white dark:bg-slate-800 border-r border-slate-200 dark:border-slate-700 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
        <div class="flex items-center justify-between h-16 px-6 border-b border-slate-200 dark:border-slate-700">
            <h1 class="text-xl font-bold text-slate-800 dark:text-white">Admin Panel</h1>
            <button id="sidebar-close" class="lg:hidden">
                <i class="fas fa-times text-slate-600 dark:text-slate-300"></i>
            </button>
        </div>
        
        <nav class="mt-6">
            <div class="px-6 py-2">
                <p class="text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Menu chính</p>
            </div>
            
            <div class="mt-2">
                <a href="../index.html" class="flex items-center px-6 py-3 text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-slate-50 dark:hover:bg-slate-700">
                    <i class="fas fa-chart-bar w-5 h-5 mr-3"></i>
                    Dashboard
                </a>
                <a href="../posts.html" class="flex items-center px-6 py-3 text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-slate-50 dark:hover:bg-slate-700">
                    <i class="fas fa-file-alt w-5 h-5 mr-3"></i>
                    Bài viết
                </a>
                <a href="../comments.html" class="flex items-center px-6 py-3 text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-slate-50 dark:hover:bg-slate-700">
                    <i class="fas fa-comments w-5 h-5 mr-3"></i>
                    Bình luận
                    <span class="ml-auto bg-red-500 text-white text-xs px-2 py-1 rounded-full">5</span>
                </a>
                <a href="index.php" class="flex items-center px-6 py-3 text-sm font-medium text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/20 border-r-2 border-blue-600 dark:border-blue-400">
                    <i class="fas fa-folder w-5 h-5 mr-3"></i>
                    Danh mục
                </a>
                <a href="../tags.html" class="flex items-center px-6 py-3 text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-slate-50 dark:hover:bg-slate-700">
                    <i class="fas fa-tags w-5 h-5 mr-3"></i>
                    Thẻ
                </a>
                <a href="../users.html" class="flex items-center px-6 py-3 text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-slate-50 dark:hover:bg-slate-700">
                    <i class="fas fa-users w-5 h-5 mr-3"></i>
                    Người dùng
                </a>
            </div>

            <div class="px-6 py-2 mt-6">
                <p class="text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Cài đặt</p>
            </div>
            
            <div class="mt-2">
                <a href="../newsletter.html" class="flex items-center px-6 py-3 text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-slate-50 dark:hover:bg-slate-700">
                    <i class="fas fa-envelope w-5 h-5 mr-3"></i>
                    Newsletter
                </a>
                <a href="../settings.html" class="flex items-center px-6 py-3 text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-slate-50 dark:hover:bg-slate-700">
                    <i class="fas fa-cog w-5 h-5 mr-3"></i>
                    Cài đặt chung
                </a>
            </div>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="lg:ml-64">
        <!-- Top Header -->
        <header class="bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <button id="sidebar-toggle" class="lg:hidden mr-4">
                        <i class="fas fa-bars text-slate-600 dark:text-slate-300"></i>
                    </button>
                    <h2 class="text-xl font-semibold text-slate-800 dark:text-white">Xóa danh mục</h2>
                </div>
                
                <div class="flex items-center space-x-4">
                    <button id="theme-toggle" class="p-2 text-slate-600 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400">
                        <i class="fas fa-sun dark:hidden"></i>
                        <i class="fas fa-moon hidden dark:block"></i>
                    </button>
                    
                    <div class="flex items-center space-x-2">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=32&h=32&fit=crop&crop=face" alt="User" class="w-8 h-8 rounded-full">
                        <span class="hidden md:block font-medium text-slate-700 dark:text-slate-300">Minh</span>
                    </div>
                </div>
            </div>
        </header>

        <!-- Content -->
        <main class="p-6">
            <!-- Header Actions -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-slate-800 dark:text-white mb-2">Xác nhận xóa danh mục</h1>
                    <p class="text-slate-600 dark:text-slate-400">Bạn đang chuẩn bị xóa danh mục này</p>
                </div>
                <div class="mt-4 sm:mt-0">
                    <a href="index.php" class="inline-flex items-center px-4 py-2 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300 rounded-lg font-medium transition-colors duration-200">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Quay lại danh sách
                    </a>
                </div>
            </div>

            <!-- Error Message -->
            <?php if (!empty($error_message)): ?>
                <div class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-700 rounded-lg p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-circle text-red-400"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-red-800 dark:text-red-400">
                                <?php echo htmlspecialchars($error_message); ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Delete Confirmation -->
            <div class="max-w-2xl mx-auto">
                <!-- Warning Alert -->
                <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-700 rounded-lg p-6 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-red-400 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-medium text-red-800 dark:text-red-400">Cảnh báo!</h3>
                            <div class="mt-2 text-sm text-red-700 dark:text-red-300">
                                <p class="mb-2">Bạn đang chuẩn bị xóa danh mục này. Hành động này:</p>
                                <ul class="list-disc list-inside space-y-1">
                                    <li><strong>Không thể hoàn tác</strong> sau khi xóa</li>
                                    <li>Có thể ảnh hưởng đến các bài viết đã gán danh mục này</li>
                                    <li>Sẽ xóa vĩnh viễn tất cả dữ liệu liên quan</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Category Information -->
                <div class="bg-white dark:bg-slate-800 rounded-lg border border-slate-200 dark:border-slate-700 shadow-sm mb-6">
                    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700">
                        <h3 class="text-lg font-medium text-slate-900 dark:text-white">Thông tin danh mục sẽ bị xóa</h3>
                    </div>
                    
                    <div class="p-6">
                        <div class="flex items-start space-x-4">
                            <div class="w-16 h-16 bg-red-100 dark:bg-red-900/30 rounded-lg flex items-center justify-center">
                                <i class="fas fa-folder text-red-600 dark:text-red-400 text-2xl"></i>
                            </div>
                            <div class="flex-1">
                                <h4 class="text-xl font-semibold text-slate-900 dark:text-white mb-2">
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </h4>
                                <p class="text-slate-600 dark:text-slate-300 mb-2">
                                    <strong>ID:</strong> <?php echo $category['id']; ?>
                                </p>
                                <p class="text-slate-600 dark:text-slate-300">
                                    <strong>Mô tả:</strong> 
                                    <?php echo $category['description'] ? htmlspecialchars($category['description']) : 'Chưa có mô tả'; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Confirmation Form -->
                <div class="bg-white dark:bg-slate-800 rounded-lg border border-slate-200 dark:border-slate-700 shadow-sm">
                    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700">
                        <h3 class="text-lg font-medium text-slate-900 dark:text-white">Xác nhận xóa</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                            Để xác nhận xóa, vui lòng nhấp vào nút "Xóa danh mục" bên dưới
                        </p>
                    </div>
                    
                    <div class="p-6">
                        <form action="" method="POST" class="space-y-4">
                            <div class="bg-slate-50 dark:bg-slate-700 rounded-lg p-4">
                                <label class="flex items-center">
                                    <input type="checkbox" id="confirm-checkbox" class="rounded border-slate-300 dark:border-slate-600 text-red-600 shadow-sm focus:border-red-300 focus:ring focus:ring-red-200 focus:ring-opacity-50" required>
                                    <span class="ml-2 text-sm text-slate-700 dark:text-slate-300">
                                        Tôi hiểu rằng hành động này không thể hoàn tác và xác nhận muốn xóa danh mục 
                                        <strong>"<?php echo htmlspecialchars($category['name']); ?>"</strong>
                                    </span>
                                </label>
                            </div>
                            
                            <div class="flex items-center justify-between pt-4">
                                <a href="index.php" class="inline-flex items-center px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-md shadow-sm text-sm font-medium text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-700 hover:bg-slate-50 dark:hover:bg-slate-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                                    <i class="fas fa-times mr-2"></i>
                                    Hủy bỏ
                                </a>
                                
                                <button type="submit" name="confirm_delete" id="delete-button" disabled class="inline-flex items-center px-6 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed">
                                    <i class="fas fa-trash mr-2"></i>
                                    Xóa danh mục
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script src="../js/admin.js"></script>
    <script>
        // Enable/disable delete button based on checkbox
        document.getElementById('confirm-checkbox').addEventListener('change', function() {
            const deleteButton = document.getElementById('delete-button');
            deleteButton.disabled = !this.checked;
        });
        
        // Additional confirmation on form submit
        document.querySelector('form').addEventListener('submit', function(e) {
            const categoryName = "<?php echo addslashes($category['name']); ?>";
            if (!confirm('Bạn có THỰC SỰ chắc chắn muốn xóa danh mục "' + categoryName + '"?\n\nHành động này KHÔNG THỂ HOÀN TÁC!')) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>
