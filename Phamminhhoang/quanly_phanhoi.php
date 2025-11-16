<?php
// Dữ liệu giả lập cho trang Quản lý Phản Hồi
$feedback_list = [
    ['id' => 'PH001', 'sender' => 'SV Nguyễn Văn A', 'subject' => 'Vấn đề cộng điểm RL Hoạt động HD002', 'date' => '2025-11-10', 'status' => 'Pending'],
    ['id' => 'PH002', 'sender' => 'GV Lê Thị B', 'subject' => 'Đề xuất thêm tính năng báo cáo', 'date' => '2025-11-08', 'status' => 'Resolved'],
    ['id' => 'PH003', 'sender' => 'SV Trần Văn C', 'subject' => 'Lỗi không đăng nhập được ứng dụng', 'date' => '2025-11-05', 'status' => 'Processing'],
];

// Hàm dùng chung để tạo sidebar (Đảm bảo mục PHẢN HỒI active)
function render_sidebar($active_page) {
    $menu_items = [
        ['href' => 'home_admin.php', 'icon' => 'fas fa-home', 'label' => 'HOME'],
        ['href' => 'quanly_quantri.php', 'icon' => 'fas fa-user-shield', 'label' => 'QUẢN TRỊ'],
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
    <title>Quản Lý Phản Hồi | HUFI Admin</title>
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
        
        /* Trạng thái Phản hồi */
        .status-Pending { background-color: #fff3cd; color: #856404; padding: 4px 8px; border-radius: 4px; font-weight: 500; }
        .status-Processing { background-color: #cce5ff; color: #004085; padding: 4px 8px; border-radius: 4px; font-weight: 500; }
        .status-Resolved { background-color: #d4edda; color: #155724; padding: 4px 8px; border-radius: 4px; font-weight: 500; }
        
        .action-btn { background-color: var(--hufi-blue); color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; margin-right: 5px; transition: background-color 0.2s; }
        .action-btn:hover { background-color: #0056b3; }
        .view-btn { background-color: #17a2b8; } /* Màu xanh Teal cho Xem */
        .view-btn:hover { background-color: #138496; }
        .delete-btn { background-color: #dc3545; }
        
        /* CSS cho Modal */
        .modal { display: none; position: fixed; z-index: 1002; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.6); padding-top: 50px; }
        .modal-content { background-color: #fefefe; margin: 5% auto; padding: 30px; border: 1px solid #888; width: 90%; max-width: 700px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3); animation: fadeIn 0.3s; }
        @keyframes fadeIn { from {opacity: 0;} to {opacity: 1;} }
        .close-btn { color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer; }
        .close-btn:hover, .close-btn:focus { color: #333; text-decoration: none; cursor: pointer; }
        
        .modal-body p { margin: 10px 0; line-height: 1.6; }
        .modal-body strong { display: inline-block; width: 120px; font-weight: 700; color: #333; }
        .modal-body .message-box { background-color: #f4f7f6; padding: 15px; border-radius: 4px; border-left: 5px solid var(--hufi-blue); margin-top: 15px; }

        @media (max-width: 768px) {
            .sidebar { width: 100%; max-width: var(--sidebar-width); transform: translateX(-100%); position: fixed; top: 0; }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; padding-top: 70px; }
            .menu-toggle { display: block; }
            .table-container { overflow-x: auto; }
            table { width: 700px; } 
        }
        .overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 999; }
        .overlay.active { display: block; }
    </style>
</head>
<body>
    <button class="menu-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i> Menu</button>
    
    <div class="sidebar" id="sidebar">
        <?php echo render_sidebar('quanly_phanhoi.php'); ?>
    </div>

    <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

    <div class="main-content">
        <h1 style="color: #333; margin-top: 0; border-bottom: 1px solid #ccc; padding-bottom: 10px;"><i class="fas fa-comment"></i> Quản Lý Phản Hồi & Hỗ Trợ</h1>

        <div class="content-card">
            <h3>Danh Sách Phản Hồi Từ Người Dùng</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Mã PH</th>
                            <th>Người Gửi</th>
                            <th>Chủ Đề</th>
                            <th>Ngày Gửi</th>
                            <th>Trạng Thái</th>
                            <th>Thao Tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($feedback_list as $feedback): ?>
                        <tr>
                            <td><?= $feedback['id'] ?></td>
                            <td><?= $feedback['sender'] ?></td>
                            <td><?= $feedback['subject'] ?></td>
                            <td><?= $feedback['date'] ?></td>
                            <td>
                                <span class="status-<?= $feedback['status'] ?>">
                                    <?= $feedback['status'] ?>
                                </span>
                            </td>
                            <td>
                                <button class="action-btn view-btn" title="Xem chi tiết"><i class="fas fa-eye"></i></button>
                                <button class="action-btn delete-btn" title="Đánh dấu Đã xử lý"><i class="fas fa-check"></i></button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="feedbackModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeModal()">&times;</span>
            <h2 id="modalTitle">Chi Tiết Phản Hồi #<span id="detailId"></span></h2>
            <div class="modal-body">
                <p><strong>Người Gửi:</strong> <span id="detailSender"></span></p>
                <p><strong>Ngày Gửi:</strong> <span id="detailDate"></span></p>
                <p><strong>Trạng Thái:</strong> <span id="detailStatus" class="status-Pending"></span></p>
                <p><strong>Chủ Đề:</strong> <span id="detailSubject"></span></p>
                
                <h4 style="margin-top: 20px; border-bottom: 1px solid #eee; padding-bottom: 5px;">Nội Dung Chi Tiết</h4>
                <div class="message-box">
                    <p id="detailContent">Đây là nội dung chi tiết giả lập của phản hồi. Nó sẽ được điền bằng JavaScript sau khi lấy dữ liệu từ server (hoặc giả lập).</p>
                </div>
            </div>
            <button class="action-btn view-btn" style="margin-top: 20px; width: 100%;" onclick="closeModal()">Đóng</button>
        </div>
    </div>
    <script>
        // --- KHAI BÁO BIẾN DÙNG CHUNG ---
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const modal = document.getElementById('feedbackModal');
        
        // Dữ liệu chi tiết giả lập (Để Modal có thể hiển thị nội dung chi tiết)
        const detailed_feedback = {
            'PH001': { sender: 'SV Nguyễn Văn A', subject: 'Vấn đề cộng điểm RL Hoạt động HD002', date: '2025-11-10', status: 'Pending', content: 'Tôi tham gia hoạt động Hiến máu HD002 nhưng chưa thấy điểm được cộng vào hệ thống. Xin kiểm tra giúp tôi. Cảm ơn.' },
            'PH002': { sender: 'GV Lê Thị B', subject: 'Đề xuất thêm tính năng báo cáo', date: '2025-11-08', status: 'Resolved', content: 'Đề nghị bổ sung chức năng xuất báo cáo theo khoa và theo tháng để thuận tiện cho việc tổng hợp cuối kỳ.' },
            'PH003': { sender: 'SV Trần Văn C', subject: 'Lỗi không đăng nhập được ứng dụng', date: '2025-11-05', status: 'Processing', content: 'Tôi không thể đăng nhập vào app bằng tài khoản sinh viên của mình. Hệ thống báo lỗi "Tài khoản không tồn tại". Xin hỗ trợ khẩn cấp.' },
        };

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

        // --- CÁC HÀM XỬ LÝ MODAL ---
        
        function openModal() {
            modal.style.display = "block";
        }

        function closeModal() {
            modal.style.display = "none";
        }

        window.onclick = function(event) {
            if (event.target == modal) {
                closeModal();
            }
        }
        
        // Xử lý nút XEM CHI TIẾT
        document.querySelectorAll('.view-btn').forEach(button => {
            if (button.title === 'Xem chi tiết') {
                button.onclick = function() {
                    const row = this.closest('tr');
                    const feedbackId = row.cells[0].textContent;
                    const data = detailed_feedback[feedbackId]; // Lấy dữ liệu chi tiết

                    if (data) {
                        document.getElementById('detailId').textContent = feedbackId;
                        document.getElementById('detailSender').textContent = data.sender;
                        document.getElementById('detailDate').textContent = data.date;
                        document.getElementById('detailSubject').textContent = data.subject;
                        document.getElementById('detailContent').textContent = data.content;
                        
                        const statusSpan = document.getElementById('detailStatus');
                        statusSpan.textContent = data.status;
                        statusSpan.className = `status-${data.status}`; // Cập nhật class để đổi màu

                        openModal();
                    } else {
                        alert('Không tìm thấy dữ liệu chi tiết cho phản hồi này.');
                    }
                };
            }
        });

        // Xử lý nút ĐÁNH DẤU ĐÃ XỬ LÝ/XÓA
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.onclick = function() {
                const feedbackId = this.closest('tr').cells[0].textContent;
                const subject = this.closest('tr').cells[2].textContent;

                if (confirm(`Bạn có chắc chắn muốn ĐÁNH DẤU ĐÃ XỬ LÝ (hoặc XÓA) phản hồi "${subject}" (${feedbackId}) không? (Thao tác GIẢ LẬP)`)) {
                    alert(`Đã thực hiện yêu cầu ĐÁNH DẤU ĐÃ XỬ LÝ phản hồi ID: ${feedbackId}`);
                    // Thực tế: Tải lại trang hoặc cập nhật trạng thái trên giao diện
                }
            };
        });
    </script>
</body>
</html>