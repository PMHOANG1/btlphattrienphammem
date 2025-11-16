<?php
// Dữ liệu giả lập cho trang Quản lý Hoạt Động
$activity_list = [
    ['id' => 'HD001', 'name' => 'Hiến máu tình nguyện lần 1', 'date' => '2025-11-20', 'location' => 'Sân vận động', 'points' => 10, 'status' => 'Pending'],
    ['id' => 'HD002', 'name' => 'Giải bóng đá sinh viên HUFI', 'date' => '2025-12-05', 'location' => 'Sân 5 người', 'points' => 25, 'status' => 'Active'],
    ['id' => 'HD003', 'name' => 'Workshop Kỹ năng mềm', 'date' => '2025-11-25', 'location' => 'Phòng H501', 'points' => 5, 'status' => 'Finished'],
];

// Hàm dùng chung để tạo sidebar (Được tái sử dụng từ quanly_quantri.php)
function render_sidebar($active_page) {
    $menu_items = [
        ['href' => 'home_admin.php', 'icon' => 'fas fa-home', 'label' => 'HOME'],
        ['href' => 'quanly.php', 'icon' => 'fas fa-user-shield', 'label' => 'QUẢN TRỊ'],
        ['href' => 'them_hoat_dong.php', 'icon' => 'fas fa-list-alt', 'label' => 'HOẠT ĐỘNG'],
        ['href' => 'quanly_noiquy.php', 'icon' => 'fas fa-gavel', 'label' => 'NỘI QUY - VI PHẠM'],
        ['href' => 'quanly_phanhoi.php', 'icon' => 'fas fa-comment', 'label' => 'PHẢN HỒI'],
        ['href' => 'quanly_ketqua.php', 'icon' => 'fas fa-chart-bar', 'label' => 'KẾT QUẢ'],
    ];

    $html = '<div class="hufi-logo" style="padding: 15px 20px; font-weight: 700; font-size: 1.5em; color: white;">HUFI</div>';
    $html .= '<div class="user-profile">';
    $html .= '<img src="https://placehold.co/40x40/007bff/ffffff?text=AD" onerror="this.onerror=null;this.src=\'https://via.placeholder.com/40\';" alt="Admin Avatar">';
    $html .= '<div><strong>AdminStord</strong><small>Administrator</small>';
    $html .= '<div style="font-size: 12px; display: flex; align-items: center;">';
    $html .= '<span style="height: 8px; width: 8px; background-color: #28a745; border-radius: 50%; display: inline-block; margin-right: 5px;"></span>Online</div></div>';
    $html .= '</div>';
    
    $html .= '<div class="sidebar-menu">';
    foreach ($menu_items as $item) {
        $active_class = (basename($item['href']) === $active_page) ? 'active' : '';
        $html .= '<a href="' . $item['href'] . '" class="' . $active_class . '">';
        $html .= '<i class="' . $item['icon'] . '"></i> ' . $item['label'] . '</a>';
    }
    $html .= '<div style="text-align: center; padding: 15px; border-top: 1px solid #343a40;">';
    $html .= '<button style="background-color: #dc3545; border: none; color: white; padding: 8px 15px; border-radius: 4px; cursor: pointer;"><i class="fas fa-power-off"></i> Đăng xuất</button>';
    $html .= '</div>';
    $html .= '</div>';

    return $html;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Hoạt Động | DNU Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* CSS dùng chung */
        :root { --hufi-blue: #007bff; --sidebar-bg: #212529; --sidebar-width: 250px; }
        body { font-family: 'Roboto', sans-serif; background-color: #f4f7f6; margin: 0; padding: 0; display: flex; min-height: 100vh; }
        .sidebar { width: var(--sidebar-width); background-color: var(--sidebar-bg); color: #f8f9fa; height: 100vh; position: fixed; overflow-y: auto; transition: transform 0.3s ease-in-out; z-index: 1000; }
        .user-profile { padding: 15px; display: flex; align-items: center; gap: 10px; border-bottom: 1px solid #343a40; }
        .user-profile img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; }
        .user-profile small { display: block; font-size: 11px; color: #adb5bd; }
        .sidebar-menu a { display: flex; align-items: center; color: #f8f9fa; text-decoration: none; padding: 15px 20px; font-weight: 500; border-left: 5px solid transparent; gap: 10px; }
        .sidebar-menu a.active { background-color: #007bff; border-left-color: #ffc107; }
        .sidebar-menu a:hover:not(.active) { background-color: #343a40; }
        .menu-toggle { display: none; position: fixed; top: 15px; left: 15px; z-index: 1001; background: var(--hufi-blue); color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
        .main-content { margin-left: var(--sidebar-width); flex-grow: 1; padding: 20px; transition: margin-left 0.3s ease-in-out; }
        .content-card { background-color: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08); }
        
        /* Cụ thể cho trang này */
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; font-size: 14px; }
        th { background-color: #f8f9fa; font-weight: 700; color: #333; }
        tr:hover { background-color: #f1f1f1; }
        
        .status-Pending { background-color: #fff3cd; color: #856404; padding: 4px 8px; border-radius: 4px; font-weight: 500; }
        .status-Active { background-color: #d4edda; color: #155724; padding: 4px 8px; border-radius: 4px; font-weight: 500; }
        .status-Finished { background-color: #e2e3e5; color: #495057; padding: 4px 8px; border-radius: 4px; font-weight: 500; }
        
        .action-btn { background-color: var(--hufi-blue); color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; margin-right: 5px; transition: background-color 0.2s; }
        .action-btn:hover { background-color: #0056b3; }
        .add-btn { background-color: #28a745; margin-bottom: 15px; }
        .add-btn:hover { background-color: #1e7e34; }

        /* CSS cho Modal */
        .modal { display: none; position: fixed; z-index: 1002; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.6); padding-top: 50px; }
        .modal-content { background-color: #fefefe; margin: 5% auto; padding: 20px; border: 1px solid #888; width: 90%; max-width: 500px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3); animation: fadeIn 0.3s; }
        @keyframes fadeIn { from {opacity: 0;} to {opacity: 1;} }
        .close-btn { color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer; }
        .close-btn:hover, .close-btn:focus { color: #333; text-decoration: none; cursor: pointer; }
        .modal-content label { display: block; margin-top: 10px; font-weight: 500; color: #333; }
        .modal-content input[type="text"],
        .modal-content input[type="date"],
        .modal-content input[type="number"],
        .modal-content select { width: 100%; padding: 10px; margin: 5px 0 15px 0; display: inline-block; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .modal-content .action-btn { width: 100%; padding: 10px; margin-top: 10px; }
        

        @media (max-width: 768px) {
            .sidebar { width: 100%; max-width: var(--sidebar-width); transform: translateX(-100%); position: fixed; top: 0; }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; padding-top: 70px; }
            .menu-toggle { display: block; }
            .table-container { overflow-x: auto; }
            table { width: 800px; } /* Tăng chiều rộng để phù hợp với nhiều cột hơn */
        }
        .overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 999; }
        .overlay.active { display: block; }
    </style>
</head>
<body>
    <button class="menu-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i> Menu</button>
    
    <div class="sidebar" id="sidebar">
        <?php echo render_sidebar('them_hoat_dong.php'); ?>
    </div>

    <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

    <div class="main-content">
        <h1 style="color: #333; margin-top: 0; border-bottom: 1px solid #ccc; padding-bottom: 10px;"><i class="fas fa-list-alt"></i> Quản Lý Hoạt Động</h1>

        <button class="action-btn add-btn"><i class="fas fa-plus"></i> Thêm Hoạt Động Mới</button>

        <div class="content-card">
            <h3>Danh Sách Hoạt Động</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Mã HD</th>
                            <th>Tên Hoạt Động</th>
                            <th>Ngày Tổ Chức</th>
                            <th>Địa Điểm</th>
                            <th>Điểm RL</th>
                            <th>Trạng Thái</th>
                            <th>Thao Tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($activity_list as $activity): ?>
                        <tr>
                            <td><?= $activity['id'] ?></td>
                            <td><?= $activity['name'] ?></td>
                            <td><?= $activity['date'] ?></td>
                            <td><?= $activity['location'] ?></td>
                            <td><?= $activity['points'] ?></td>
                            <td>
                                <span class="status-<?= $activity['status'] ?>">
                                    <?= $activity['status'] ?>
                                </span>
                            </td>
                            <td>
                                <button class="action-btn edit-btn" title="Chỉnh sửa"><i class="fas fa-edit"></i></button>
                                <button class="action-btn delete-btn" style="background-color: #dc3545;" title="Xóa"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="activityModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeModal()">&times;</span>
            <h2 id="modalTitle">Thêm Hoạt Động Mới</h2>
            <form id="activityForm">
                <input type="hidden" id="activityId" name="id">

                <label for="activityName">Tên Hoạt Động:</label>
                <input type="text" id="activityName" name="name" required>

                <label for="activityDate">Ngày Tổ Chức:</label>
                <input type="date" id="activityDate" name="date" required>
                
                <label for="activityLocation">Địa Điểm:</label>
                <input type="text" id="activityLocation" name="location" required>
                
                <label for="activityPoints">Điểm Rèn Luyện (RL):</label>
                <input type="number" id="activityPoints" name="points" min="1" required>

                <label for="activityStatus">Trạng Thái:</label>
                <select id="activityStatus" name="status" required>
                    <option value="Pending">Pending (Chờ duyệt)</option>
                    <option value="Active">Active (Đang diễn ra/Sắp diễn ra)</option>
                    <option value="Finished">Finished (Đã kết thúc)</option>
                </select>

                <button type="submit" id="submitBtn" class="action-btn">Lưu Thay Đổi</button>
            </form>
        </div>
    </div>
    <script>
        // --- KHAI BÁO BIẾN DÙNG CHUNG ---
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const modal = document.getElementById('activityModal');
        const modalTitle = document.getElementById('modalTitle');
        const activityForm = document.getElementById('activityForm');
        const submitBtn = document.getElementById('submitBtn');

        // --- CÁC HÀM CƠ BẢN VỀ GIAO DIỆN ---
        function toggleSidebar() {
            sidebar.classList.toggle('open');
            overlay.classList.toggle('active');
        }
        
        function updateMainContentMargin() {
            const mainContent = document.querySelector('.main-content');
            const sidebarWidth = sidebar.offsetWidth; 
            if (window.innerWidth > 768) {
                mainContent.style.marginLeft = `${sidebarWidth}px`;
            } else {
                mainContent.style.marginLeft = '0';
            }
        }
        window.addEventListener('resize', updateMainContentMargin);
        window.addEventListener('load', updateMainContentMargin);

        // --- CÁC HÀM XỬ LÝ MODAL (THÊM/SỬA/XÓA) ---
        
        function openModal() {
            modal.style.display = "block";
        }

        function closeModal() {
            modal.style.display = "none";
            activityForm.reset(); 
        }

        window.onclick = function(event) {
            if (event.target == modal) {
                closeModal();
            }
        }
        
        // Xử lý nút THÊM HOẠT ĐỘNG MỚI
        document.querySelector('.add-btn').onclick = function() {
            modalTitle.textContent = 'Thêm Hoạt Động Mới';
            submitBtn.textContent = 'Thêm Mới';
            activityForm.action = 'add_activity.php'; // Hành động giả lập
            openModal();
        };

        // Xử lý nút SỬA (trong bảng)
        document.querySelectorAll('.edit-btn').forEach(button => {
            button.onclick = function() {
                modalTitle.textContent = 'Chỉnh Sửa Thông Tin Hoạt Động';
                submitBtn.textContent = 'Cập Nhật';
                activityForm.action = 'edit_activity.php'; // Hành động giả lập
                
                // Lấy dữ liệu từ hàng (giả lập)
                const row = this.closest('tr');
                document.getElementById('activityId').value = row.cells[0].textContent;
                document.getElementById('activityName').value = row.cells[1].textContent;
                document.getElementById('activityDate').value = row.cells[2].textContent;
                document.getElementById('activityLocation').value = row.cells[3].textContent;
                document.getElementById('activityPoints').value = row.cells[4].textContent;
                document.getElementById('activityStatus').value = row.cells[5].querySelector('span').textContent.trim();
                
                openModal();
            };
        });

        // Xử lý nút XÓA (trong bảng)
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.onclick = function() {
                const activityId = this.closest('tr').cells[0].textContent;
                const activityName = this.closest('tr').cells[1].textContent;

                if (confirm(`Bạn có chắc chắn muốn XÓA hoạt động "${activityName}" (${activityId}) không? (Thao tác GIẢ LẬP)`)) {
                    alert(`Đã thực hiện yêu cầu XÓA hoạt động ID: ${activityId}`);
                }
            };
        });

        // Xử lý sự kiện SUBMIT form (giả lập)
        activityForm.addEventListener('submit', function(e) {
            e.preventDefault(); 
            const actionType = modalTitle.textContent.includes('Thêm') ? 'thêm mới' : 'cập nhật';
            alert(`Yêu cầu ${actionType} hoạt động đã được gửi đi (GIẢ LẬP)`);
            closeModal();
        });
    </script>
</body>
</html>