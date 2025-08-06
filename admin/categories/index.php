<?php
require_once '../includes/config.php';

// Handle success/error messages from URL parameters
$success_message = isset($_GET['success']) ? $_GET['success'] : '';
$error_message = isset($_GET['error']) ? $_GET['error'] : '';

// Query to get all categories
try {
    $stmt = $pdo->prepare("SELECT id, name, description FROM categories ORDER BY id DESC");
    $stmt->execute();
    $categories = $stmt->fetchAll();
    
    // display categories
    // die(print_r($categories)); // Debugging line to check categories
    
} catch (PDOException $e) {
    $error_message = "Lỗi database: " . $e->getMessage();
    $categories = [];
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
                    <h2 class="text-xl font-semibold text-slate-800 dark:text-white">Quản lý Danh mục</h2>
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
                    <h1 class="text-2xl font-bold text-slate-800 dark:text-white mb-2">Danh mục</h1>
                    <p class="text-slate-600 dark:text-slate-400">Quản lý danh mục bài viết (<?php echo count($categories); ?> danh mục)</p>
                </div>
                <a href="create.php" class="mt-4 sm:mt-0 bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white px-4 py-2 rounded-lg font-medium flex items-center space-x-2">
                    <i class="fas fa-plus"></i>
                    <span>Tạo danh mục mới</span>
                </a>
            </div>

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

            <!-- Categories Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php if (empty($categories)): ?>
                    <!-- No categories message -->
                    <div class="col-span-full text-center py-12">
                        <div class="w-16 h-16 bg-slate-100 dark:bg-slate-700 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-folder-open text-slate-400 dark:text-slate-500 text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-medium text-slate-900 dark:text-white mb-2">Chưa có danh mục nào</h3>
                        <p class="text-slate-500 dark:text-slate-400 mb-4">Hãy tạo danh mục đầu tiên để bắt đầu</p>
                        <a href="create.php" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium">
                            <i class="fas fa-plus mr-2"></i>
                            Tạo danh mục đầu tiên
                        </a>
                    </div>
                <?php else: ?>
                    <?php foreach ($categories as $index => $category): ?>
                        <?php
                        // Array of colors and icons for visual variety
                        $colors = ['blue', 'green', 'purple', 'orange', 'red', 'indigo', 'pink', 'yellow'];
                        $icons = ['fa-laptop-code', 'fa-map-marked-alt', 'fa-user-graduate', 'fa-book', 'fa-music', 'fa-camera', 'fa-utensils', 'fa-dumbbell'];
                        $color = $colors[$index % count($colors)];
                        $icon = $icons[$index % count($icons)];
                        ?>
                        <!-- Category Card -->
                        <div class="bg-white dark:bg-slate-800 rounded-lg border border-slate-200 dark:border-slate-700 p-6 hover:shadow-lg transition-shadow">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-12 h-12 bg-<?php echo $color; ?>-100 dark:bg-<?php echo $color; ?>-900/30 rounded-lg flex items-center justify-center">
                                        <i class="fas <?php echo htmlspecialchars($icon); ?> text-<?php echo $color; ?>-600 dark:text-<?php echo $color; ?>-400 text-xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold text-slate-900 dark:text-white"><?php echo htmlspecialchars($category['name']); ?></h3>
                                        <p class="text-sm text-slate-500 dark:text-slate-400">ID: <?php echo $category['id']; ?></p>
                                    </div>
                                </div>
                                <div class="flex space-x-2">
                                    <a href="update.php?id=<?php echo $category['id']; ?>" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300" title="Sửa">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button onclick="deleteCategory(<?php echo $category['id']; ?>)" class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300" title="Xóa">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <p class="text-slate-600 dark:text-slate-300 mb-4">
                                <?php echo $category['description'] ? htmlspecialchars($category['description']) : 'Chưa có mô tả'; ?>
                            </p>
                            
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4 text-sm text-slate-500 dark:text-slate-400">
                                    <span class="flex items-center space-x-1">
                                        <i class="fas fa-hashtag"></i>
                                        <span>#{<?php echo $category['id']; ?>}</span>
                                    </span>
                                </div>
                                <span class="px-2 py-1 text-xs bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-400 rounded">
                                    Hoạt động
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <!-- Add Category Card -->
                <a href="create.php" class="group">
                    <div class="bg-white dark:bg-slate-800 rounded-lg border-2 border-dashed border-slate-300 dark:border-slate-600 p-6 hover:border-blue-400 dark:hover:border-blue-500 transition-colors cursor-pointer group-hover:bg-slate-50 dark:group-hover:bg-slate-700/50">
                        <div class="text-center">
                            <div class="w-12 h-12 bg-slate-100 dark:bg-slate-700 rounded-lg flex items-center justify-center mx-auto mb-3 group-hover:bg-blue-100 dark:group-hover:bg-blue-900/30 transition-colors">
                                <i class="fas fa-plus text-slate-400 dark:text-slate-500 text-xl group-hover:text-blue-600 dark:group-hover:text-blue-400"></i>
                            </div>
                            <h3 class="text-lg font-semibold text-slate-600 dark:text-slate-400 mb-2 group-hover:text-blue-600 dark:group-hover:text-blue-400">Thêm danh mục mới</h3>
                            <p class="text-sm text-slate-500 dark:text-slate-500">Nhấp để tạo danh mục mới</p>
                        </div>
                    </div>
                </a>
            </div>
        </main>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script src="../js/admin.js"></script>
    <script>
        function deleteCategory(id) {
            // Get category name from the card
            const categoryCard = event.target.closest('.bg-white');
            const categoryName = categoryCard.querySelector('h3').textContent.trim();
            
            // Multiple confirmation prompts
            const firstConfirm = confirm(
                `⚠️  CẢNH BÁO XÓA DANH MỤC  ⚠️\n\n` +
                `Bạn đang chuẩn bị xóa danh mục: "${categoryName}"\n\n` +
                `❌ Hành động này KHÔNG THỂ HOÀN TÁC!\n` +
                `❌ Có thể ảnh hưởng đến các bài viết liên quan\n` +
                `❌ Tất cả dữ liệu sẽ bị xóa vĩnh viễn\n\n` +
                `Bạn có chắc chắn muốn tiếp tục?`
            );
            
            if (firstConfirm) {
                const secondConfirm = confirm(
                    `🔴 XÁC NHẬN LẦN CUỐI 🔴\n\n` +
                    `Bạn THỰC SỰ muốn xóa danh mục "${categoryName}"?\n\n` +
                    `Nhấn OK để xóa vĩnh viễn\n` +
                    `Nhấn Cancel để hủy bỏ`
                );
                
                if (secondConfirm) {
                    // Show loading indicator
                    const button = event.target.closest('button');
                    const originalHTML = button.innerHTML;
                    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                    button.disabled = true;
                    
                    // Redirect to delete page
                    window.location.href = 'delete.php?id=' + id;
                } else {
                    // User cancelled
                    showNotification('Đã hủy bỏ việc xóa danh mục', 'info');
                }
            } else {
                // User cancelled
                showNotification('Đã hủy bỏ việc xóa danh mục', 'info');
            }
        }
        
        // Helper function to show notifications
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg transform translate-x-full transition-transform duration-300 ${
                type === 'info' ? 'bg-blue-500 text-white' : 
                type === 'success' ? 'bg-green-500 text-white' : 
                'bg-red-500 text-white'
            }`;
            notification.innerHTML = `
                <div class="flex items-center">
                    <i class="fas ${type === 'info' ? 'fa-info-circle' : type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-2"></i>
                    <span>${message}</span>
                </div>
            `;
            
            document.body.appendChild(notification);
            
            // Animate in
            setTimeout(() => {
                notification.classList.remove('translate-x-full');
            }, 100);
            
            // Animate out and remove
            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 3000);
        }
        
        // Auto-hide success/error messages after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.bg-green-50, .bg-red-50');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.transition = 'opacity 0.5s ease-out';
                    alert.style.opacity = '0';
                    setTimeout(() => {
                        if (alert.parentNode) {
                            alert.parentNode.removeChild(alert);
                        }
                    }, 500);
                }, 5000);
            });
        });
    </script>
</body>
</html>
