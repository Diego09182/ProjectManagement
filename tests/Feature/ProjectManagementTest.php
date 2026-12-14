<?php

namespace Tests\Feature;

use App\Models\File;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ProjectManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware();
    }

    public function test_project_store_validates_and_creates_project(): void
    {
        $this->post(route('projects.store'), [
            'title' => '',
            'importance' => 9,
            'status' => false,
        ])->assertSessionHasErrors(['title', 'importance']);

        $this->post(route('projects.store'), [
            'title' => '測試專案',
            'label' => '測試',
            'importance' => 3,
            'content' => '專案內容',
            'status' => false,
        ])->assertRedirect(route('projects.index'));

        $this->assertDatabaseHas('projects', [
            'title' => '測試專案',
            'importance' => 3,
        ]);
    }

    public function test_task_cannot_be_updated_or_deleted_from_another_project(): void
    {
        $project = Project::create([
            'title' => '專案 A',
            'importance' => 2,
            'status' => false,
        ]);
        $otherProject = Project::create([
            'title' => '專案 B',
            'importance' => 2,
            'status' => false,
        ]);
        $task = Task::create([
            'title' => '任務',
            'project_id' => $project->id,
            'status' => false,
        ]);

        $this->put(route('projects.tasks.update', [
            'project' => $otherProject,
            'task' => $task,
        ]), [
            'title' => '修改後任務',
            'status' => true,
        ])->assertNotFound();

        $this->delete(route('projects.tasks.destroy', [
            'project' => $otherProject,
            'task' => $task,
        ]))->assertNotFound();

        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'title' => '任務']);
    }

    public function test_files_are_uploaded_only_when_project_total_stays_at_five(): void
    {
        Storage::fake('public');

        $project = Project::create([
            'title' => '檔案專案',
            'importance' => 3,
            'status' => false,
        ]);

        foreach (range(1, 4) as $number) {
            DB::table('files')->insert([
                'name' => "file{$number}.txt",
                'path' => "uploads/file{$number}.txt",
                'project_id' => (int) $project->getKey(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->post(route('files.store', ['project' => $project]), [
            'project_id' => $project->id,
            'files' => [UploadedFile::fake()->create('one.txt', 10, 'text/plain')],
        ])->assertRedirect('/projects/' . $project->id);

        $this->assertSame(5, $project->files()->count());
    }
}
