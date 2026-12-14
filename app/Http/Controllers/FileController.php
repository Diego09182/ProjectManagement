<?php

namespace App\Http\Controllers;

use App\Models\File;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    public function download(File $file)
    {
        if (! Storage::disk('public')->exists($file->path)) {
            return redirect()->back()->with('error', '檔案不存在或已被刪除。');
        }

        return Storage::disk('public')->download($file->path, basename($file->path));
    }

    public function create(Project $project)
    {
        return inertia('Files/Create', [
            'project' => $project,
        ]);
    }

    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'files' => 'required|array|min:1|max:5',
            'files.*' => 'required|file|max:4096',
            'project_id' => 'required|integer|exists:projects,id',
        ], [
            'files.required' => '請選擇要上傳的檔案。',
            'files.array' => '檔案格式無效。',
            'files.min' => '請至少選擇一個檔案。',
            'files.max' => '一次最多只能上傳 5 個檔案。',
            'files.*.required' => '每個檔案都是必填的。',
            'files.*.file' => '每個上傳的檔案必須是有效的檔案。',
            'files.*.max' => '每個檔案的大小不能超過 4MB。',
            'project_id.required' => '專案 ID 是必填的。',
            'project_id.integer' => '專案 ID 必須是整數。',
            'project_id.exists' => '指定的專案不存在。',
        ]);

        $existingFileCount = $project->files()->count();
        $newFileCount = count($request->file('files'));

        if ($existingFileCount + $newFileCount > 5) {
            return redirect()->back()->withErrors([
                'files' => "此專案最多只能有 5 個檔案，目前已有 {$existingFileCount} 個檔案。",
            ]);
        }

        foreach ($request->file('files') as $uploadedFile) {
            $path = $uploadedFile->store('uploads', 'public');

            DB::table('files')->insert([
                'name' => $uploadedFile->getClientOriginalName(),
                'path' => $path,
                'project_id' => (int) $validated['project_id'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return redirect('/projects/'.(int) $validated['project_id'])
            ->with('success', '檔案上傳成功');
    }

    public function destroy(Project $project, File $file)
    {
        if ((int) $file->project_id !== (int) $project->id) {
            abort(404);
        }

        if (! empty($file->path) && Storage::disk('public')->exists($file->path)) {
            Storage::disk('public')->delete($file->path);
        }

        $file->delete();

        return redirect()->back()->with('success', '檔案已刪除');
    }
}
