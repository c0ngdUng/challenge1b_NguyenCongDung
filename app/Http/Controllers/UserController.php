<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = mb_substr((string) $request->query('q', ''), 0, 100);
        $users = User::query()->when($search !== '', fn ($query) => $query->where(fn ($q) => $q->where('name', 'like', '%'.$search.'%')->orWhere('username', 'like', '%'.$search.'%')
        ))->orderBy('role')->orderBy('name')->paginate(12)->withQueryString();

        return view('users.index', compact('users', 'search'));
    }

    public function show(User $user): View
    {
        $messages = Message::with('sender')->where('recipient_id', $user->id)->latest()->paginate(10);

        return view('users.show', compact('user', 'messages'));
    }

    public function create(): View
    {
        return view('users.form', ['student' => new User]);
    }

    public function store(Request $request): RedirectResponse
    {
        $student = User::create([...$this->studentData($request), 'role' => 'student']);

        return to_route('users.show', $student)->with('success', 'Đã thêm sinh viên.');
    }

    public function edit(User $student): View
    {
        abort_unless($student->role === 'student', 403);

        return view('users.form', compact('student'));
    }

    public function update(Request $request, User $student): RedirectResponse
    {
        abort_unless($student->role === 'student', 403);
        $student->update($this->studentData($request, $student));

        return to_route('users.show', $student)->with('success', 'Đã cập nhật sinh viên.');
    }

    public function destroy(User $student): RedirectResponse
    {
        abort_unless($student->role === 'student', 403);
        $paths = Submission::where('student_id', $student->id)->pluck('file_path')->all();
        DB::transaction(fn () => $student->delete());
        Storage::disk('local')->delete($paths);

        return to_route('users.index')->with('success', 'Đã xóa sinh viên và dữ liệu liên quan.');
    }

    public function profile(): View
    {
        return view('users.profile');
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        // Explicit whitelist ignores forged username, name, role and id.
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => ['nullable', 'regex:/^\+?[0-9 ()-]{8,20}$/'],
            'current_password' => ['required_with:password', 'nullable', 'current_password'],
            'password' => ['nullable', 'string', 'min:8', 'max:128', 'confirmed'],
        ]);
        unset($data['current_password']);
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $user->update($data);
        $request->session()->regenerate();

        return back()->with('success', 'Đã cập nhật thông tin cá nhân.');
    }

    private function studentData(Request $request, ?User $student = null): array
    {
        $data = $request->validate([
            'username' => ['required', 'regex:/^[A-Za-z0-9_]{3,50}$/', Rule::unique('users')->ignore($student?->id)],
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($student?->id)],
            'phone' => ['nullable', 'regex:/^\+?[0-9 ()-]{8,20}$/'],
            'password' => [$student ? 'nullable' : 'required', 'string', 'min:8', 'max:128', 'confirmed'],
        ]);
        if (empty($data['password'])) {
            unset($data['password']);
        }

        return $data;
    }
}
