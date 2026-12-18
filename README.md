# Ứng dụng quản lý User (Đề 04 - Repository: de03)

Ứng dụng web nhỏ bằng **PHP 8.2 + MySQL 8.0** quản lý bảng `user(id, name)`, phục vụ bài thi thực hành phát triển phần mềm mã nguồn mở (Võ Chí Khang - DH52300815 - D23_TH07).

## 1. Cách chạy local

### Cách A: Dùng Docker Compose (khuyên dùng)
1. Mở Docker Desktop (trạng thái `Engine running`).
2. Chạy lệnh tại thư mục dự án: `docker compose up --build -d`
3. Mở trình duyệt: `http://localhost:8080`.
4. Dữ liệu MySQL được lưu bền vững trong named volume `de03_mysql_data` (tắt mở lại bằng `docker compose down` và `docker compose up -d` dữ liệu vẫn còn).

### Cách B: Dùng WampServer
1. Copy thư mục `de03` vào `www` hoặc trỏ Virtual Host đến thư mục này.
2. Import file `mysql-init/init.sql` vào phpMyAdmin để tạo database `de03_db` và bảng `user(id, name)`.
3. Truy cập trang chủ qua Apache.

## 2. Cách deploy (CI/CD & Docker Hub)

### CI/CD lên Hosting (InfinityFree)
- Khi push lên nhánh `main` hoặc merge Pull Request vào `main`, GitHub Actions (`.github/workflows/deploy.yml`) sẽ:
  1. Kiểm tra cú pháp tất cả file `.php` bằng `php -l`.
  2. Sinh file `db_config.php` từ GitHub Secrets (không lộ mật khẩu trên repo).
  3. Tự động upload mã nguồn lên hosting qua FTP (`SamKirkland/FTP-Deploy-Action`).
- Các GitHub Secrets cần cấu hình: `FTP_SERVER`, `FTP_USERNAME`, `FTP_PASSWORD`, `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.

### Phân phối image qua Docker Hub
- Build image: `docker build -t <DOCKERHUB_USER>/de03-user-app:1.0 .`
- Đăng nhập: `docker login`
- Đẩy image: `docker push <DOCKERHUB_USER>/de03-user-app:1.0`
- Tải image: `docker pull <DOCKERHUB_USER>/de03-user-app:1.0`