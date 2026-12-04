# BIG DIPPER
# WEBSITE QUẢN LÝ TÀI CHÍNH CÁ NHÂN

# 1. GIỚI THIỆU DỰ ÁN
Big Dipper là website quản lý tài chính cá nhân, được xây dựng nhằm hỗ trợ người dùng theo dõi thu nhập, quản lý chi tiêu và kiểm soát ngân sách một cách hiệu quả.
Hệ thống cung cấp các chức năng quản lý giao dịch tài chính, theo dõi lịch sử thu chi, thiết lập ngân sách theo danh mục và hỗ trợ phân tích tình hình tài chính thông qua AI.
Dự án hướng đến việc giúp người dùng hình thành thói quen quản lý tài chính khoa học, nắm bắt tình hình thu chi và đưa ra quyết định chi tiêu hợp lý hơn.

# 2. CÔNG NGHỆ SỬ DỤNG
- Backend: PHP, Laravel
- Frontend: HTML, CSS, JavaScript
- CSS Framework: Tailwind CSS
- Database: MySQL
- AI Integration: OpenRouter API
- Công cụ phát triển: Visual Studio Code
- Môi trường chạy: XAMPP
- Quản lý mã nguồn: Git, GitHub

# 3. CÁC CHỨC NĂNG CHÍNH

# 3.1. Quản lý tài khoản
- Đăng ký và đăng nhập tài khoản.
- Xác thực người dùng.
- Quản lý phiên đăng nhập và đăng xuất.

# 3.2. Quản lý giao dịch
- Thêm giao dịch thu nhập.
- Thêm giao dịch chi tiêu.
- Phân loại giao dịch theo danh mục.
- Lưu trữ thông tin số tiền, ngày giao dịch và ghi chú.
- Theo dõi lịch sử giao dịch.
- Hỗ trợ quản lý giao dịch định kỳ.

# 3.3. Quản lý ngân sách
- Thiết lập ngân sách theo từng danh mục chi tiêu.
- Quản lý ngân sách theo tháng.
- Theo dõi số tiền đã chi tiêu so với ngân sách được thiết lập.
- Hỗ trợ cập nhật và xóa ngân sách.
- Kiểm soát mức chi tiêu trong từng danh mục.

# 3.4. Lịch tài chính
- Hiển thị các giao dịch theo lịch.
- Theo dõi hoạt động thu chi theo ngày.
- Hỗ trợ quan sát tình hình tài chính theo thời gian.

# 3.5. Chuyển tiền
- Cung cấp giao diện quản lý hoạt động chuyển tiền.
- Hỗ trợ theo dõi và quản lý thông tin giao dịch chuyển tiền.

# 3.6. Phân tích tài chính bằng AI
- Tích hợp OpenRouter API để kết nối với mô hình AI.
- Hỗ trợ phân tích dữ liệu giao dịch tài chính.
- Cung cấp nhận xét và thông tin tham khảo về tình hình thu chi.
- Hỗ trợ người dùng hiểu rõ hơn về thói quen chi tiêu.

# 3.7. So sánh tài chính
- Hỗ trợ đối chiếu dữ liệu tài chính.
- Theo dõi sự thay đổi trong tình hình thu chi.
- Hỗ trợ người dùng đánh giá và so sánh các khoản chi tiêu.

# 5. CƠ SỞ DỮ LIỆU
Dự án sử dụng MySQL để lưu trữ dữ liệu.

Các bảng dữ liệu chính:
- users: Lưu trữ thông tin người dùng.
- transactions: Lưu trữ thông tin các giao dịch thu nhập và chi tiêu.
- budgets: Lưu trữ thông tin ngân sách của người dùng theo tháng và danh mục.
Các bảng được thiết kế nhằm hỗ trợ quản lý dữ liệu tài chính và liên kết với tài khoản người dùng.

# 6. HƯỚNG DẪN CÀI ĐẶT VÀ CHẠY DỰ ÁN
Yêu cầu môi trường
- PHP >= 8.2
- Composer
- Node.js và NPM
- MySQL
- XAMPP (hoặc môi trường tương đương)

Bước 1: Clone repository
git clone https://github.com/Uyen1210/personal-financial-management-big_dipper.git
cd pesonal-financial-management-big_dipper

Bước 2: Cài đặt thư viện
composer install
npm install

Bước 3: Cấu hình môi trường
Sao chép file .env.example thành file .env.
Cấu hình kết nối cơ sở dữ liệu trong file .env:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=big_dipper
DB_USERNAME=root
DB_PASSWORD=

Lưu ý: Tạo database có tên big_dipper trong phpMyAdmin trước khi tiếp tục.

Bước 4: Tạo Application Key
php artisan key:generate

Bước 5: Khởi tạo cơ sở dữ liệu
php artisan migrate

Bước 6: Cấu hình OpenRouter API
Cấu hình API Key theo biến môi trường mà dự án sử dụng.
Không chia sẻ API Key công khai hoặc đưa thông tin bảo mật lên GitHub.

Bước 7: Khởi chạy ứng dụng
Mở terminal thứ nhất: php artisan serve

Mở terminal thứ hai: npm run dev

Truy cập website tại: http://127.0.0.1:8000

# 7. MỤC TIÊU HỌC TẬP
Thông qua dự án Big Dipper, người thực hiện có cơ hội:
- Thực hành xây dựng ứng dụng web sử dụng Laravel.
- Tìm hiểu mô hình MVC trong phát triển phần mềm.
- Thiết kế và quản lý cơ sở dữ liệu MySQL.
- Xây dựng các chức năng CRUD cho dữ liệu tài chính.
- Xử lý và truy vấn dữ liệu giao dịch.
- Tích hợp API bên thứ ba vào ứng dụng.
- Tìm hiểu ứng dụng AI trong phân tích dữ liệu tài chính.
- Thực hành quản lý mã nguồn với Git và GitHub.

# 8. THÔNG TIN DỰ ÁN
Tên dự án: Big Dipper
Loại dự án: Dự án học tập 
Backend: Laravel
Frontend: HTML, CSS, JavaScript, Tailwind CSS
Database: MySQL
AI Integration: OpenRouter API

https://github.com/Uyen1210/personal-financial-management-big_dipper

---

© 2026 Big Dipper. Developed for learning purposes.
