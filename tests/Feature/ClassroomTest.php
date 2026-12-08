<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Challenge;
use App\Models\Message;
use App\Models\Submission;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ClassroomTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        // Check BEFORE the trait runs migrations or resets tables.
        $this->assertSame('mysql', config('database.default'));
        $this->assertSame('challenge1b_testing', config('database.connections.mysql.database'));
    }

    protected function setUp(): void
    {
        parent::setUp();
        // Refuse to migrate/reset anything except the dedicated testing database.
        $this->assertSame('challenge1b_testing', DB::connection()->getDatabaseName());
        $this->seed(DatabaseSeeder::class);
        Storage::fake('local');
    }

    private function user(string $username): User
    {
        return User::where('username', $username)->firstOrFail();
    }

    private function studentData(array $overrides = []): array
    {
        return array_replace([
            'username' => 'new_student', 'name' => 'Nguyễn Văn Mới',
            'email' => 'new@example.com', 'phone' => '0903000001',
            'password' => '123456a@A', 'password_confirmation' => '123456a@A',
        ], $overrides);
    }

    private function assignment(): Assignment
    {
        $this->actingAs($this->user('teacher1'))->post('/assignments', [
            'title' => 'Bài thực hành Laravel', 'description' => 'Đọc tài liệu và nộp bài.',
            'file' => UploadedFile::fake()->createWithContent('de bai.txt', 'Nội dung đề bài'),
        ])->assertRedirect();

        return Assignment::firstOrFail();
    }

    public function test_guests_cannot_access_classroom(): void
    {
        foreach (['/', '/users', '/profile', '/assignments', '/challenges', '/students/create'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
        $this->post('/students', $this->studentData())->assertRedirect('/login');
    }

    public function test_all_four_required_accounts_login_and_passwords_are_hashed(): void
    {
        foreach (['teacher1', 'teacher2', 'student1', 'student2'] as $username) {
            $user = $this->user($username);
            $this->assertNotSame('123456a@A', $user->password);
            $this->assertTrue(Hash::check('123456a@A', $user->password));
            $this->post('/login', ['username' => $username, 'password' => '123456a@A'])->assertRedirect('/');
            $this->assertAuthenticatedAs($user);
            $this->get('/')->assertOk();
            $this->post('/logout')->assertRedirect('/login');
            $this->assertGuest();
        }
    }

    public function test_wrong_login_is_rejected(): void
    {
        $this->post('/login', ['username' => "' OR 1=1 --", 'password' => 'bad'])->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_both_teachers_can_manage_students_but_not_teachers(): void
    {
        $this->actingAs($this->user('teacher1'))->get('/students/create')->assertOk();
        $this->post('/students', $this->studentData(['role' => 'teacher']))->assertRedirect();
        $student = $this->user('new_student');
        $this->assertSame('student', $student->role);
        $this->assertTrue(Hash::check('123456a@A', $student->password));
        $this->actingAs($this->user('teacher2'))->get('/students/'.$student->id.'/edit')->assertOk();
        $this->patch('/students/'.$student->id, $this->studentData(['name' => 'Tên đã sửa', 'phone' => '0903999999', 'password' => '', 'password_confirmation' => '']))->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $student->id, 'name' => 'Tên đã sửa', 'phone' => '0903999999']);
        $teacher = $this->user('teacher1');
        $this->get('/students/'.$teacher->id.'/edit')->assertForbidden();
        $this->patch('/students/'.$teacher->id, $this->studentData())->assertForbidden();
        $this->delete('/students/'.$teacher->id)->assertForbidden();
        $this->delete('/students/'.$student->id)->assertRedirect('/users');
        $this->assertDatabaseMissing('users', ['id' => $student->id]);
    }

    public function test_students_cannot_manage_classmates_or_create_teacher_content(): void
    {
        $student = $this->user('student2');
        $this->actingAs($this->user('student1'));
        foreach (['/students/create', '/students/'.$student->id.'/edit', '/assignments/create', '/challenges/create'] as $url) {
            $this->get($url)->assertForbidden();
        }
        $this->post('/students', $this->studentData())->assertForbidden();
        $this->patch('/students/'.$student->id, $this->studentData())->assertForbidden();
        $this->delete('/students/'.$student->id)->assertForbidden();
        $this->post('/assignments', [])->assertForbidden();
        $this->post('/challenges', [])->assertForbidden();
    }

    public function test_student_profile_only_allows_contact_and_password_changes(): void
    {
        $user = $this->user('student1');
        $other = $this->user('student2');
        $this->actingAs($user)->get('/profile')->assertOk();
        $this->patch('/profile', [
            'email' => 'updated@example.com', 'phone' => '0903555555',
            'name' => 'Forged', 'username' => 'forged', 'role' => 'teacher', 'id' => $other->id,
        ])->assertRedirect();
        $user->refresh();
        $this->assertSame('student1', $user->username);
        $this->assertSame('Lê Thảo Linh', $user->name);
        $this->assertSame('student', $user->role);
        $this->assertSame('updated@example.com', $user->email);
        $this->assertSame('student2@example.com', $other->fresh()->email);
        $this->patch('/profile', ['email' => $user->email, 'current_password' => 'wrong', 'password' => 'New12345@A', 'password_confirmation' => 'New12345@A'])->assertSessionHasErrors('current_password');
        $this->patch('/profile', ['email' => $user->email, 'current_password' => '123456a@A', 'password' => 'New12345@A', 'password_confirmation' => 'New12345@A'])->assertRedirect();
        $this->assertTrue(Hash::check('New12345@A', $user->fresh()->password));
    }

    public function test_invalid_and_duplicate_student_data_is_rejected(): void
    {
        $this->actingAs($this->user('teacher1'));
        $this->post('/students', $this->studentData(['username' => 'student1']))->assertSessionHasErrors('username');
        $this->post('/students', $this->studentData(['email' => 'not email', 'phone' => 'abcdefghi', 'password_confirmation' => 'mismatch']))->assertSessionHasErrors(['email', 'phone', 'password']);
        $this->assertDatabaseCount('users', 4);
    }

    public function test_every_role_can_view_all_users_and_profiles_without_passwords(): void
    {
        foreach (['teacher1', 'teacher2', 'student1', 'student2'] as $username) {
            $this->actingAs($this->user($username))->get('/users')->assertOk()->assertSee('Lê Thảo Linh');
            foreach (User::all() as $target) {
                $this->get('/users/'.$target->id)->assertOk()->assertSee($target->email)->assertDontSee($target->password);
            }
        }
        $this->get('/users?q=student1')->assertOk()->assertSee('student1@example.com')->assertDontSee('student2@example.com');
        $this->get('/users/999999')->assertNotFound();
    }

    public function test_message_sender_can_create_edit_delete_and_xss_is_escaped(): void
    {
        $recipient = $this->user('student2');
        $sender = $this->user('student1');
        $body = '<script>alert("xss")</script>';
        $this->actingAs($sender)->post('/users/'.$recipient->id.'/messages', ['body' => $body, 'sender_id' => $recipient->id])->assertRedirect();
        $message = Message::firstOrFail();
        $this->assertSame($sender->id, $message->sender_id);
        $this->get('/users/'.$recipient->id)->assertSee(e($body), false)->assertDontSee($body, false);
        $this->get('/messages/'.$message->id.'/edit')->assertOk();
        $this->patch('/messages/'.$message->id, ['body' => 'Đã sửa'])->assertRedirect();
        $this->assertDatabaseHas('messages', ['body' => 'Đã sửa']);
        $this->delete('/messages/'.$message->id)->assertRedirect();
        $this->assertDatabaseCount('messages', 0);
    }

    public function test_recipient_and_teachers_cannot_edit_or_delete_others_messages(): void
    {
        $message = Message::create(['sender_id' => $this->user('student1')->id, 'recipient_id' => $this->user('student2')->id, 'body' => 'Original']);
        foreach (['student2', 'teacher1', 'teacher2'] as $username) {
            $this->actingAs($this->user($username))->get('/messages/'.$message->id.'/edit')->assertForbidden();
            $this->patch('/messages/'.$message->id, ['body' => 'Forged'])->assertForbidden();
            $this->delete('/messages/'.$message->id)->assertForbidden();
        }
        $this->assertSame('Original', $message->fresh()->body);
    }

    public function test_teachers_also_send_and_manage_their_own_messages(): void
    {
        foreach (['teacher1', 'teacher2'] as $username) {
            $this->actingAs($this->user($username))->post('/users/'.$this->user('student1')->id.'/messages', ['body' => 'Nhắc học bài'])->assertRedirect();
            $message = Message::latest('id')->firstOrFail();
            $this->patch('/messages/'.$message->id, ['body' => 'Nhắc nộp bài'])->assertRedirect();
            $this->delete('/messages/'.$message->id)->assertRedirect();
        }
    }

    public function test_teacher_upload_and_all_roles_download_exact_assignment_bytes(): void
    {
        $assignment = $this->assignment();
        Storage::disk('local')->assertExists($assignment->file_path);
        foreach (['teacher1', 'teacher2', 'student1', 'student2'] as $username) {
            $this->actingAs($this->user($username))->get('/assignments')->assertOk()->assertSee($assignment->title);
            $this->get('/assignments/'.$assignment->id)->assertOk();
            $download = $this->get('/assignments/'.$assignment->id.'/download')->assertOk()->assertDownload('de bai.txt');
            $this->assertSame('Nội dung đề bài', $download->streamedContent());
        }
        $this->actingAs($this->user('teacher2'))->get('/assignments/create')->assertOk();
    }

    public function test_submission_privacy_replacement_and_teacher_download(): void
    {
        $assignment = $this->assignment();
        $url = '/assignments/'.$assignment->id;
        $this->actingAs($this->user('student1'))->post($url.'/submit', ['file' => UploadedFile::fake()->createWithContent('bai lam.txt', 'Bài làm riêng tư')])->assertRedirect();
        $submission = Submission::firstOrFail();
        $oldPath = $submission->file_path;
        $this->assertSame($assignment->id, $submission->assignment_id);
        $this->get($url)->assertOk()->assertSee('bai lam.txt');
        foreach (['student1', 'student2'] as $username) {
            $this->actingAs($this->user($username))->get($url.'/submissions')->assertForbidden();
            $this->get('/submissions/'.$submission->id.'/download')->assertForbidden();
        }
        $this->get($url)->assertDontSee('bai lam.txt');
        $this->actingAs($this->user('student1'))->post($url.'/submit', ['file' => UploadedFile::fake()->createWithContent('nop lai.txt', 'Bản cập nhật')])->assertRedirect();
        $this->assertDatabaseCount('submissions', 1);
        Storage::disk('local')->assertMissing($oldPath);
        foreach (['teacher1', 'teacher2'] as $username) {
            $this->actingAs($this->user($username))->get($url.'/submissions')->assertOk()->assertSee('nop lai.txt');
            $download = $this->get('/submissions/'.$submission->id.'/download')->assertDownload('nop lai.txt');
            $this->assertSame('Bản cập nhật', $download->streamedContent());
            $this->post($url.'/submit', [])->assertForbidden();
        }
    }

    public function test_student_deletion_cleans_submission_files_and_related_messages(): void
    {
        $assignment = $this->assignment();
        $student = $this->user('student1');
        $this->actingAs($student)->post('/assignments/'.$assignment->id.'/submit', ['file' => UploadedFile::fake()->createWithContent('answer.txt', 'Bài làm')]);
        $path = Submission::firstOrFail()->file_path;
        Message::create(['sender_id' => $student->id, 'recipient_id' => $this->user('teacher1')->id, 'body' => 'Lời nhắn']);
        $this->actingAs($this->user('teacher2'))->delete('/students/'.$student->id)->assertRedirect();
        $this->assertDatabaseCount('submissions', 0);
        $this->assertDatabaseCount('messages', 0);
        Storage::disk('local')->assertMissing($path);
    }

    public function test_upload_rejects_executables_oversized_and_missing_files(): void
    {
        $this->actingAs($this->user('teacher1'));
        foreach ([UploadedFile::fake()->createWithContent('shell.php', '<?php echo 1;'), UploadedFile::fake()->create('large.txt', 10241, 'text/plain')] as $file) {
            $this->post('/assignments', ['title' => 'Invalid', 'file' => $file])->assertSessionHasErrors('file');
        }
        $this->post('/assignments', ['title' => 'Invalid'])->assertSessionHasErrors('file');
        $this->assertDatabaseCount('assignments', 0);
    }

    public function test_challenge_persists_only_original_upload_not_answer_copies(): void
    {
        $filename = 'sample '.bin2hex(random_bytes(8));
        $poem = 'Nội dung chỉ mở sau khi giải đúng.';
        $this->actingAs($this->user('teacher1'))->post('/challenges', [
            'hint' => 'Một tác phẩm ẩn.', 'answer_file' => UploadedFile::fake()->createWithContent($filename.'.txt', $poem),
        ])->assertRedirect();
        $challenge = Challenge::firstOrFail();
        $row = $challenge->getRawOriginal();
        $this->assertSame(['id', 'teacher_id', 'hint', 'storage_key', 'created_at', 'updated_at'], array_keys($row));
        $this->assertStringNotContainsString($filename, json_encode($row));
        $this->assertSame(['challenges/'.$challenge->storage_key.'/'.$filename.'.txt'], Storage::disk('local')->allFiles());
        $this->assertStringNotContainsString($filename, json_encode(session()->all()));
        $this->actingAs($this->user('student1'));
        $url = '/challenges/'.$challenge->id;
        $this->get($url)->assertOk()->assertDontSee($filename)->assertDontSee($poem);
        $this->post($url.'/guess', ['answer' => '../../.env'])->assertOk()->assertSee('Chưa chính xác')->assertDontSee($poem);
        $this->post($url.'/guess', ['answer' => 'wrong'])->assertOk()->assertDontSee($poem);
        $this->post($url.'/guess', ['answer' => strtoupper($filename).'.TXT'])->assertOk()->assertSee($poem);
        $this->post($url.'/guess', ['answer' => $filename])->assertOk()->assertSee($poem);
        $this->get($url)->assertDontSee($poem);
        $this->assertStringNotContainsString($filename, json_encode(session()->all()));
        $this->post($url.'/guess', ['answer' => ''])->assertSessionHasErrors('answer');
        $this->actingAs($this->user('teacher2'))->post($url.'/guess', ['answer' => $filename])->assertForbidden();
    }

    public function test_invalid_challenge_names_and_content_are_rejected(): void
    {
        $this->actingAs($this->user('teacher2'))->get('/challenges/create')->assertOk();
        foreach (['co dau á.txt', 'hai  cach.txt', 'gach_duoi.txt', 'gach-ngang.txt', '.txt', 'wrong.pdf', 'trailing .txt'] as $name) {
            $this->post('/challenges', ['hint' => 'Gợi ý', 'answer_file' => UploadedFile::fake()->createWithContent($name, 'Nội dung')])->assertSessionHasErrors('answer_file');
        }
        $this->post('/challenges', ['hint' => 'Gợi ý', 'answer_file' => UploadedFile::fake()->createWithContent('blank.txt', '   ')])->assertSessionHasErrors('answer_file');
        $this->assertDatabaseCount('challenges', 0);
    }

    public function test_real_utf8_poem_upload_is_accepted_regardless_of_text_mime_guess(): void
    {
        $temporaryFile = tempnam(sys_get_temp_dir(), 'poem');
        $filename = 'poem '.bin2hex(random_bytes(8)).'.txt';
        $content = "Mỗi ngày học một điều hay,\nCùng nhau góp nhặt, dựng xây ước mơ.\nBạn bè chung một trang vở,\nTri thức mở lối, đón chờ ngày mai.";
        file_put_contents($temporaryFile, $content);
        try {
            // Real UploadedFile exercises libmagic; fake()->createWithContent
            // supplies a MIME based on extension and misses poetry classified as text/x-asm.
            $file = new UploadedFile($temporaryFile, $filename, 'text/plain', null, true);
            $this->actingAs($this->user('teacher1'))->post('/challenges', [
                'hint' => 'Nhớ tên file vừa tải lên.', 'answer_file' => $file,
            ])->assertSessionHasNoErrors()->assertRedirect();
            $challenge = Challenge::firstOrFail();
            $this->assertSame($content, Storage::disk('local')->get('challenges/'.$challenge->storage_key.'/'.$filename));
        } finally {
            if (file_exists($temporaryFile)) {
                unlink($temporaryFile);
            }
        }
    }

    public function test_private_paths_are_not_public_and_security_headers_exist(): void
    {
        $this->get('/login')->assertHeader('X-Content-Type-Options', 'nosniff')->assertHeader('X-Frame-Options', 'DENY');
        foreach (['/.env', '/database/schema.sql', '/storage/challenges/file.txt', '/storage/app/private/file.txt'] as $url) {
            $this->get($url)->assertNotFound();
        }
    }
}
