<?php
// Dữ liệu giả lập cho trang Quản lý Nội Quy - Vi Phạm
$rule_list = [
    ['id' => 'NQ001', 'content' => 'Không hút thuốc trong khuôn viên trường.', 'level' => 'Nghiêm trọng', 'fine' => 'Trừ 20 điểm RL', 'status' => 'Active'],
    ['id' => 'NQ002', 'content' => 'Đến lớp trễ quá 15 phút.', 'level' => 'Nhẹ', 'fine' => 'Trừ 5 điểm RL', 'status' => 'Active'],
    ['id' => 'NQ003', 'content' => 'Gian lận trong thi cử.', 'level' => 'Rất nghiêm trọng', 'fine' => 'Đình chỉ học 1 kỳ', 'status' => 'Active'],
];

// Hàm dùng chung để tạo sidebar (Đảm bảo mục NỘI QUY - VI PHẠM active)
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
    <title>Quản Lý Nội Quy - Vi Phạm | HUFI Admin</title>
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
        
        .status-Active { background-color: #d4edda; color: #155724; padding: 4px 8px; border-radius: 4px; font-weight: 500; }
        .status-Inactive { background-color: #f8d7da; color: #721c24; padding: 4px 8px; border-radius: 4px; font-weight: 500; }
        
        .action-btn { background-color: var(--hufi-blue); color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; margin-right: 5px; transition: background-color 0.2s; }
        .action-btn:hover { background-color: #0056b3; }
        .add-btn { background-color: #28a745; margin-bottom: 15px; }
        .add-btn:hover { background-color: #1e7e34; }

        /* CSS cho Modal */
        .modal { display: none; position: fixed; z-index: 1002; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.6); padding-top: 50px; }
        .modal-content { background-color: #fefefe; margin: 5% auto; padding: 20px; border: 1px solid #888; width: 90%; max-width: 600px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3); animation: fadeIn 0.3s; }
        @keyframes fadeIn { from {opacity: 0;} to {opacity: 1;} }
        .close-btn { color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer; }
        .close-btn:hover, .close-btn:focus { color: #333; text-decoration: none; cursor: pointer; }
        .modal-content label { display: block; margin-top: 10px; font-weight: 500; color: #333; }
        .modal-content input[type="text"],
        .modal-content textarea,
        .modal-content select { width: 100%; padding: 10px; margin: 5px 0 15px 0; display: inline-block; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .modal-content .action-btn { width: 100%; padding: 10px; margin-top: 10px; }
        

        @media (max-width: 768px) {
            .sidebar { width: 100%; max-width: var(--sidebar-width); transform: translateX(-100%); position: fixed; top: 0; }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; padding-top: 70px; }
            .menu-toggle { display: block; }
            .table-container { overflow-x: auto; }
            table { width: 750px; } 
        }
        .overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 999; }
        .overlay.active { display: block; }
    </style>
</head>
<body>
    <button class="menu-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i> Menu</button>
    
    <div class="sidebar" id="sidebar">
        <?php echo render_sidebar('quanly_noiquy.php'); ?>
    </div>

    <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

    <div class="main-content">
        <h1 style="color: #333; margin-top: 0; border-bottom: 1px solid #ccc; padding-bottom: 10px;"><i class="fas fa-gavel"></i> Quản Lý Nội Quy - Vi Phạm</h1>

        <button class="action-btn add-btn"><i class="fas fa-plus"></i> Thêm Nội Quy/Vi Phạm Mới</button>

        <div class="content-card">
            <h3>Danh Sách Nội Quy & Mức Phạt</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Mã NQ</th>
                            <th>Nội Dung Vi Phạm</th>
                            <th>Mức Độ</th>
                            <th>Hình Thức Phạt</th>
                            <th>Trạng Thái</th>
                            <th>Thao Tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rule_list as $rule): ?>
                        <tr>
                            <td><?= $rule['id'] ?></td>
                            <td><?= $rule['content'] ?></td>
                            <td><?= $rule['level'] ?></td>
                            <td><?= $rule['fine'] ?></td>
                            <td>
                                <span class="status-<?= $rule['status'] ?>">
                                    <?= $rule['status'] ?>
                                </span>
                            </td>
                            <td>
                                <button class="action-btn edit-btn" title="Chỉnh sửa"><i class="fas fa-edit"></i></button>
                                <button class="action-btn delete-btn" style="background-color: #dc3545;" title="Xóa/Vô hiệu hóa"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="ruleModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeModal()">&times;</span>
            <h2 id="modalTitle">Thêm Nội Quy Mới</h2>
            <form id="ruleForm">
                <input type="hidden" id="ruleId" name="id">

                <label for="ruleContent">Nội Dung Vi Phạm:</label>
                <textarea id="ruleContent" name="content" rows="3" required></textarea>

                <label for="ruleLevel">Mức Độ:</label>
                <select id="ruleLevel" name="level" required>
                    <option value="Nhẹ">Nhẹ</option>
                    <option value="Nghiêm trọng">Nghiêm trọng</option>
                    <option value="Rất nghiêm trọng">Rất nghiêm trọng</option>
                </select>
                
                <label for="ruleFine">Hình Thức Phạt:</label>
                <input type="text" id="ruleFine" name="fine" placeholder="Ví dụ: Trừ 5 điểm RL hoặc Cảnh cáo" required>
                
                <label for="ruleStatus">Trạng Thái:</label>
                <select id="ruleStatus" name="status" required>
                    <option value="Active">Active (Áp dụng)</option>
                    <option value="Inactive">Inactive (Ngừng áp dụng)</option>
                </select>

                <button type="submit" id="submitBtn" class="action-btn">Lưu Thay Đổi</button>
            </form>
        </div>
    </div>
    <script>
        // --- KHAI BÁO BIẾN DÙNG CHUNG ---
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const modal = document.getElementById('ruleModal');
        const modalTitle = document.getElementById('modalTitle');
        const ruleForm = document.getElementById('ruleForm');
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
            ruleForm.reset(); 
        }

        window.onclick = function(event) {
            if (event.target == modal) {
                closeModal();
            }
        }
        
        // Xử lý nút THÊM NỘI QUY MỚI
        document.querySelector('.add-btn').onclick = function() {
            modalTitle.textContent = 'Thêm Nội Quy/Vi Phạm Mới';
            submitBtn.textContent = 'Thêm Mới';
            ruleForm.action = 'add_rule.php'; // Hành động giả lập
            openModal();
        };

        // Xử lý nút SỬA (trong bảng)
        document.querySelectorAll('.edit-btn').forEach(button => {
            button.onclick = function() {
                modalTitle.textContent = 'Chỉnh Sửa Nội Quy/Vi Phạm';
                submitBtn.textContent = 'Cập Nhật';
                ruleForm.action = 'edit_rule.php'; // Hành động giả lập
                
                // Lấy dữ liệu từ hàng (giả lập)
                const row = this.closest('tr');
                document.getElementById('ruleId').value = row.cells[0].textContent;
                document.getElementById('ruleContent').value = row.cells[1].textContent;
                document.getElementById('ruleLevel').value = row.cells[2].textContent.trim();
                document.getElementById('ruleFine').value = row.cells[3].textContent;
                document.getElementById('ruleStatus').value = row.cells[4].querySelector('span').textContent.trim();
                
                openModal();
            };
        });

        // Xử lý nút XÓA/VÔ HIỆU HÓA (trong bảng)
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.onclick = function() {
                const ruleId = this.closest('tr').cells[0].textContent;
                const ruleContent = this.closest('tr').cells[1].textContent;

                if (confirm(`Bạn có chắc chắn muốn XÓA/VÔ HIỆU HÓA Nội quy "${ruleContent}" (${ruleId}) không? (Thao tác GIẢ LẬP)`)) {
                    alert(`Đã thực hiện yêu cầu XÓA/VÔ HIỆU HÓA Nội quy ID: ${ruleId}`);
                }
            };
        });

        // Xử lý sự kiện SUBMIT form (giả lập)
        ruleForm.addEventListener('submit', function(e) {
            e.preventDefault(); 
            const actionType = modalTitle.textContent.includes('Thêm') ? 'thêm mới' : 'cập nhật';
            alert(`Yêu cầu ${actionType} Nội quy đã được gửi đi (GIẢ LẬP)`);
            closeModal();
        });
    </script>
</body>
</html>