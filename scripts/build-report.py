"""Build the Vietnamese DOCX/PDF handover from verified deployment evidence."""
import json
import os
from pathlib import Path
from xml.sax.saxutils import escape

from docx import Document
from docx.shared import Inches, Pt, RGBColor
from reportlab.lib import colors
from reportlab.lib.styles import ParagraphStyle, getSampleStyleSheet
from reportlab.lib.units import cm
from reportlab.pdfbase import pdfmetrics
from reportlab.pdfbase.ttfonts import TTFont
from reportlab.platypus import (
    Image, Paragraph, SimpleDocTemplate, Spacer, Table, TableStyle,
)

ROOT = Path(__file__).resolve().parents[1]
OUT = Path(os.environ.get("REPORT_OUTPUT", str(ROOT / "docs")))
OUT.mkdir(parents=True, exist_ok=True)
proof = json.loads((ROOT / "docs/verification.json").read_text(encoding="utf-8"))
assert proof["public_verified"] and proof["browser_demo_passed"]
demo = json.loads((ROOT / "artifacts/demo-result.json").read_text(encoding="utf-8"))
URL = proof["public_url"]
REPO = "https://github.com/c0ngdUng/challenge1b_NguyenCongDung"
RELEASE = REPO + "/releases/tag/v1.0.0"

document = Document()
document.sections[0].header.paragraphs[0].text = "LỚP MÌNH  |  CHALLENGE 1B  |  NGUYỄN CÔNG DŨNG"
normal = document.styles["Normal"]
normal.font.name = "Arial"
normal.font.size = Pt(10)
normal.paragraph_format.space_after = Pt(7)
for name in ["Title", "Heading 1", "Heading 2"]:
    document.styles[name].font.name = "Arial"
    document.styles[name].font.color.rgb = RGBColor.from_string("174C40")
font_dir = Path(os.environ.get("WINDIR", "C:/Windows")) / "Fonts"
pdfmetrics.registerFont(TTFont("Arial", str(font_dir / "arial.ttf")))
pdfmetrics.registerFont(TTFont("Arial-Bold", str(font_dir / "arialbd.ttf")))
styles = getSampleStyleSheet()
styles.add(ParagraphStyle("VN", fontName="Arial", fontSize=9, leading=14, spaceAfter=7))
styles.add(ParagraphStyle("VNH1", fontName="Arial-Bold", fontSize=15, leading=21, textColor=colors.HexColor("#174c40"), spaceBefore=15, spaceAfter=10, keepWithNext=True))
styles.add(ParagraphStyle("VNH2", fontName="Arial-Bold", fontSize=11, leading=17, spaceBefore=10, spaceAfter=7, keepWithNext=True))
styles.add(ParagraphStyle("VNTitle", fontName="Arial-Bold", fontSize=25, leading=33, textColor=colors.HexColor("#174c40"), spaceAfter=20))
story = []


def paragraph(text):
    document.add_paragraph(text)
    story.append(Paragraph(escape(text).replace("\n", "<br/>"), styles["VN"]))


def heading(text, level=1):
    document.add_heading(text, level=level)
    story.append(Paragraph(escape(text), styles["VNH1" if level == 1 else "VNH2"]))


def table(headers, rows, widths=None):
    doc_table = document.add_table(rows=1, cols=len(headers))
    doc_table.style = "Light Shading Accent 1"
    for cell, value in zip(doc_table.rows[0].cells, headers):
        cell.text = str(value)
    for row in rows:
        for cell, value in zip(doc_table.add_row().cells, row):
            cell.text = str(value)
    data = [[Paragraph(escape(str(value)).replace("\n", "<br/>"), styles["VN"]) for value in row] for row in [headers, *rows]]
    pdf_table = Table(data, colWidths=widths, repeatRows=1, hAlign="LEFT")
    pdf_table.setStyle(TableStyle([
        ("BACKGROUND", (0, 0), (-1, 0), colors.HexColor("#e7eee4")),
        ("VALIGN", (0, 0), (-1, -1), "TOP"),
        ("GRID", (0, 0), (-1, -1), 0.35, colors.HexColor("#d5ddd3")),
        ("LEFTPADDING", (0, 0), (-1, -1), 7),
        ("RIGHTPADDING", (0, 0), (-1, -1), 7),
        ("BOTTOMPADDING", (0, 0), (-1, -1), 7),
        ("TOPPADDING", (0, 0), (-1, -1), 7),
    ]))
    story.extend([pdf_table, Spacer(1, 0.3 * cm)])


def screenshot(filename, caption):
    path = ROOT / "artifacts" / filename
    if not path.exists():
        return
    document.add_picture(str(path), width=Inches(6.1))
    document.add_paragraph(caption, style="Caption")
    from PIL import Image as PILImage
    with PILImage.open(path) as im:
        width, height = im.size
    ratio = min(17 * cm / width, 16 * cm / height)
    story.extend([Image(str(path), width=width * ratio, height=height * ratio), Paragraph(escape(caption), styles["VN"]), Spacer(1, 0.3 * cm)])


document.add_heading("CHALLENGE 1B\nPHÂN TÍCH YÊU CẦU VÀ BÁO CÁO BÀN GIAO", 0)
story.append(Paragraph("CHALLENGE 1B<br/>PHÂN TÍCH YÊU CẦU VÀ<br/>BÁO CÁO BÀN GIAO", styles["VNTitle"]))
paragraph("Người thực hiện: Nguyễn Công Dũng · GitHub: c0ngdUng")
paragraph("Ứng dụng: Lớp Mình · Laravel 13.45 · PHP 8.4 · MySQL 8")
paragraph("Nguồn yêu cầu: Challenge-1b.docx trong workspace do người dùng cung cấp. Báo cáo đối chiếu cả công nghệ, 10 điểm chức năng/giao diện/deploy và toàn bộ đầu ra.")
paragraph("Website public: " + URL)
paragraph("Project GitHub: " + REPO)
paragraph("Bộ bàn giao và video: " + RELEASE)
paragraph("Xác minh ngày " + proof["verified_at"] + ". Không coi localhost, trang tĩnh hoặc chỉ có source code là website Laravel/MySQL đã triển khai.")

heading("1. Phân tích phạm vi và các ràng buộc bắt buộc")
paragraph("Đề 1b yêu cầu lập trình bằng framework Laravel và database MySQL để quản lý thông tin sinh viên, tài liệu của một lớp. Bản PHP thuần của đề 1a không đáp ứng yêu cầu framework; bản này là ứng dụng Laravel MVC riêng, có Eloquent, migrations, seeders, routing, middleware, validation và Blade.")
paragraph("Phạm vi gồm một lớp, hai vai trò giáo viên và sinh viên. Không yêu cầu nhiều lớp, đăng ký tự do, admin, điểm số, deadline hay lịch sử chấm bài; những chức năng này không được thêm vào thay thế các yêu cầu chính.")
paragraph("Thang điểm tổng cộng 10: giao diện 1; deploy 1; CRUD sinh viên 1; tự sửa hồ sơ 1; danh sách/chi tiết/tin nhắn 2; upload/tải đề 1; nộp và quyền xem bài làm 1; tạo challenge 1; trả nội dung khi đoán đúng 1. Đầu ra còn bắt buộc GitHub source/database, link public, bốn tài khoản chính xác và MP4 đúng tên.")
paragraph("Điều kiện hosting nguyên văn không còn khả thi: 000webhost đóng cửa từ 14/10/2024 theo thông báo chính thức Hostinger. Người dùng đã trực tiếp chọn Railway trong phiên làm việc. Giữ tên logical challenge1_ncd; service/hostname dùng challenge1b-ncd để phân biệt đề 1b và dùng dấu gạch ngang hợp lệ cho hostname. Đây là điều chỉnh hosting được người dùng chấp thuận, không ghi nhận là đã triển khai lên 000webhost.")

heading("2. Đối chiếu từng yêu cầu và bằng chứng triển khai")
requirements = [
    ("R01 · Framework/DB", "Laravel + MySQL", "Laravel 13.45.0, PHP 8.4.28 local; migrations và test chạy trên MySQL 8.4.9; public dùng MySQL Railway. composer.lock, app/, routes/, database/ là source thực."),
    ("R02 · Giao diện · 1đ", "HTML/CSS rõ ràng, sạch đẹp", "Blade tiếng Việt, bố cục xanh chủ đạo, sidebar, dashboard, member cards, form có label, thông báo lỗi/thành công và responsive 1440px/390px. CSS/JS phục vụ cùng origin."),
    ("R03 · Deploy · 1đ", "Website public; tên challenge1_<viết tắt>", "Railway HTTPS ở URL ghi trang đầu; tên logical challenge1_ncd và service challenge1b-ncd. Có persistent volume và database riêng. Ngoại lệ 000webhost đã được người dùng chọn thay thế."),
    ("R04 · CRUD · 1đ", "Giáo viên thêm/sửa/xóa sinh viên đủ 5 trường", "UserController và role:teacher xử lý username/password/name/email/phone. Mật khẩu hash. Teacher1/teacher2 có cùng quyền; không được dùng route sinh viên để sửa/xóa giáo viên."),
    ("R05 · Hồ sơ · 1đ", "Sinh viên chỉ sửa thông tin của mình, trừ username/họ tên", "PATCH /profile lấy user từ session, chỉ whitelist email/phone/password. Form khóa username/name; server bỏ qua id/role/username/name gửi giả. Đổi mật khẩu xác minh mật khẩu hiện tại."),
    ("R06 · Thành viên/tin nhắn · 2đ", "Mọi user xem danh sách và chi tiết; gửi/sửa/xóa tin đã gửi", "GET /users và /users/{user} dành cho cả hai vai trò. Tin nhắn gắn sender_id từ session và recipient_id từ route. Chỉ sender sửa/xóa. Blade escape nội dung; hồ sơ không lộ password/hash."),
    ("R07 · Giao bài · 1đ", "Giáo viên upload file; sinh viên xem danh sách, tải đề", "AssignmentController, GET/POST /assignments và GET /assignments/{id}/download. File nằm private, kiểm tra MIME/extension/dung lượng. Download được so nội dung byte trong test và video."),
    ("R08 · Trả bài · 1đ", "Sinh viên upload bài làm tương ứng; chỉ giáo viên xem danh sách", "Submission gắn assignment_id + student_id, unique từng cặp; student_id lấy từ session. Sinh viên không vào danh sách hoặc download qua ID trực tiếp. Cả hai giáo viên xem và tải. Nộp lại thay file cũ trong transaction."),
    ("R09 · Tạo challenge · 1đ", "TXT chứa thơ/văn; tên không dấu, từ cách nhau 1 dấu cách; gợi ý; không lưu đáp án riêng", "Teacher upload TXT UTF-8 tối đa 1 MB. Giữ tên file trong folder private UUID. DB chỉ lưu teacher_id, hint, storage_key, timestamps; không có answer, hash, file manifest, fixture đáp án hay session/log chứa đáp án."),
    ("R10 · Giải đố · 1đ", "Sinh viên xem gợi ý; đúng thì trả nội dung TXT", "GET chỉ có gợi ý. POST /challenges/{id}/guess so tên file được liệt kê trong folder private, không nối input vào path. Sai không trả nội dung; đúng hiển thị văn bản đã escape. Refresh GET đóng lại nội dung."),
    ("O01 · Source/database", "Link project GitHub, code sạch đẹp", "Repository public riêng; MVC, named routes, typed controllers, Pint; SQL schema + seed + bản kết hợp để import sạch, không có credentials deployment."),
    ("O02 · Public/accounts", "Link public và 2 giáo viên + 2 sinh viên đúng đề", "teacher1/teacher2/student1/student2, cùng mật khẩu 123456a@A. Cả bốn đăng nhập trong test; bốn vai trò/tài khoản được thao tác trong video public."),
    ("O03 · Video", "<username>_demochallenge1.mp4", "c0ngdUng_demochallenge1.mp4: video trình duyệt thao tác thực, chuyển sang H.264 MP4. Bao gồm đủ 11 chương chức năng, tải/nộp file, sai/đúng challenge và các quyền theo vai trò."),
]
for code, request, implementation in requirements:
    heading(code + " — " + request, 2)
    paragraph(implementation)

heading("3. Ma trận phân quyền")
table(["Thao tác", "Giáo viên", "Sinh viên", "Chưa đăng nhập"], [
    ["Xem danh sách/chi tiết thành viên", "Có", "Có", "Chuyển login"],
    ["Thêm/sửa/xóa sinh viên", "Có, cả hai GV", "403", "Chuyển login"],
    ["Sửa username/họ tên của sinh viên", "Qua CRUD", "Bỏ qua trường giả", "Chuyển login"],
    ["Đổi email/điện thoại/mật khẩu của mình", "Có", "Có", "Chuyển login"],
    ["Gửi tin nhắn trên hồ sơ", "Có", "Có", "Chuyển login"],
    ["Sửa/xóa tin nhắn", "Chỉ tin đã gửi", "Chỉ tin đã gửi", "Chuyển login"],
    ["Upload đề bài", "Có", "403", "Chuyển login"],
    ["Xem và tải đề bài", "Có", "Có", "Chuyển login"],
    ["Nộp bài theo assignment", "403", "Có", "Chuyển login"],
    ["Xem danh sách/tải bài làm", "Có, cả hai GV", "403, kể cả của mình", "Chuyển login"],
    ["Tạo challenge", "Có", "403", "Chuyển login"],
    ["Xem gợi ý", "Có", "Có", "Chuyển login"],
    ["Đoán đáp án để mở nội dung", "403", "Có", "Chuyển login"],
], [6.6 * cm, 3.5 * cm, 4.2 * cm, 3 * cm])

heading("4. Thiết kế dữ liệu và lưu trữ")
table(["Bảng", "Dữ liệu và quan hệ"], [
    ["users", "id, username unique, password hash, name, email unique, phone, role enum; remember_token và timestamps của Laravel."],
    ["messages", "sender_id và recipient_id là FK users; body; timestamps. Khi xóa sinh viên, tin nhắn liên quan cascade."],
    ["assignments", "teacher_id FK; title, description, file_path ngẫu nhiên, file_name gốc, file_size, timestamps."],
    ["submissions", "assignment_id FK; student_id FK; file_path/name/size; unique(assignment_id, student_id); timestamps."],
    ["challenges", "teacher_id FK; hint; storage_key UUID unique; timestamps. Không chứa tên TXT, đáp án hoặc hash đáp án."],
    ["Bảng framework", "migrations, sessions, cache/cache_locks, jobs/job_batches/failed_jobs và password_reset_tokens theo migrations chuẩn Laravel. Không có chức năng reset password public ngoài phạm vi."],
], [3.6 * cm, 13.7 * cm])
paragraph("File đề, bài làm và TXT challenge đều ngoài public/. Laravel local disk tắt serve; không tạo symlink tới private storage. Railway UPLOAD_ROOT=/data/uploads trên volume /data. Database dùng user riêng chỉ có quyền trên challenge1b_ncd; không dùng schema 1a và không thay đổi dữ liệu project khác.")
paragraph("Diễn giải điểm mâu thuẫn của đề: đáp án phải là tên file được upload, trong khi đề cấm lưu đáp án ra file/DB. Vì tên file gốc bắt buộc tồn tại để làm đáp án, ứng dụng giữ duy nhất tên của chính TXT gốc; không tạo bản sao, file phụ hoặc cột DB nào. Khi đoán, chỉ đọc directory metadata của folder UUID tương ứng trong bộ nhớ.")

heading("5. Luồng nghiệp vụ và xử lý lỗi")
paragraph("Đăng nhập: validate username/password → Auth::attempt → regenerate session. Sai trả lỗi chung; có throttle. Logout hủy session và đổi CSRF token. Mọi route nghiệp vụ yêu cầu auth; vai trò được kiểm tra bằng middleware phía server.")
paragraph("Quản lý sinh viên: validate username/email unique, định dạng điện thoại và xác nhận mật khẩu → tạo/update chỉ trường được phép. Xóa sinh viên loại bỏ dữ liệu FK liên quan và file bài nộp. Không có luồng CRUD giáo viên ngoài đề.")
paragraph("Tin nhắn: chỉ user session quyết định sender_id; route quyết định người nhận. Khi sửa/xóa, so sender_id với auth id trước mutation. Tin của người khác trả 403 dù đã biết ID. Nội dung tối đa 2.000 ký tự và được escape khi hiển thị.")
paragraph("Giao/nộp bài: giáo viên upload đề có title, hướng dẫn và file. Sinh viên tải file gốc qua controller. Khi nộp, transaction khóa hàng user để tuần tự hóa cùng sinh viên, update-or-create một submission, sau commit xóa file cũ. Nếu ghi DB thất bại, file mới được dọn. Bài làm không có đường tải public.")
paragraph("Challenge: kiểm tra TXT có nội dung UTF-8 hợp lệ, tên ASCII với đúng một dấu cách giữa các từ, đuôi .txt. Đoán chấp nhận chữ hoa/thường và có hoặc không .txt. Không đưa input vào path; không flash đáp án vào session. Mỗi POST đúng mới hiển thị nội dung. Sai, path traversal hoặc GET mới đều không trả thơ.")
paragraph("Các giới hạn bổ sung phục vụ chạy public: TLS/secure cookie, session mã hóa, CSRF mặc định Laravel, prepared queries/Eloquent, private upload, MIME/extension/size validation, XSS escaping, headers nosniff/frame protection/CSP, throttle đăng nhập/tin nhắn/đoán. Đây là biện pháp triển khai, không thay thế yêu cầu chức năng nào.")

heading("6. Kiểm thử và bằng chứng nghiệm thu")
paragraph("Kết quả PHPUnit: " + str(proof["phpunit_tests"]) + " test đạt, " + str(proof["phpunit_assertions"]) + " assertion. Chạy trên MySQL thực, database challenge1b_testing riêng; có guard kiểm tra DB trước migrate/reset. Không chạy test phá dữ liệu trên database public.")
paragraph("Phạm vi test nghiệp vụ: guest access; bốn tài khoản/hash/login/logout; login sai và chuỗi SQL input; CRUD bởi cả hai giáo viên; chặn student CRUD và chặn sửa/xóa giáo viên; whitelist hồ sơ và đổi mật khẩu; unique/validation; mọi user xem profiles không lộ password; ownership lời nhắn và XSS; upload/download đúng byte; bài nộp riêng tư, nộp lại và xóa file; xóa sinh viên cascade; upload sai loại/thiếu/quá cỡ; challenge lưu trữ đúng, sai/đúng/path traversal và invalid TXT/name; private URLs và security headers.")
paragraph("Trình duyệt: Chromium headless điều khiển trình duyệt thật; video ghi trực tiếp URL Railway. Không dùng ảnh dựng để thay video. Các hành động gồm bốn lần đăng nhập theo tài khoản đề, upload và tải thực, xác nhận dữ liệu tải, role 403 và màn hình mobile không tràn ngang. Không phát hiện JavaScript page error trong phiên demo.")
paragraph("Kiểm tra public bổ sung và file giữ lại sau restart/redeploy: " + proof["persistence_summary"])
paragraph("Files bằng chứng: phpunit-output.txt, phpunit.xml (JUnit), demo-result.json, các screenshot, verification.json, video MP4 và manifest SHA-256. Kết quả phản ánh thời điểm nghiệm thu, không khẳng định bảo đảm tuyệt đối cho mọi cấu hình hoặc tất cả nguy cơ bảo mật.")
screenshot("06-dashboard-with-data.png", "Hình 1. Tổng quan chạy trên Railway sau khi có bài tập và challenge.")
screenshot("05-teacher-submissions.png", "Hình 2. Teacher2 xem danh sách bài làm và tải bài nộp student1.")
screenshot("04-challenge-unlocked.png", "Hình 3. Nội dung chỉ hiển thị khi sinh viên đoán đúng.")
screenshot("07-mobile.png", "Hình 4. Giao diện mobile 390px, kiểm tra không tràn ngang.")

heading("7. Triển khai public và hướng dẫn vận hành")
paragraph("Service Railway: challenge1b-ncd trong project challenge1_ncd. PHP 8.4/Apache chạy image build từ Dockerfile. DocumentRoot=/var/www/html/public, mod_rewrite bật, PORT=8080; healthcheck /up. Database MySQL private network; file upload có persistent volume /data. Source được upload độc lập qua Railway CLI, không phụ thuộc máy cá nhân để phục vụ website.")
paragraph("Production đặt APP_ENV=production, APP_DEBUG=false, APP_KEY ngẫu nhiên, APP_URL HTTPS, SESSION_SECURE_COOKIE=true, SESSION_ENCRYPT=true, SESSION_DRIVER=database, CACHE_STORE=database, QUEUE_CONNECTION=sync và UPLOAD_ROOT=/data/uploads. Không đưa .env, key, DB credentials, uploads hay session/log vào GitHub hoặc ZIP source.")
paragraph("Startup migrate --force, db:seed --force và optimize. Seeder firstOrCreate không ghi đè user/mật khẩu đã tồn tại, không reset database. Để chạy local, cài Composer dependencies, copy .env.example, tạo MySQL DB/user riêng, tạo APP_KEY, migrate --seed và artisan serve. Có SQL import sạch và Docker Compose trong source; hướng dẫn chi tiết tại docs/DEPLOYMENT.md.")
paragraph("Railway hiện dùng gói trial. Ở thời điểm kiểm tra đầu phiên còn khoảng 4,54 USD usage credit và báo 26 ngày; con số giảm theo sử dụng. Không nâng gói trả phí. Website có thể dừng khi hết trial/credit. Đây là giới hạn hosting cần ghi trong bàn giao, không được coi là đảm bảo public vĩnh viễn. Muốn duy trì lâu hơn, chủ tài khoản cần tự quyết định gói/tài nguyên phù hợp.")
paragraph("Backup đồng thời MySQL và upload volume. SQL trong repository là schema + bốn tài khoản để cài mới, không chứa file upload hoặc toàn bộ dữ liệu live. Khi chuyển host cần mang cả database, uploads và cấu hình tương ứng; tránh công khai storage/.env/SQL. Railway đang cảnh báo railway.json bị ngừng hỗ trợ từ 01/01/2027; sau mốc đó cấu hình build/healthcheck tương đương qua Dashboard/IaC.")

heading("8. Bộ đầu ra và tài khoản bàn giao")
table(["Đầu ra", "Vị trí"], [
    ["Website public HTTPS", URL],
    ["Source Laravel + MySQL SQL", REPO],
    ["Source ZIP, video, báo cáo", RELEASE],
    ["Video bắt buộc", "c0ngdUng_demochallenge1.mp4"],
    ["SQL import sạch", "database/challenge1b.sql; bản tách schema.sql + seed.sql"],
    ["Báo cáo", "Challenge1b_PhanTich_Va_BaoCao_NguyenCongDung.docx/.pdf"],
], [5.5 * cm, 11.8 * cm])
table(["Vai trò", "Username", "Password"], [
    ["Giáo viên", "teacher1", "123456a@A"], ["Giáo viên", "teacher2", "123456a@A"],
    ["Sinh viên", "student1", "123456a@A"], ["Sinh viên", "student2", "123456a@A"],
], [5.5 * cm, 5.5 * cm, 6.3 * cm])
paragraph("Mật khẩu student1 đã được khôi phục về đúng đề sau khi demo đổi mật khẩu; email/điện thoại mẫu cũng được trả về seed. Dữ liệu demo dùng example.com và thông tin giả, không phải thông tin sinh viên thật.")
heading("9. Các chương video")
table(["Bắt đầu", "Nội dung"], [[f"{int(item['start_seconds']) // 60:02d}:{int(item['start_seconds']) % 60:02d}", item["title"]] for item in demo["chapters"]], [2 * cm, 15.3 * cm])
heading("10. Tài liệu tham khảo")
paragraph("Đề gốc Challenge-1b.docx; Laravel Documentation https://laravel.com/docs/13.x; Deployment https://laravel.com/docs/13.x/deployment; Hostinger thông báo đóng cửa 000webhost https://www.hostinger.com/blog/000webhost-closes/; Railway https://docs.railway.com/. Đề còn dẫn tài liệu PHP cơ bản của giasutinhoc.vn; công nghệ thực hiện ở bản này tuân theo Laravel/MySQL của đề 1b.")

basename = "Challenge1b_PhanTich_Va_BaoCao_NguyenCongDung"
document.save(OUT / (basename + ".docx"))


def page_number(canvas, doc):
    canvas.saveState()
    canvas.setFont("Arial", 8)
    canvas.setFillColor(colors.HexColor("#697871"))
    canvas.drawString(1.8 * cm, 1.2 * cm, "Challenge 1b · Nguyễn Công Dũng")
    canvas.drawRightString(19.2 * cm, 1.2 * cm, str(doc.page))
    canvas.restoreState()


SimpleDocTemplate(str(OUT / (basename + ".pdf")), pagesize=(21 * cm, 29.7 * cm),
                  rightMargin=1.8 * cm, leftMargin=1.8 * cm, topMargin=1.8 * cm,
                  bottomMargin=1.8 * cm).build(story, onFirstPage=page_number, onLaterPages=page_number)
print("Created verified DOCX and PDF report.")
