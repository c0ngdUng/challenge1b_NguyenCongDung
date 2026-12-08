<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AssignmentController extends Controller
{
    public function index(): View
    {
        return view('assignments.index', ['assignments' => Assignment::with('teacher')->latest()->paginate(9)]);
    }

    public function create(): View
    {
        return view('assignments.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:10000'],
            'file' => $this->fileRules(),
        ]);
        $file = $request->file('file');
        $path = $file->store('assignments', 'local');
        try {
            $assignment = Assignment::create([
                'title' => $data['title'], 'description' => $data['description'] ?? '',
                'teacher_id' => $request->user()->id, 'file_path' => $path,
                'file_name' => $file->getClientOriginalName(), 'file_size' => $file->getSize(),
            ]);
        } catch (\Throwable $error) {
            Storage::disk('local')->delete($path);
            throw $error;
        }

        return to_route('assignments.show', $assignment)->with('success', 'Đã giao bài tập cho lớp.');
    }

    public function show(Request $request, Assignment $assignment): View
    {
        $assignment->load('teacher');
        $ownSubmission = $request->user()->isTeacher() ? null : $assignment->submissions()->where('student_id', $request->user()->id)->first();

        return view('assignments.show', compact('assignment', 'ownSubmission'));
    }

    public function download(Assignment $assignment): StreamedResponse
    {
        abort_unless(Storage::disk('local')->exists($assignment->file_path), 404);

        return Storage::disk('local')->download($assignment->file_path, $assignment->file_name);
    }

    public function submit(Request $request, Assignment $assignment): RedirectResponse
    {
        $request->validate(['file' => $this->fileRules()]);
        $file = $request->file('file');
        $path = $file->store('submissions', 'local');
        $oldPath = null;
        try {
            DB::transaction(function () use ($assignment, $request, $file, $path, &$oldPath) {
                $request->user()->newQuery()->whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
                $submission = Submission::firstOrNew(['assignment_id' => $assignment->id, 'student_id' => $request->user()->id]);
                $oldPath = $submission->file_path;
                $submission->fill(['file_path' => $path, 'file_name' => $file->getClientOriginalName(), 'file_size' => $file->getSize()])->save();
            });
        } catch (\Throwable $error) {
            Storage::disk('local')->delete($path);
            throw $error;
        }
        if ($oldPath) {
            Storage::disk('local')->delete($oldPath);
        }

        return to_route('assignments.show', $assignment)->with('success', 'Đã nộp bài. Giáo viên sẽ nhận được bài làm của bạn.');
    }

    public function submissions(Assignment $assignment): View
    {
        return view('assignments.submissions', [
            'assignment' => $assignment,
            'submissions' => $assignment->submissions()->with('student')->latest('updated_at')->paginate(20),
        ]);
    }

    public function downloadSubmission(Submission $submission): StreamedResponse
    {
        abort_unless(Storage::disk('local')->exists($submission->file_path), 404);

        return Storage::disk('local')->download($submission->file_path, $submission->file_name);
    }

    private function fileRules(): array
    {
        return ['required', 'file', 'max:10240', 'mimes:txt,pdf,doc,docx,zip,png,jpg,jpeg', 'extensions:txt,pdf,doc,docx,zip,png,jpg,jpeg'];
    }
}
