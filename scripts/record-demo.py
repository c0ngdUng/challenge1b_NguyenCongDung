"""Record actual browser interactions, verify public behavior and capture evidence.

Usage: python scripts/record-demo.py https://your-host
Requires Playwright + Chromium. The challenge answer is generated in memory;
it is never saved as a fixture or answer manifest.
"""
import json
import os
import secrets
import sys
import time
from pathlib import Path

from playwright.sync_api import sync_playwright

sys.stdout.reconfigure(encoding="utf-8")
BASE = (sys.argv[1] if len(sys.argv) > 1 else "http://127.0.0.1:8192").rstrip("/")
OUT = Path(os.environ.get("DEMO_OUTPUT", str(Path(__file__).resolve().parents[1] / "artifacts")))
OUT.mkdir(parents=True, exist_ok=True)
chapters = []
started = time.monotonic()


def chapter(title):
    chapters.append({"start_seconds": round(time.monotonic() - started, 1), "title": title})
    print(title, flush=True)


def pause(page, seconds=2):
    page.wait_for_timeout(seconds * 1000)


def goto(page, path):
    response = page.goto(BASE + path)
    assert response.status == 200, (path, response.status)
    pause(page, 1)


def login(page, username):
    goto(page, "/login")
    page.get_by_label("Tên đăng nhập", exact=True).fill(username)
    page.get_by_label("Mật khẩu", exact=True).fill("123456a@A")
    pause(page, 1)
    page.get_by_role("button", name="Đăng nhập", exact=True).click()
    page.wait_for_url(BASE + "/")
    pause(page)


def logout(page):
    page.get_by_role("button", name="Đăng xuất", exact=True).click()
    page.wait_for_url(BASE + "/login")


def upload(page, field, filename, content):
    page.locator(f'input[name="{field}"]').set_input_files({
        "name": filename, "mimeType": "text/plain", "buffer": content.encode("utf-8")
    })


with sync_playwright() as p:
    browser = p.chromium.launch(headless=True, slow_mo=100)
    context = browser.new_context(
        viewport={"width": 1440, "height": 960},
        record_video_dir=str(OUT / "raw-video"),
        record_video_size={"width": 1440, "height": 960},
        accept_downloads=True,
    )
    page = context.new_page()
    page.on("dialog", lambda dialog: dialog.accept())
    errors = []
    page.on("pageerror", lambda error: errors.append(str(error)))
    chapter("01. Website public: teacher1 đăng nhập và xem tổng quan")
    goto(page, "/login")
    page.screenshot(path=str(OUT / "01-login.png"), full_page=True)
    login(page, "teacher1")
    page.screenshot(path=str(OUT / "02-dashboard.png"), full_page=True)

    chapter("02. Giáo viên thêm, sửa, xóa sinh viên đủ năm trường")
    goto(page, "/students/create")
    username = "demo_" + secrets.token_hex(3)
    for name, value in {
        "username": username, "name": "Nguyễn Hoài An", "email": username + "@example.com",
        "phone": "0903000011", "password": "123456a@A", "password_confirmation": "123456a@A"
    }.items():
        page.locator(f'[name="{name}"]').fill(value)
    pause(page)
    page.get_by_role("button", name="Lưu sinh viên", exact=True).click()
    page.get_by_role("link", name="Sửa sinh viên", exact=True).click()
    page.locator('[name="name"]').fill("Nguyễn Hoài An (đã cập nhật)")
    page.locator('[name="phone"]').fill("0903000099")
    pause(page)
    page.get_by_role("button", name="Lưu sinh viên", exact=True).click()
    pause(page)
    page.get_by_role("button", name="Xóa sinh viên", exact=True).click()
    page.wait_for_url(BASE + "/users")
    pause(page)

    chapter("03. Danh sách, hồ sơ; giáo viên gửi, sửa, xóa lời nhắn")
    goto(page, "/users?q=student1")
    page.get_by_role("link", name="Xem hồ sơ", exact=True).click()
    student1_url = page.url
    page.get_by_label("Gửi lời nhắn", exact=True).fill("Chào em, hãy đọc tài liệu trước khi nộp bài nhé.")
    page.get_by_role("button", name="Gửi tin nhắn", exact=True).click()
    pause(page)
    page.get_by_role("link", name="Sửa tin nhắn", exact=True).first.click()
    page.get_by_label("Nội dung lời nhắn", exact=True).fill("Chào em, giáo viên sẵn sàng hỗ trợ khi em cần.")
    page.get_by_role("button", name="Lưu tin nhắn", exact=True).click()
    pause(page)
    page.get_by_role("button", name="Xóa tin nhắn", exact=True).first.click()
    pause(page)

    chapter("04. Giáo viên upload file đề bài tập")
    goto(page, "/assignments/create")
    page.get_by_label("Tiêu đề bài tập", exact=True).fill("Thực hành Laravel: Xây dựng lớp học số")
    page.get_by_label("Mô tả và hướng dẫn", exact=True).fill(
        "1. Thiết kế database MySQL cho một lớp học.\n2. Dùng Laravel để quản lý sinh viên, lời nhắn và bài tập.\n3. Kiểm tra phân quyền giáo viên/sinh viên.\n4. Nộp báo cáo kết quả trong một file TXT."
    )
    assignment_content = "ĐỀ BÀI THỰC HÀNH LARAVEL\nXây dựng website quản lý lớp học bằng Laravel và MySQL.\nNộp báo cáo về chức năng và kiểm thử phân quyền.\n"
    upload(page, "file", "de bai laravel.txt", assignment_content)
    pause(page)
    page.get_by_role("button", name="Đăng bài tập", exact=True).click()
    assert not page.locator('.notice.error').count(), page.locator('.notice.error').all_text_contents()
    assignment_path = page.url.removeprefix(BASE)
    pause(page)

    chapter("05. Giáo viên tạo challenge: upload TXT tên không dấu và nhập gợi ý")
    goto(page, "/challenges/create")
    page.get_by_label("Gợi ý cho thử thách", exact=True).fill(
        "Hãy nhớ tên file giáo viên vừa chọn trong video để mở một thông điệp dành cho lớp. Nhập tên không có đuôi .txt."
    )
    answer = "lop " + secrets.token_hex(3)
    poem = "Mỗi ngày học một điều hay,\nCùng nhau góp nhặt, dựng xây ước mơ.\nBạn bè chung một trang vở,\nTri thức mở lối, đón chờ ngày mai."
    upload(page, "answer_file", answer + ".txt", poem)
    pause(page, 4)
    page.get_by_role("button", name="Tạo thử thách", exact=True).click()
    assert not page.locator('.notice.error').count(), page.locator('.notice.error').all_text_contents()
    challenge_path = page.url.removeprefix(BASE)
    pause(page)
    logout(page)

    chapter("06. Student1 đăng nhập và sửa email, điện thoại, mật khẩu")
    login(page, "student1")
    goto(page, "/profile")
    assert page.get_by_label("Tên đăng nhập", exact=True).is_disabled()
    assert page.get_by_label("Họ tên", exact=True).is_disabled()
    page.get_by_label("Email", exact=True).fill("student1.demo@example.com")
    page.get_by_label("Số điện thoại", exact=True).fill("0902888888")
    page.get_by_label("Mật khẩu hiện tại", exact=True).fill("123456a@A")
    page.get_by_label("Mật khẩu mới", exact=True).fill("Demo12345@A")
    page.get_by_label("Xác nhận mật khẩu mới", exact=True).fill("Demo12345@A")
    pause(page)
    page.get_by_role("button", name="Lưu thay đổi", exact=True).click()
    pause(page)
    # Restore required submission credentials and seed contact information via UI.
    page.get_by_label("Email", exact=True).fill("student1@example.com")
    page.get_by_label("Số điện thoại", exact=True).fill("0902000001")
    page.get_by_label("Mật khẩu hiện tại", exact=True).fill("Demo12345@A")
    page.get_by_label("Mật khẩu mới", exact=True).fill("123456a@A")
    page.get_by_label("Xác nhận mật khẩu mới", exact=True).fill("123456a@A")
    page.get_by_role("button", name="Lưu thay đổi", exact=True).click()

    chapter("07. Sinh viên xem thành viên, gửi/sửa/xóa lời nhắn của mình")
    goto(page, "/users?q=teacher1")
    page.get_by_role("link", name="Xem hồ sơ", exact=True).click()
    page.get_by_label("Gửi lời nhắn", exact=True).fill("Thưa thầy cô, em đã đọc đề và đang thực hiện bài làm.")
    page.get_by_role("button", name="Gửi tin nhắn", exact=True).click()
    pause(page)
    page.get_by_role("link", name="Sửa tin nhắn", exact=True).first.click()
    page.get_by_label("Nội dung lời nhắn", exact=True).fill("Thưa thầy cô, em đã hoàn thành và chuẩn bị nộp bài.")
    page.get_by_role("button", name="Lưu tin nhắn", exact=True).click()
    pause(page)
    page.get_by_role("button", name="Xóa tin nhắn", exact=True).first.click()

    chapter("08. Sinh viên tải đề đúng nội dung và nộp bài tương ứng")
    goto(page, "/assignments")
    goto(page, assignment_path)
    with page.expect_download() as event:
        page.locator('a.attachment').click()
    downloaded = event.value
    assert Path(downloaded.path()).read_text(encoding="utf-8") == assignment_content
    upload(page, "file", "bai lam student1.txt", "BÁO CÁO THỰC HÀNH\nĐã xây dựng Laravel + MySQL, phân quyền và kiểm thử các chức năng theo đề.\n")
    pause(page)
    page.get_by_role("button", name="Nộp bài làm", exact=True).click()
    pause(page)
    page.screenshot(path=str(OUT / "03-submission.png"), full_page=True)

    chapter("09. Sinh viên giải đố: sai không lộ nội dung, đúng trả bài thơ")
    goto(page, challenge_path)
    assert poem not in page.content()
    page.get_by_label("Đáp án của bạn", exact=True).fill("dap an sai")
    page.get_by_role("button", name="Kiểm tra đáp án", exact=True).click()
    assert poem not in page.content()
    pause(page)
    page.get_by_label("Đáp án của bạn", exact=True).fill(answer)
    page.get_by_role("button", name="Kiểm tra đáp án", exact=True).click()
    assert page.locator('.poem').inner_text() == poem
    pause(page, 4)
    page.screenshot(path=str(OUT / "04-challenge-unlocked.png"), full_page=True)
    goto(page, challenge_path)
    assert poem not in page.content()
    logout(page)

    chapter("10. Student2: không thấy bài làm người khác và bị chặn URL danh sách")
    login(page, "student2")
    goto(page, assignment_path)
    assert "bai lam student1.txt" not in page.content()
    response = page.goto(BASE + assignment_path + "/submissions")
    assert response.status == 403
    pause(page)
    goto(page, "/")
    logout(page)

    chapter("11. Teacher2 xem danh sách và tải bài làm student1")
    login(page, "teacher2")
    goto(page, assignment_path + "/submissions")
    assert "bai lam student1.txt" in page.content()
    with page.expect_download() as event:
        page.get_by_role("link", name="Tải bài làm", exact=True).first.click()
    assert "BÁO CÁO THỰC HÀNH" in Path(event.value.path()).read_text(encoding="utf-8")
    page.screenshot(path=str(OUT / "05-teacher-submissions.png"), full_page=True)
    pause(page, 4)
    goto(page, "/")
    page.screenshot(path=str(OUT / "06-dashboard-with-data.png"), full_page=True)
    page.set_viewport_size({"width": 390, "height": 844})
    pause(page)
    assert page.evaluate('document.documentElement.scrollWidth <= innerWidth')
    page.screenshot(path=str(OUT / "07-mobile.png"), full_page=True)
    page.set_viewport_size({"width": 1440, "height": 960})
    pause(page)
    assert not errors, errors
    video_path = str(page.video.path())
    context.close()
    browser.close()
    (OUT / "demo-result.json").write_text(json.dumps({
        "base_url": BASE, "chapters": chapters, "video": video_path,
        "assignment_path": assignment_path, "challenge_path": challenge_path,
        "browser_errors": errors, "passed": True
    }, ensure_ascii=False, indent=2), encoding="utf-8")
    print("Browser demo completed; all assertions passed.", flush=True)
