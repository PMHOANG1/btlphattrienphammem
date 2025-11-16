<?php
// Dữ liệu giả lập cho Danh mục Giảng viên
$lecturer_list = [
    ['id' => 'GV001', 'name' => 'Nguyễn Anh Tuấn', 'unit' => 'Khoa Công Nghệ Thông Tin', 'email' => 'tuan@hufi.edu.vn', 'phone' => '0901234567'],
    ['id' => 'GV002', 'name' => 'Lê Bích Ngọc', 'unit' => 'Khoa Quản Trị Kinh Doanh', 'email' => 'ngoc@hufi.edu.vn', 'phone' => '0987654321'],
    ['id' => 'GV003', 'name' => 'Phan Văn Kính', 'unit' => 'Phòng Đào Tạo', 'email' => 'kinh@hufi.edu.vn', 'phone' => '0919283746'],
];

// Hàm dùng chung để tạo sidebar (Định nghĩa lại trong file này để đảm bảo chạy độc lập)
function render_sidebar($active_page, $open_group = null) {
    // Định nghĩa cấu trúc menu
    $menu_groups = [
        'HOME' => ['href' => 'home_admin.php', 'icon' => 'fas fa-home', 'label' => 'HOME', 'is_group' => false],
        'QUẢN TRỊ' => [
            'href' => 'quanly_quantri.php', 
            'icon' => 'fas fa-user-shield', 
            'label' => 'QUẢN TRỊ', 
            'is_group' => true,
            'sub_items' => [
                ['href' => 'quanly.php', 'icon' => 'fa-user-cog', 'label' => 'QUẢN LÝ QUẢN TRỊ'],
                ['href' => 'danhmuc_giangvien.php', 'icon' => 'fa-circle', 'label' => 'DANH MỤC GIẢNG VIÊN'], // Active here
                ['href' => 'danhmuc_sinhvien.php', 'icon' => 'fa-circle', 'label' => 'DANH MỤC SINH VIÊN'], 
                ['href' => 'danhmuc_vaitro_gv.php', 'icon' => 'fa-circle', 'label' => 'DANH MỤC VAI TRÒ GIẢNG VIÊN'],
                ['href' => 'danhmuc_vaitro_sv.php', 'icon' => 'fa-circle', 'label' => 'DANH MỤC VAI TRÒ SINH VIÊN'],
                ['href' => 'danhmuc_donvi.php', 'icon' => 'fa-circle', 'label' => 'DANH MỤC ĐƠN VỊ'],
                ['href' => 'danhmuc_loaiquyen.php', 'icon' => 'fa-circle', 'label' => 'DANH MỤC LOẠI QUYỀN'],
                ['href' => 'danhmuc_hd_ngoai.php', 'icon' => 'fa-circle', 'label' => 'DANH MỤC HOẠT ĐỘNG NGOÀI'],
            ]
        ],
        'HOẠT ĐỘNG' => ['href' => 'them_hoat_dong.php', 'icon' => 'fas fa-list-alt', 'label' => 'HOẠT ĐỘNG', 'is_group' => false],
        'NỘI QUY - VI PHẠM' => ['href' => 'quanly_noiquy.php', 'icon' => 'fas fa-gavel', 'label' => 'NỘI QUY - VI PHẠM', 'is_group' => false],
        'PHẢN HỒI' => ['href' => 'quanly_phanhoi.php', 'icon' => 'fas fa-comment', 'label' => 'PHẢN HỒI', 'is_group' => false],
        'KẾT QUẢ' => ['href' => 'quanly_ketqua.php', 'icon' => 'fas fa-chart-bar', 'label' => 'KẾT QUẢ', 'is_group' => false],
    ];

    $html = '<div class="hufi-logo">HUFI</div>';
    $html .= '<div class="user-profile"><div class="avatar">AD</div>';
    $html .= '<div><strong>AdminStord</strong><small>Administrator</small>';
    $html .= '<div class="status-online"><span class="status-dot"></span>Online</div></div></div>';
    $html .= '<div class="sidebar-menu">';
    foreach ($menu_groups as $group_name => $group) {
        $is_active_group = false;
        if (basename($group['href']) === $active_page || ($group['is_group'] && in_array($active_page, array_column($group['sub_items'], 'href')))) {
             $is_active_group = true;
        } elseif ($group['is_group']) {
             foreach ($group['sub_items'] as $item) {
                 if (basename($item['href']) === $active_page) {
                     $is_active_group = true;
                     break;
                 }
             }
        }
        $expanded = ($group_name == 'QUẢN TRỊ' || $is_active_group) ? 'true' : 'false';
        
        if ($group['is_group']) {
            // Kiểm tra nếu bất kỳ sub-item nào active thì group cũng active
            $group_active_class = in_array($active_page, array_column($group['sub_items'], 'href')) ? 'active' : '';
            $html .= '<a href="#" class="menu-group-toggle ' . $group_active_class . '" data-group="' . $group_name . '" aria-expanded="' . $expanded . '">';
            $html .= '<i class="' . $group['icon'] . '"></i> ' . $group['label'];
            $html .= '<i class="fas fa-chevron-down dropdown-icon"></i></a>';
            
            $display_style = ($expanded == 'true') ? 'block' : 'none';
            $html .= '<div class="submenu ' . $group_name . '-submenu" style="display: ' . $display_style . ';">';
            foreach ($group['sub_items'] as $item) {
                $sub_active_class = (basename($item['href']) === $active_page) ? 'active' : '';
                $html .= '<a href="' . $item['href'] . '" class="' . $sub_active_class . ' sub-item">';
                $html .= '<i class="fas fa-circle fa-xs"></i> ' . $item['label'] . '</a>';
            }
            $html .= '</div>';
        } else {
            $html .= '<a href="' . $group['href'] . '" class="' . ($active_page == $group['href'] ? 'active' : '') . '">';
            $html .= '<i class="' . $group['icon'] . '"></i> ' . $group['label'] . '</a>';
        }
    }
    
    $html .= '<div class="logout-container"><button class="logout-btn"><i class="fas fa-power-off"></i> Đăng xuất</button></div></div>';
    return $html;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>**Danh Mục Giảng Viên** | HUFI Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <style>
        /* --- CSS TỔNG QUAN VÀ SIDEBAR (Giữ nguyên) --- */
        :root { --hufi-blue: #007bff; --sidebar-bg: #212529; --sidebar-darker: #1a1e22; --sidebar-width: 250px; --hufi-yellow: #ffc107; }
        body { font-family: 'Roboto', sans-serif; background-color: #f4f7f6; margin: 0; padding: 0; display: flex; min-height: 100vh; }
        .sidebar { width: var(--sidebar-width); background-color: var(--sidebar-bg); color: #f8f9fa; height: 100vh; position: fixed; overflow-y: auto; z-index: 1000; box-shadow: 2px 0 5px rgba(0,0,0,0.1); }
        .hufi-logo { padding: 15px 20px; font-weight: 700; font-size: 1.5em; color: white; border-bottom: 1px solid var(--sidebar-darker); }
        .user-profile { padding: 15px; display: flex; align-items: center; gap: 10px; border-bottom: 1px solid var(--sidebar-darker); padding-bottom: 15px; margin-bottom: 5px; }
        .user-profile .avatar { width: 40px; height: 40px; border-radius: 50%; background-color: var(--hufi-blue); color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 16px; }
        .user-profile strong { display: block; font-size: 14px; color: white; }
        .user-profile small { display: block; font-size: 11px; color: #adb5bd; }
        .status-online { font-size: 12px; display: flex; align-items: center; }
        .status-dot { height: 8px; width: 8px; background-color: #28a745; border-radius: 50%; display: inline-block; margin-right: 5px; }
        .sidebar-menu a { display: flex; align-items: center; color: #f8f9fa; text-decoration: none; padding: 12px 20px; font-weight: 500; border-left: 5px solid transparent; gap: 10px; transition: background-color 0.2s, color 0.2s; font-size: 14px; position: relative; }
        .sidebar-menu a:hover:not(.active) { background-color: var(--sidebar-darker); color: var(--hufi-yellow); }
        .sidebar-menu a.active { background-color: var(--hufi-blue); color: white; border-left-color: var(--hufi-yellow); }
        .menu-group-toggle { justify-content: space-between; padding-right: 15px; }
        .dropdown-icon { font-size: 0.7em; transition: transform 0.3s; }
        .menu-group-toggle[aria-expanded="true"] .dropdown-icon { transform: rotate(-180deg); }
        .submenu { background-color: #1a1e22; padding-left: 0; }
        .submenu a.sub-item { padding: 8px 20px 8px 35px; font-weight: 400; font-size: 13px; color: #adb5bd; border-left: none; }
        .submenu a.sub-item:hover { background-color: #1a1e22; color: white; }
        .submenu a.sub-item.active { color: var(--hufi-yellow); background-color: #1a1e22; }
        .logout-container { position: fixed; bottom: 0; width: var(--sidebar-width); padding: 10px 0; border-top: 1px solid var(--sidebar-darker); text-align: center; background-color: var(--sidebar-bg); }
        .logout-btn { background-color: #dc3545; border: none; color: white; padding: 10px 15px; border-radius: 4px; cursor: pointer; font-weight: 700; width: 80%; }
        .logout-btn:hover { background-color: #c82333; }
        
        /* --- Main Content & Table (Giữ nguyên) --- */
        .main-content { margin-left: var(--sidebar-width); flex-grow: 1; padding: 20px; transition: margin-left 0.3s ease-in-out; }
        .content-card { background-color: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08); margin-bottom: 20px; }
        h1 { color: #333; margin-top: 0; border-bottom: 1px solid #ccc; padding-bottom: 10px; font-size: 1.5rem;}
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; font-size: 14px; }
        th { background-color: #f8f9fa; font-weight: 700; color: #333; }
        tr:hover { background-color: #f1f1f1; }
        
        /* Buttons */
        .action-btn { background-color: var(--hufi-blue); color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; margin-right: 5px; transition: background-color 0.2s; font-size: 14px; }
        .action-btn:hover { background-color: #0056b3; }
        .add-btn { background-color: #28a745; margin-bottom: 15px; }
        .add-btn:hover { background-color: #1e7e34; }
        .delete-btn { background-color: #dc3545; }
        .delete-btn:hover { background-color: #c82333; }

        /* --- Modal Styling (Giữ nguyên) --- */
        .modal { display: none; position: fixed; z-index: 1002; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.6); padding-top: 50px; }
        .modal-content { background-color: #fefefe; margin: 5% auto; padding: 20px; border-radius: 8px; width: 90%; max-width: 500px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3); }
        .close-btn { color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer; }
        .modal-content label { display: block; margin-top: 10px; font-weight: 500; }
        .modal-content input, .modal-content select, .modal-content textarea { width: 100%; padding: 10px; margin: 5px 0 15px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .modal-content .action-btn { width: 100%; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="sidebar" id="sidebar">
        <?php echo render_sidebar('danhmuc_giangvien.php', 'QUẢN TRỊ'); ?>
    </div>
    <div class="main-content">
        <h1><i class="fas fa-chalkboard-teacher"></i> Danh Mục Giảng Viên</h1>

        <button class="action-btn add-btn" id="addBtn"><i class="fas fa-plus"></i> Thêm Giảng Viên Mới</button>

        <div class="content-card">
            <h3>Danh Sách Giảng Viên DNU</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Mã GV</th>
                            <th>Họ Tên</th>
                            <th>Đơn Vị/Khoa</th>
                            <th>Email</th>
                            <th>SĐT</th>
                            <th>Thao Tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lecturer_list as $lecturer): ?>
                        <tr>
                            <td><?= $lecturer['id'] ?></td>
                            <td><?= $lecturer['name'] ?></td>
                            <td><?= $lecturer['unit'] ?></td>
                            <td><?= $lecturer['email'] ?></td>
                            <td><?= $lecturer['phone'] ?></td>
                            <td>
                                <button class="action-btn edit-btn" title="Chỉnh sửa"><i class="fas fa-edit"></i></button>
                                <button class="action-btn delete-btn" title="Xóa"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="itemModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeModal()">&times;</span>
            <h2 id="modalTitle">**Thêm Giảng Viên Mới**</h2>
            <form id="itemForm">
                <input type="hidden" id="itemId" name="id">
                <label for="itemName">Họ Tên:</label>
                <input type="text" id="itemName" name="name" required>
                <label for="itemUnit">Đơn Vị/Khoa:</label>
                <input type="text" id="itemUnit" name="unit" required>
                <label for="itemEmail">Email:</label>
                <input type="email" id="itemEmail" name="email" required>
                <label for="itemPhone">Số Điện Thoại:</label>
                <input type="text" id="itemPhone" name="phone">
                
                <button type="submit" id="submitBtn" class="action-btn">Thêm Mới</button>
            </form>
        </div>
    </div>

    <script>
        // --- KHAI BÁO BIẾN DÙNG CHUNG (Giữ nguyên) ---
        const sidebar = document.getElementById('sidebar');
        const modal = document.getElementById('itemModal');
        const modalTitle = document.getElementById('modalTitle');
        const itemForm = document.getElementById('itemForm');
        const submitBtn = document.getElementById('submitBtn');

        // --- CÁC HÀM CƠ BẢN VỀ GIAO DIỆN & MODAL (Giữ nguyên) ---
        function updateMainContentMargin() {
            const mainContent = document.querySelector('.main-content');
            mainContent.style.marginLeft = `${sidebar.offsetWidth}px`;
        }
        window.addEventListener('resize', updateMainContentMargin);
        window.addEventListener('load', updateMainContentMargin);

        // Xử lý Dropdown Menu (QUẢN TRỊ) - Giữ nguyên
        document.querySelectorAll('.menu-group-toggle').forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                const groupName = this.getAttribute('data-group');
                const submenu = document.querySelector(`.${groupName}-submenu`);
                const isExpanded = this.getAttribute('aria-expanded') === 'true';
                
                // Đảm bảo chỉ mở nhóm hiện tại
                document.querySelectorAll('.submenu').forEach(sub => sub.style.display = 'none');
                document.querySelectorAll('.menu-group-toggle').forEach(t => t.setAttribute('aria-expanded', 'false'));
                
                if (!isExpanded) {
                    submenu.style.display = 'block';
                    this.setAttribute('aria-expanded', 'true');
                }
            });
        });
        document.querySelector('.QUẢN TRỊ-submenu').style.display = 'block'; // Mở mặc định

        // Xử lý Modal - Giữ nguyên
        function openModal(title, submitText) {
            modalTitle.textContent = title;
            submitBtn.textContent = submitText;
            modal.style.display = "block";
        }
        function closeModal() {
            modal.style.display = "none";
            itemForm.reset(); 
            submitBtn.textContent = "Thêm Mới";
            modalTitle.textContent = "Thêm Giảng Viên Mới";
            document.getElementById('itemId').value = ''; 
        }
        window.onclick = function(event) { if (event.target == modal) { closeModal(); } }


        // --- LOGIC RIÊNG CHO TRANG DANH MỤC GIẢNG VIÊN ---
        
        // 1. Nút Thêm Mới
        document.getElementById('addBtn').onclick = function() {
            openModal('Thêm Giảng Viên Mới', 'Thêm Mới');
        };

        // 2. Nút Chỉnh Sửa
        document.querySelectorAll('.edit-btn').forEach(button => {
            button.onclick = function() {
                openModal('Chỉnh Sửa Thông Tin Giảng Viên', 'Cập Nhật');
                const row = this.closest('tr');
                
                // Cập nhật ánh xạ dữ liệu theo cấu trúc Giảng viên (Mã, Tên, Đơn vị, Email, SĐT)
                document.getElementById('itemId').value = row.cells[0].textContent.trim();    // Mã GV
                document.getElementById('itemName').value = row.cells[1].textContent.trim();  // Họ Tên
                document.getElementById('itemUnit').value = row.cells[2].textContent.trim();  // Đơn Vị/Khoa
                document.getElementById('itemEmail').value = row.cells[3].textContent.trim(); // Email
                document.getElementById('itemPhone').value = row.cells[4].textContent.trim(); // SĐT
            };
        });

        // 3. Nút Xóa
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.onclick = function() {
                const lecturerId = this.closest('tr').cells[0].textContent.trim();
                const lecturerName = this.closest('tr').cells[1].textContent.trim();

                if (confirm(`Bạn có chắc chắn muốn XÓA Giảng viên ${lecturerName} (${lecturerId}) không? (Thao tác GIẢ LẬP)`)) {
                    alert(`Đã thực hiện yêu cầu XÓA Giảng viên ID: ${lecturerId}`);
                }
            };
        });

        // 4. Xử lý sự kiện SUBMIT form (giả lập)
        itemForm.addEventListener('submit', function(e) {
            e.preventDefault(); 
            const actionType = modalTitle.textContent.includes('Thêm') ? 'thêm mới' : 'cập nhật';
            alert(`Yêu cầu ${actionType} Giảng viên ID: ${document.getElementById('itemId').value || 'MỚI'} đã được gửi đi (GIẢ LẬP)`);
            closeModal();
        });

    </script>
</body>
</html>