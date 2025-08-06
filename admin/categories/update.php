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
    $error_message = 'Lỗi database: ' . $e->getMessage();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['category_name'] ?? '');
    $description = trim($_POST['category_description'] ?? '');
    
    // Validate input
    if (empty($name)) {
        $error_message = 'Tên danh mục không được để trống!';
    } else {
        try {
            // Check if category name already exists (excluding current category)
            $check_stmt = $pdo->prepare("SELECT COUNT(*) FROM categories WHERE name = ? AND id != ?");
            $check_stmt->execute([$name, $category_id]);
            
            if ($check_stmt->fetchColumn() > 0) {
                $error_message = 'Tên danh mục đã tồn tại. Vui lòng chọn tên khác!';
            } else {
                // Update category
                $stmt = $pdo->prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?");
                $result = $stmt->execute([$name, $description, $category_id]);
                
                if ($result) {
                    $success_message = 'Danh mục "' . htmlspecialchars($name) . '" đã được cập nhật thành công!';
                    // Update local category data to reflect changes
                    $category['name'] = $name;
                    $category['description'] = $description;
                } else {
                    $error_message = 'Có lỗi xảy ra khi cập nhật danh mục!';
                }
            }
            
        } catch (PDOException $e) {
            $error_message = 'Lỗi database: ' . $e->getMessage();
        }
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
                    <h2 class="text-xl font-semibold text-slate-800 dark:text-white">Cập nhật danh mục</h2>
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
                    <h1 class="text-2xl font-bold text-slate-800 dark:text-white mb-2">Cập nhật danh mục</h1>
                    <p class="text-slate-600 dark:text-slate-400">Chỉnh sửa thông tin danh mục "<?php echo htmlspecialchars($category['name']); ?>"</p>
                </div>
                <div class="mt-4 sm:mt-0">
                    <a href="index.php" class="inline-flex items-center px-4 py-2 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300 rounded-lg font-medium transition-colors duration-200">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Quay lại danh sách
                    </a>
                </div>
            </div>

            <!-- Messages -->
            <?php if (!empty($success_message)): ?>
                <div class="mb-6 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-700 rounded-lg p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-check-circle text-green-400"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-green-800 dark:text-green-400">
                                <?php echo htmlspecialchars($success_message); ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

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

            <!-- Update Form -->
            <div class="max-w-2xl mx-auto">
                <!-- Current Category Info -->
                <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-lg p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-info-circle text-blue-400"></i>
                        </div>
                        <div class="ml-3">
                            <h4 class="text-sm font-medium text-blue-800 dark:text-blue-400">Thông tin hiện tại</h4>
                            <div class="mt-2 text-sm text-blue-700 dark:text-blue-300">
                                <p><strong>ID:</strong> <?php echo $category['id']; ?></p>
                                <p><strong>Tên:</strong> <?php echo htmlspecialchars($category['name']); ?></p>
                                <p><strong>Mô tả:</strong> <?php echo $category['description'] ? htmlspecialchars($category['description']) : 'Chưa có mô tả'; ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Update Category Form -->
                <div class="bg-white dark:bg-slate-800 rounded-lg border border-slate-200 dark:border-slate-700 shadow-sm">
                    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700">
                        <h3 class="text-lg font-medium text-slate-900 dark:text-white">Chỉnh sửa thông tin</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Cập nhật thông tin danh mục</p>
                    </div>
                    
                    <form action="" method="POST" class="p-6 space-y-6">
                        <div>
                            <label for="category-name" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                Tên danh mục <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="category-name" 
                                name="category_name" 
                                required 
                                value="<?php echo htmlspecialchars($_POST['category_name'] ?? $category['name']); ?>"
                                class="block w-full px-3 py-2 bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 rounded-md shadow-sm text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-transparent transition duration-200"
                                placeholder="Ví dụ: Công nghệ, Du lịch, Ẩm thực...">
                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Tên danh mục phải là duy nhất và không được để trống</p>
                        </div>
                        
                        <div>
                            <label for="category-description" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                Mô tả danh mục
                            </label>
                            <textarea 
                                id="category-description" 
                                name="category_description" 
                                rows="4" 
                                class="block w-full px-3 py-2 bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 rounded-md shadow-sm text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-transparent transition duration-200 resize-none"
                                placeholder="Nhập mô tả chi tiết về danh mục này..."><?php echo htmlspecialchars($_POST['category_description'] ?? $category['description']); ?></textarea>
                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Mô tả giúp người đọc hiểu rõ hơn về nội dung của danh mục (tùy chọn)</p>
                        </div>
                        
                        <div class="flex items-center justify-between pt-4 border-t border-slate-200 dark:border-slate-700">
                            <a href="index.php" class="inline-flex items-center px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-md shadow-sm text-sm font-medium text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-700 hover:bg-slate-50 dark:hover:bg-slate-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                                <i class="fas fa-times mr-2"></i>
                                Hủy bỏ
                            </a>
                            
                            <button type="submit" class="inline-flex items-center px-6 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                                <i class="fas fa-save mr-2"></i>
                                Cập nhật danh mục
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- Quick Tips -->
                <div class="mt-6 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-700 rounded-lg p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-amber-400"></i>
                        </div>
                        <div class="ml-3">
                            <h4 class="text-sm font-medium text-amber-800 dark:text-amber-400">Lưu ý</h4>
                            <ul class="mt-2 text-sm text-amber-700 dark:text-amber-300 space-y-1">
                                <li>• Việc thay đổi tên danh mục có thể ảnh hưởng đến các bài viết đã gán danh mục này</li>
                                <li>• Tên danh mục mới không được trùng với các danh mục khác</li>
                                <li>• Mô tả có thể để trống nếu không cần thiết</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script src="../js/admin.js"></script>
</body>
</html>
