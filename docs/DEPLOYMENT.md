# Triển khai Challenge 1b bằng Laravel + MySQL

Người dùng đã chọn Railway thay cho 000webhost. 000webhost đóng cửa ngày 14/10/2024:
https://www.hostinger.com/blog/000webhost-closes/

Tên logical của bài nộp là `challenge1_ncd`, mã nguồn bản 1b là
`challenge1b_NguyenCongDung`, service riêng là `challenge1b-ncd`.
Hostname dùng dấu `-` vì nhãn hostname không hỗ trợ dấu `_` như tên project.

## Chạy local

1. PHP 8.4+, Composer 2, MySQL 8+, extensions: pdo_mysql, mbstring, fileinfo,
   openssl, curl, zip, DOM/XML, tokenizer, ctype. Node không bắt buộc ở runtime.
2. `composer install`.
3. Copy `.env.example` thành `.env`. Tạo database MySQL UTF-8 và user riêng.
   Điền DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD.
4. `php artisan key:generate`.
5. `php artisan migrate --seed`.
6. `php artisan serve --host=127.0.0.1 --port=8000`.
7. Mở `http://127.0.0.1:8000`. Đăng nhập bằng bốn tài khoản trong README.

Cách thay thế: import `database/challenge1b.sql` vào database trống. Khi đã
import SQL, không chạy `migrate:fresh`; migration ledger đã nằm trong SQL.
Không dùng SQLite: mã nguồn và kiểm thử nghiệm thu đều dùng MySQL.

## Docker Compose

Điền APP_KEY, DB_PASSWORD và DB_ROOT_PASSWORD vào `.env` rồi chạy
`docker compose up -d --build`. Truy cập `http://localhost:8091`.
Hai volume riêng lưu MySQL và file upload. Không chạy `docker compose down -v`
nếu muốn bảo toàn dữ liệu. Secure cookie chỉ bật trên HTTPS public.

## Railway

- Dockerfile dùng PHP 8.4 + Apache, DocumentRoot là `public/`, bật rewrite.
- Service web `challenge1b-ncd`; dùng database riêng `challenge1b_ncd` và user
  MySQL riêng chỉ có quyền trên database này, không sửa schema bản 1a.
- PORT=8080. Healthcheck `/up`.
- Mount persistent volume tại `/data`, đặt UPLOAD_ROOT=/data/uploads.
- MySQL có volume bền vững riêng. File TXT challenge và bài làm không đặt trong
  `public/`, không tạo `storage:link` tới vùng private.
- Đặt APP_ENV=production, APP_DEBUG=false, APP_URL là URL HTTPS thật,
  APP_KEY ngẫu nhiên, SESSION_SECURE_COOKIE=true, SESSION_ENCRYPT=true,
  SESSION_DRIVER=database, CACHE_STORE=database, QUEUE_CONNECTION=sync,
  DB_CONNECTION=mysql và các biến DB_*.
- Để private networking kết nối MySQL, dùng hostname `mysql.railway.internal`
  hoặc đúng MYSQLHOST của service MySQL; không cần public TCP proxy.
- Startup chỉ chạy `migrate --force`, seed idempotent và optimize. Seed không
  ghi đè mật khẩu/thông tin của user đã tồn tại; không xóa database.
- Nguồn đưa lên bằng `railway up --service challenge1b-ncd`; không upload `.env`,
  vendor local, sessions, log hay dữ liệu private. Composer cài theo lockfile.
- `railway.json` được Railway hiện tại hỗ trợ nhưng có thông báo ngừng hỗ trợ
  từ 01/01/2027; nếu triển khai sau thời điểm đó, cấu hình Dockerfile, port,
  healthcheck và restart policy tương đương bằng Railway Dashboard/IaC.

Credit Railway dùng thử có hạn. Link này là hosting Railway, không phải tunnel
từ máy cá nhân; hết credit hoặc hết thời gian dùng thử, Railway có thể dừng
dịch vụ. Không có gói trả phí nào được nâng cấp trong quá trình bàn giao.

## Kiểm thử và quay video

Copy `.env.testing.example` thành `.env.testing`, cấu hình một MySQL database
**riêng** có tên chính xác `challenge1b_testing`, chạy
`php artisan key:generate --env=testing`, rồi `php artisan test`.
Test từ chối reset/migrate khi tên database kiểm thử không đúng.

`python scripts/record-demo.py https://your-host` dùng Playwright để quay thao
tác thực; sau đó dùng ffmpeg chuyển WebM thành H.264 MP4 tên
`c0ngdUng_demochallenge1.mp4`. Đáp án demo sinh ngẫu nhiên trong bộ nhớ; script
không ghi đáp án ra fixture, session, JSON hoặc database.

## Backup/khôi phục

Sao lưu đồng thời database MySQL và volume `/data/uploads`; schema/seed trong
GitHub chỉ là bộ cài sạch với bốn tài khoản, không thay cho backup dữ liệu live.
Khi chuyển hosting, giữ APP_KEY (đọc session mã hóa), import database và khôi
phục file upload tương ứng. Không expose `.env`, storage, SQL hoặc vendor.
