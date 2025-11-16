<?php
// Dữ liệu giả lập cho trang Quản lý Quản trị
$admin_list = [
    ['id' => 'AD001', 'name' => 'Nguyễn Văn Admin', 'role' => 'Administrator', 'email' => 'admin@hufi.edu.vn', 'status' => 'Active'],
    ['id' => 'AD002', 'name' => 'Lê Thị Giảng Viên', 'role' => 'Giảng Viên Cấp Khoa', 'email' => 'lethi@hufi.edu.vn', 'status' => 'Active'],
    ['id' => 'AD003', 'name' => 'Trần Văn Nhân Viên', 'role' => 'Nhân Viên Hỗ Trợ', 'email' => 'tranvan@hufi.edu.vn', 'status' => 'Inactive'],
];

// Hàm dùng chung để tạo sidebar (Đã tối ưu cho Dropdown)
function render_sidebar($active_page, $open_group = null) {
    $menu_groups = [
        'HOME' => ['href' => 'home_admin.php', 'icon' => 'fas fa-home', 'label' => 'HOME', 'is_group' => false],
        'QUẢN TRỊ' => [
            'href' => 'quanly_quantri.php', 
            'icon' => 'fas fa-user-shield', 
            'label' => 'QUẢN TRỊ', 
            'is_group' => true,
            'sub_items' => [
                ['href' => 'quanly_quantri.php', 'icon' => 'fa-user-cog', 'label' => 'QUẢN LÝ QUẢN TRỊ'],
                ['href' => 'danhmuc_giangvien.php', 'icon' => 'fa-circle', 'label' => 'DANH MỤC GIẢNG VIÊN'],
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
    $html .= '<div class="user-profile">';
    $html .= '<div class="avatar">AD</div>';
    $html .= '<div><strong>AdminStord</strong><small>Administrator</small>';
    $html .= '<div class="status-online"><span class="status-dot"></span>Online</div></div>';
    $html .= '</div>';
    
    $html .= '<div class="sidebar-menu">';
    foreach ($menu_groups as $group_name => $group) {
        // Kiểm tra xem trang hiện tại có thuộc nhóm này hay là chính trang đó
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
        $active_class = $is_active_group ? 'active' : '';
        $expanded = ($group_name == $open_group || $is_active_group) ? 'true' : 'false';
        
        // Render menu cha
        if ($group['is_group']) {
            $html .= '<a href="#" class="menu-group-toggle ' . ($active_page == $group['href'] ? 'active' : '') . '" data-group="' . $group_name . '" aria-expanded="' . $expanded . '">';
            $html .= '<i class="' . $group['icon'] . '"></i> ' . $group['label'];
            $html .= '<i class="fas fa-chevron-down dropdown-icon"></i></a>';
            
            // Render submenu
            $display_style = ($expanded == 'true') ? 'block' : 'none';
            $html .= '<div class="submenu ' . $group_name . '-submenu" style="display: ' . $display_style . ';">';
            foreach ($group['sub_items'] as $item) {
                $sub_active_class = (basename($item['href']) === $active_page) ? 'active' : '';
                $html .= '<a href="' . $item['href'] . '" class="' . $sub_active_class . ' sub-item">';
                $html .= '<i class="fas fa-circle fa-xs"></i> ' . $item['label'] . '</a>';
            }
            $html .= '</div>';
        } else {
            // Render item đơn lẻ
            $html .= '<a href="' . $group['href'] . '" class="' . ($active_page == $group['href'] ? 'active' : '') . '">';
            $html .= '<i class="' . $group['icon'] . '"></i> ' . $group['label'] . '</a>';
        }
    }
    
    $html .= '<div class="logout-container">';
    $html .= '<button class="logout-btn"><i class="fas fa-power-off"></i> Đăng xuất</button>';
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
    <title>Quản Lý Quản Trị | HUFI Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <style>
        /* --- CSS TỔNG QUAN --- */
        :root { --hufi-blue: #007bff; --sidebar-bg: #212529; --sidebar-darker: #1a1e22; --sidebar-width: 250px; --hufi-yellow: #ffc107; }
        body { font-family: 'Roboto', sans-serif; background-color: #f4f7f6; margin: 0; padding: 0; display: flex; min-height: 100vh; }
        
        /* --- Sidebar Layout & Styling --- */
        .sidebar { 
            width: var(--sidebar-width); 
            background-color: var(--sidebar-bg); 
            color: #f8f9fa; 
            height: 100vh; 
            position: fixed; 
            overflow-y: auto; 
            z-index: 1000; 
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }
        .hufi-logo { padding: 15px 20px; font-weight: 700; font-size: 1.5em; color: white; border-bottom: 1px solid var(--sidebar-darker); }
        .user-profile { 
            padding: 15px; 
            display: flex; 
            align-items: center; 
            gap: 10px; 
            border-bottom: 1px solid var(--sidebar-darker); 
            padding-bottom: 15px; 
            margin-bottom: 5px;
        }
        .user-profile .avatar { 
            width: 40px; 
            height: 40px; 
            border-radius: 50%; 
            background-color: var(--hufi-blue);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 16px;
        }
        .user-profile strong { display: block; font-size: 14px; color: white; }
        .user-profile small { display: block; font-size: 11px; color: #adb5bd; }
        .status-online { font-size: 12px; display: flex; align-items: center; }
        .status-dot { height: 8px; width: 8px; background-color: #28a745; border-radius: 50%; display: inline-block; margin-right: 5px; }

        /* Menu Styling */
        .sidebar-menu a { 
            display: flex; 
            align-items: center; 
            color: #f8f9fa; 
            text-decoration: none; 
            padding: 12px 20px;
            font-weight: 500; 
            border-left: 5px solid transparent; 
            gap: 10px; 
            transition: background-color 0.2s, color 0.2s;
            font-size: 14px;
            position: relative;
        }
        .sidebar-menu a:hover:not(.active) { background-color: var(--sidebar-darker); color: var(--hufi-yellow); }
        
        /* Active State (Xanh dương, viền vàng) */
        .sidebar-menu a.active { 
            background-color: var(--hufi-blue); 
            color: white; 
            border-left-color: var(--hufi-yellow); 
        }
        
        /* Dropdown Group Styling */
        .menu-group-toggle { 
            justify-content: space-between; 
            padding-right: 15px;
        }
        .dropdown-icon { 
            font-size: 0.7em; 
            transition: transform 0.3s;
        }
        .menu-group-toggle[aria-expanded="true"] .dropdown-icon {
            transform: rotate(-180deg);
        }

        /* Submenu Styling */
        .submenu {
            background-color: #1a1e22;
            padding-left: 0;
        }
        .submenu a.sub-item {
            padding: 8px 20px 8px 35px;
            font-weight: 400;
            font-size: 13px;
            color: #adb5bd;
            border-left: none;
        }
        .submenu a.sub-item:hover {
            background-color: #1a1e22;
            color: white;
        }
        .submenu a.sub-item.active {
            color: var(--hufi-yellow);
            background-color: #1a1e22;
        }

        /* Logout Button */
        .logout-container { 
            position: absolute; 
            bottom: 0; 
            width: 100%; 
            padding: 10px 0; 
            border-top: 1px solid var(--sidebar-darker); 
            text-align: center; 
        }
        .logout-btn { 
            background-color: #dc3545; 
            border: none; 
            color: white; 
            padding: 10px 15px; 
            border-radius: 4px; 
            cursor: pointer; 
            font-weight: 700;
            width: 80%;
        }
        .logout-btn:hover { background-color: #c82333; }
        
        /* --- Main Content --- */
        .main-content { margin-left: var(--sidebar-width); flex-grow: 1; padding: 20px; transition: margin-left 0.3s ease-in-out; }
        .content-card { background-color: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08); margin-bottom: 20px; }
        h1 { color: #333; margin-top: 0; border-bottom: 1px solid #ccc; padding-bottom: 10px; font-size: 1.5rem;}
        
        /* Table Styling */
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; font-size: 14px; }
        th { background-color: #f8f9fa; font-weight: 700; color: #333; }
        tr:hover { background-color: #f1f1f1; }
        .status-active { background-color: #d4edda; color: #155724; padding: 4px 8px; border-radius: 4px; font-weight: 500; font-size: 13px; }
        .status-inactive { background-color: #f8d7da; color: #721c24; padding: 4px 8px; border-radius: 4px; font-weight: 500; font-size: 13px; }
        .action-btn { background-color: var(--hufi-blue); color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; margin-right: 5px; transition: background-color 0.2s; font-size: 14px; }
        .action-btn:hover { background-color: #0056b3; }
        .add-btn { background-color: #28a745; margin-bottom: 15px; }
        .add-btn:hover { background-color: #1e7e34; }
        .delete-btn { background-color: #dc3545; }
        .delete-btn:hover { background-color: #c82333; }

        /* --- Modal Styling --- */
        .modal { display: none; position: fixed; z-index: 1002; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.6); padding-top: 50px; }
        .modal-content { background-color: #fefefe; margin: 5% auto; padding: 20px; border-radius: 8px; width: 90%; max-width: 500px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3); }
        .close-btn { color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer; }
        .close-btn:hover, .close-btn:focus { color: #000; text-decoration: none; cursor: pointer; }
        .modal-content label { display: block; margin-top: 10px; font-weight: 500; }
        .modal-content input, .modal-content select, .modal-content textarea { width: 100%; padding: 10px; margin: 5px 0 15px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .modal-content .action-btn { width: 100%; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="sidebar" id="sidebar">
        <?php echo render_sidebar('quanly_quantri.php', 'QUẢN TRỊ'); ?>
    </div>
    <div class="main-content">
        <h1><i class="fas fa-user-shield"></i> Quản Lý Quản Trị Viên & Giảng Viên</h1>

        <button class="action-btn add-btn" id="addBtn"><i class="fas fa-plus"></i> Thêm Người Dùng Mới</button>

        <div class="content-card">
            <h3>Danh Sách Người Dùng Hệ Thống</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Mã ID</th>
                            <th>Tên Người Dùng</th>
                            <th>Vai Trò</th>
                            <th>Email</th>
                            <th>Trạng Thái</th>
                            <th>Thao Tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($admin_list as $admin): ?>
                        <tr>
                            <td><?= $admin['id'] ?></td>
                            <td><?= $admin['name'] ?></td>
                            <td><?= $admin['role'] ?></td>
                            <td><?= $admin['email'] ?></td>
                            <td>
                                <span class="status-<?= strtolower($admin['status']) ?>">
                                    <?= $admin['status'] ?>
                                </span>
                            </td>
                            <td>
                                <button class="action-btn edit-btn" title="Chỉnh sửa"><i class="fas fa-edit"></i></button>
                                <button class="action-btn delete-btn" title="Xóa/Khóa"><i class="fas fa-trash"></i></button>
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
            <h2 id="modalTitle">Thêm Người Dùng Mới</h2>
            <form id="itemForm">
                <input type="hidden" id="itemId" name="id">
                <label for="itemName">Tên Người Dùng:</label>
                <input type="text" id="itemName" name="name" required>
                <label for="itemRole">Vai Trò:</label>
                <select id="itemRole" name="role" required>
                    <option value="Administrator">Administrator</option>
                    <option value="Giảng Viên Cấp Khoa">Giảng Viên Cấp Khoa</option>
                    <option value="Nhân Viên Hỗ Trợ">Nhân Viên Hỗ Trợ</option>
                </select>
                <label for="itemEmail">Email:</label>
                <input type="email" id="itemEmail" name="email" required>
                <label for="itemStatus">Trạng Thái:</label>
                <select id="itemStatus" name="status" required>
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
                <button type="submit" id="submitBtn" class="action-btn">Thêm Mới</button>
            </form>
        </div>
    </div>

    <script>
        // --- KHAI BÁO BIẾN DÙNG CHUNG ---
        const sidebar = document.getElementById('sidebar');
        const modal = document.getElementById('itemModal');
        const modalTitle = document.getElementById('modalTitle');
        const itemForm = document.getElementById('itemForm');
        const submitBtn = document.getElementById('submitBtn');

        // --- CÁC HÀM CƠ BẢN VỀ GIAO DIỆN ---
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

        // Xử lý Dropdown Menu
        document.querySelectorAll('.menu-group-toggle').forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                const groupName = this.getAttribute('data-group');
                const submenu = document.querySelector(`.${groupName}-submenu`);
                const isExpanded = this.getAttribute('aria-expanded') === 'true';

                // Đóng/Mở submenu hiện tại
                if (isExpanded) {
                    submenu.style.display = 'none';
                    this.setAttribute('aria-expanded', 'false');
                } else {
                    submenu.style.display = 'block';
                    this.setAttribute('aria-expanded', 'true');
                }
            });
        });

        // --- CÁC HÀM XỬ LÝ MODAL ---
        function openModal(title, submitText) {
            modalTitle.textContent = title;
            submitBtn.textContent = submitText;
            modal.style.display = "block";
        }
        function closeModal() {
            modal.style.display = "none";
            itemForm.reset(); // Xóa dữ liệu form khi đóng
            // Đảm bảo nút submit trở về trạng thái Thêm Mới mặc định
            submitBtn.textContent = "Thêm Mới";
            modalTitle.textContent = "Thêm Người Dùng Mới";
        }
        window.onclick = function(event) { if (event.target == modal) { closeModal(); } }


        // --- LOGIC RIÊNG CHO TRANG QUẢN LÝ QUẢN TRỊ ---
        
        // 1. Nút Thêm Mới
        document.getElementById('addBtn').onclick = function() {
            openModal('Thêm Người Dùng Mới', 'Thêm Mới');
        };

        // 2. Nút Chỉnh Sửa
        document.querySelectorAll('.edit-btn').forEach(button => {
            button.onclick = function() {
                openModal('Chỉnh Sửa Thông Tin Người Dùng', 'Cập Nhật');
                // Lấy dữ liệu từ hàng (giả lập)
                const row = this.closest('tr');
                document.getElementById('itemId').value = row.cells[0].textContent;
                document.getElementById('itemName').value = row.cells[1].textContent;
                document.getElementById('itemRole').value = row.cells[2].textContent.trim();
                document.getElementById('itemEmail').value = row.cells[3].textContent;
                document.getElementById('itemStatus').value = row.cells[4].querySelector('span').textContent.trim();
            };
        });

        // 3. Nút Xóa/Khóa
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.onclick = function() {
                const userId = this.closest('tr').cells[0].textContent;
                const userName = this.closest('tr').cells[1].textContent;

                if (confirm(`Bạn có chắc chắn muốn XÓA/KHÓA người dùng ${userName} (${userId}) không? (Thao tác GIẢ LẬP)`)) {
                    alert(`Đã thực hiện yêu cầu XÓA/KHÓA người dùng ID: ${userId}`);
                }
            };
        });

        // 4. Xử lý sự kiện SUBMIT form (giả lập)
        itemForm.addEventListener('submit', function(e) {
            e.preventDefault(); 
            const actionType = modalTitle.textContent.includes('Thêm') ? 'thêm mới' : 'cập nhật';
            alert(`Yêu cầu ${actionType} người dùng ID: ${document.getElementById('itemId').value || 'MỚI'} đã được gửi đi (GIẢ LẬP)`);
            closeModal();
        });

    </script>
</body>
</html>