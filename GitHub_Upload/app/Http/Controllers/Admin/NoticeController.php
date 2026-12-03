<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Notice;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class NoticeController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $notices = Notice::with('category')
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%"))
            ->latest()
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.notices.index', compact('notices', 'search'));
    }

    public function create()
    {
        return view('admin.notices.form', [
            'notice' => new Notice(['status' => 'published']),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $data['user_id'] = $request->user()->id;
        $data['published_at'] = $data['status'] === 'published' ? now() : null;

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $this->storeFile($request->file('attachment'));
        }

        Notice::create($data);

        return redirect()->route('admin.notices.index')->with('success', 'Notice created successfully.');
    }

    public function edit(Notice $notice)
    {
        return view('admin.notices.form', [
            'notice' => $notice,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Notice $notice)
    {
        $data = $this->validated($request);

        if ($data['status'] === 'published') {
            $data['published_at'] = $notice->published_at ?? now();
        } else {
            $data['published_at'] = null;
        }

        if ($request->boolean('remove_attachment') && $notice->attachment) {
            $this->deleteFile($notice->attachment);
            $data['attachment'] = null;
        }

        if ($request->hasFile('attachment')) {
            if ($notice->attachment) {
                $this->deleteFile($notice->attachment);
            }
            $data['attachment'] = $this->storeFile($request->file('attachment'));
        }

        $notice->update($data);

        return redirect()->route('admin.notices.index')->with('success', 'Notice updated successfully.');
    }

    public function destroy(Notice $notice)
    {
        if ($notice->attachment) {
            $this->deleteFile($notice->attachment);
        }

        $notice->delete();

        return redirect()->route('admin.notices.index')->with('success', 'Notice deleted successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'body' => ['required', 'string'],
            'status' => ['required', 'in:draft,published'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ], [
            'attachment.mimes' => 'The attachment must be a PDF, JPG or PNG file.',
            'attachment.max' => 'The attachment must not be larger than 5 MB.',
        ]);
    }

    /** Files are saved directly in public/uploads/notices (no storage:link needed). */
    private function storeFile(UploadedFile $file): string
    {
        $name = Str::random(12).'_'.time().'.'.strtolower($file->getClientOriginalExtension());
        $file->move(public_path('uploads/notices'), $name);

        return $name;
    }

    private function deleteFile(string $name): void
    {
        $path = public_path('uploads/notices/'.$name);
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
