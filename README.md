# Challenge 1b · Nguyễn Công Dũng

**Lớp Mình** — website quản lý sinh viên, tài liệu, bài tập và trò chơi giải đố
cho một lớp học, xây dựng bằng **Laravel 13.45 + PHP 8.4 + MySQL 8**.
Giao diện HTML/Blade, CSS và JavaScript thuần; Node không bắt buộc ở runtime.

- Mã nguồn: https://github.com/c0ngdUng/challenge1b_NguyenCongDung
- Website Railway: https://challenge1b-ncd-production.up.railway.app
- SQL bộ cài sạch: `database/challenge1b.sql` (schema + migrations + bốn tài khoản).
- Báo cáo phân tích và bằng chứng: thư mục `docs/`.
- Video: `c0ngdUng_demochallenge1.mp4`, xem GitHub Release bàn giao.

[Báo cáo PDF](docs/Challenge1b_PhanTich_Va_BaoCao_NguyenCongDung.pdf) ·
[Báo cáo Word](docs/Challenge1b_PhanTich_Va_BaoCao_NguyenCongDung.docx) ·
[Tải video và bộ bàn giao](https://github.com/c0ngdUng/challenge1b_NguyenCongDung/releases/tag/v1.0.0)

Nghiệm thu: **21 test, 358 assertion đạt** trên MySQL; video đủ 11 chương thao
tác thực trên Railway. Đã kiểm tra public HTTPS, bốn tài khoản, quyền tải bài
làm, CSRF và bảo toàn dữ liệu/file sau restart có xác nhận tiến trình mới.
Chi tiết có trong `docs/verification.json` và báo cáo.

## Tài khoản bắt buộc

| Vai trò | Tên đăng nhập | Mật khẩu |
| --- | --- | --- |
| Giáo viên | teacher1 | 123456a@A |
| Giáo viên | teacher2 | 123456a@A |
| Sinh viên | student1 | 123456a@A |
| Sinh viên | student2 | 123456a@A |

Bốn tài khoản chứa dữ liệu demo. Mật khẩu trong database là bcrypt hash.
Không có đăng ký tự do; giáo viên thêm sinh viên qua giao diện.

## Đối chiếu toàn bộ yêu cầu

| Yêu cầu | Điểm | Phần thực hiện |
| --- | ---: | --- |
| Laravel + MySQL | Bắt buộc | Laravel MVC, Eloquent, migrations, seeders, Blade; MySQL ở local/test/public |
| Giao diện HTML/CSS sạch đẹp | 1 | Tiếng Việt, dashboard, sidebar, tìm thành viên, form có label, responsive |
| Hosting public, tên challenge1_<viết tắt> | 1 | Railway HTTPS; logical challenge1_ncd, service challenge1b-ncd; người dùng chọn Railway thay 000webhost đã đóng cửa |
| Giáo viên thêm/sửa/xóa sinh viên | 1 | Username, password, họ tên, email, điện thoại; cả hai giáo viên thao tác được |
| Sinh viên sửa hồ sơ trừ username/họ tên | 1 | Email, điện thoại, mật khẩu; whitelist server bỏ qua trường giả mạo |
| Mọi user xem danh sách, hồ sơ và nhắn tin; sửa/xóa tin đã gửi | 2 | /users, /users/{id}; chỉ người gửi được sửa/xóa tin của mình |
| Giáo viên upload đề; sinh viên xem và tải | 1 | File private được tải qua controller có đăng nhập, giữ nguyên byte |
| Sinh viên nộp bài tương ứng; chỉ giáo viên xem danh sách | 1 | assignment_id + student_id; chặn danh sách và download trực tiếp đối với sinh viên |
| Giáo viên upload TXT tên không dấu và tạo gợi ý | 1 | Chỉ TXT gốc giữ tên; DB chỉ có teacher_id, hint, storage_key UUID, timestamps |
| Sinh viên đoán; chỉ đúng mới nhận nội dung | 1 | So tên file trong bộ nhớ; sai không lộ nội dung, GET sau đó đóng lại |
| **Tổng** | **10** | Đối chiếu phạm vi, không phải điểm do giảng viên đã chấm |

## Cài đặt nhanh

PHP 8.4+, Composer 2, MySQL 8+, extensions pdo_mysql, mbstring, fileinfo,
openssl, curl, zip, DOM/XML, ctype và tokenizer.

```sh
composer install
cp .env.example .env
# Tạo MySQL database/user riêng và điền DB_* trong .env.
php artisan key:generate
php artisan migrate --seed
php artisan serve --host=127.0.0.1 --port=8000
```

Hoặc import `database/challenge1b.sql` vào DB trống, cấu hình `.env` và tạo APP_KEY.
Chi tiết cài native, Docker, Railway và backup: [DEPLOYMENT.md](docs/DEPLOYMENT.md).

## Quyền và cách diễn giải các điểm chưa rõ

- Một lớp duy nhất, hai vai trò teacher/student. Hai giáo viên đều quản lý sinh
  viên và xem bài làm của lớp. CRUD sinh viên không sửa/xóa tài khoản giáo viên.
- Lời nhắn trên hồ sơ được mọi thành viên đã đăng nhập đọc. Người nhận và giáo
  viên không sửa/xóa tin do người khác gửi.
- Sinh viên chỉ thấy trạng thái/file-name của bài mình đã nộp; không thấy danh
  sách và không tải được bài làm, kể cả của mình. Chỉ giáo viên tải bài làm.
- Mỗi sinh viên có một bản nộp cho mỗi bài; nộp lại thay file cũ và cập nhật thời gian.
- Đáp án là phần tên trước `.txt`; có thể nhập kèm `.txt`, không phân biệt hoa
  thường, bỏ khoảng trắng hai đầu. Tên file gồm chữ ASCII/số, các từ cách nhau
  đúng một dấu cách. Không cho dấu tiếng Việt, `_`, `..` hoặc `/`.
- Không lưu đáp án nghĩa là không tạo bản sao ngoài tên TXT gốc đề yêu cầu giữ.
  Không có cột answer/hash, file phụ, fixture, session hoặc log chứa đáp án.
  Nếu cấm cả tên file gốc thì mâu thuẫn với đề bài.
- TXT phải có nội dung UTF-8, tối đa 1 MB; tài liệu/bài nộp tối đa 10 MB.
  Cho phép TXT, PDF, DOC, DOCX, ZIP, PNG, JPG, kiểm tra cả MIME và extension.
  Riêng TXT challenge kiểm tra trực tiếp UTF-8, nội dung không rỗng/không NUL
  và tên `.txt`: một bài thơ hợp lệ có thể được libmagic nhận là `text/x-asm`.
- Hồ sơ không hiển thị password/hash. Mật khẩu mới tối thiểu 8 ký tự; sinh viên
  đổi mật khẩu cần nhập mật khẩu hiện tại. Tài khoản demo vẫn dùng mật khẩu đề yêu cầu.

## Cấu trúc

```text
app/Http/Controllers/  Auth, dashboard, users, messages, assignments, challenges
app/Http/Middleware/   RequireRole, SecurityHeaders
app/Models/            User, Message, Assignment, Submission, Challenge
routes/web.php         Named routes, auth, role middleware, throttling
resources/views/       Blade tiếng Việt, escape dữ liệu mặc định
public/assets/         CSS/JS riêng, không phụ thuộc CDN
config/filesystems.php Disk private, không tạo route public phục vụ file
storage/app/private/   Upload local; production dùng /data/uploads trên volume
database/              Migrations, seeders, schema.sql, seed.sql, challenge1b.sql
scripts/               Xuất SQL, quay demo browser, tạo báo cáo
tests/Feature/         Kiểm thử nghiệp vụ và truy cập trái quyền trên MySQL
Dockerfile, docker/    PHP/Apache production; startup migration/seed idempotent
compose.yaml           Web + MySQL + hai volume riêng
```

## Kiểm thử

Copy `.env.testing.example` thành `.env.testing`, cấu hình DB riêng tên
`challenge1b_testing`, tạo test APP_KEY, rồi chạy `php artisan test`.
Test kiểm tra tên DB **trước** khi migrate/reset. Không chạy test vào DB public.

Bằng chứng bao gồm bốn login, CRUD sinh viên, field tampering, quyền lời nhắn,
XSS, SQL input, riêng tư bài nộp, byte download, upload sai loại/dung lượng,
challenge đúng/sai và không lưu bản sao đáp án, responsive mobile.
Video quay thao tác thật bằng Playwright trên URL public; script ở
`scripts/record-demo.py`.

## Hosting thay thế và giới hạn dùng thử

[Hostinger xác nhận 000webhost đóng cửa ngày 14/10/2024](https://www.hostinger.com/blog/000webhost-closes/).
Người dùng đã chọn Railway. Dấu `_` dùng trong tên logical; hostname dùng `-`.
Bản 1b có service, database/user và volume riêng.

Railway chạy trên cloud độc lập với máy cá nhân. Credit trial có hạn; dịch vụ
có thể dừng khi hết credit hoặc hết trial. Không nâng gói trả phí trong quá
trình thực hiện. Trạng thái deploy và kiểm tra thực được ghi trong báo cáo
và `docs/verification.json` sau nghiệm thu.
