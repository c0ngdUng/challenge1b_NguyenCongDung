<?php

namespace App\Http\Controllers;

use App\Models\Challenge;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ChallengeController extends Controller
{
    public function index(): View
    {
        return view('challenges.index', ['challenges' => Challenge::latest()->paginate(9)]);
    }

    public function create(): View
    {
        return view('challenges.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'hint' => ['required', 'string', 'max:3000'],
            'answer_file' => ['required', 'file', 'mimes:txt', 'extensions:txt', 'max:1024'],
        ]);
        $file = $request->file('answer_file');
        $filename = $file->getClientOriginalName();
        if (! preg_match('/\A[A-Za-z0-9]+(?: [A-Za-z0-9]+)*\.txt\z/D', $filename) || strlen($filename) > 150) {
            return back()->withErrors(['answer_file' => 'Tên file cần không dấu, các từ cách nhau đúng một dấu cách, đuôi .txt; tối đa 150 ký tự.'])->onlyInput('hint');
        }
        $content = file_get_contents($file->getRealPath());
        if (trim($content) === '' || ! mb_check_encoding($content, 'UTF-8') || str_contains($content, "\0")) {
            return back()->withErrors(['answer_file' => 'File phải có nội dung văn bản UTF-8 hợp lệ, không rỗng.'])->onlyInput('hint');
        }
        $key = (string) Str::uuid();
        $file->storeAs('challenges/'.$key, $filename, 'local');
        try {
            $challenge = Challenge::create(['teacher_id' => $request->user()->id, 'hint' => $data['hint'], 'storage_key' => $key]);
        } catch (\Throwable $error) {
            Storage::disk('local')->deleteDirectory('challenges/'.$key);
            throw $error;
        }

        return to_route('challenges.show', $challenge)->with('success', 'Đã tạo thử thách. Sinh viên có thể bắt đầu giải đố.');
    }

    public function show(Challenge $challenge): View
    {
        return view('challenges.show', ['challenge' => $challenge, 'content' => null, 'incorrect' => false]);
    }

    public function guess(Request $request, Challenge $challenge): Response|RedirectResponse
    {
        // Never flash guesses into the session, including validation failures.
        $answer = $request->input('answer');
        if (! is_string($answer) || strlen($answer) > 150 || trim($answer) === '') {
            return back()->withErrors(['answer' => 'Hãy nhập đáp án, tối đa 150 ký tự.']);
        }
        $answer = strtolower(trim($answer));
        if (str_ends_with($answer, '.txt')) {
            $answer = substr($answer, 0, -4);
        }
        $content = null;
        // Never construct a filesystem path from user input.
        foreach (Storage::disk('local')->files('challenges/'.$challenge->storage_key) as $path) {
            if (hash_equals(strtolower(pathinfo($path, PATHINFO_FILENAME)), $answer)) {
                $content = Storage::disk('local')->get($path);
                break;
            }
        }

        return response()->view('challenges.show', ['challenge' => $challenge, 'content' => $content, 'incorrect' => $content === null]);
    }
}
