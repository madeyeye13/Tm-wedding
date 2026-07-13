<?php

namespace App\Livewire\Admin;

use App\Models\Setting;
use App\Models\Chapter;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

#[Layout('layouts.admin')]
class OurStoryManager extends Component
{
    use WithFileUploads;

    public ?Setting $setting = null;
    public ?string $story_photo_path = null;
    public bool $showPhotoUpload = false;
    public string $photoSaveStatus = '';

    public $chapters = []; // Array of chapters
    public $newChapterTitle = '';
    public $newChapterContent = '';

    public function mount(): void
    {
        $this->setting = Setting::first();
        $this->story_photo_path = $this->setting?->story_photo_path ?? null;
        
        // Load existing chapters
        $this->chapters = $this->setting?->chapters->map(fn ($ch) => [
            'id' => $ch->id,
            'title' => $ch->title,
            'content' => $ch->content,
            'sort_order' => $ch->sort_order,
        ])->toArray() ?? [];
    }

    public function toggleShowPhotoUpload(): void
    {
        $this->showPhotoUpload = !$this->showPhotoUpload;
    }

    public function updatedStoryPhoto(): void
    {
        try {
            $this->validate([
                'story_photo' => 'required|image|max:5120', // 5MB
            ]);
        } catch (\Exception $e) {
            $this->dispatch('toast', message: 'Invalid image. Max 5MB.', type: 'error');
        }
    }

    public function uploadPhoto(): void
    {
        try {
            $this->validate([
                'story_photo' => 'required|image|max:5120',
            ]);

            if (!$this->setting) {
                return;
            }

            // Delete old photo if exists
            if ($this->story_photo_path && Storage::disk('public')->exists($this->story_photo_path)) {
                Storage::disk('public')->delete($this->story_photo_path);
            }

            // Store new photo
            $path = $this->story_photo->store('story', 'public');

            $this->setting->update([
                'story_photo_path' => $path,
            ]);

            $this->story_photo_path = $path;
            $this->story_photo = null;
            $this->showPhotoUpload = false;

            $this->dispatch('toast', message: 'Photo uploaded successfully!', type: 'success');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Photo upload failed', ['error' => $e->getMessage()]);
            $this->dispatch('toast', message: 'Failed to upload photo.', type: 'error');
        }
    }

    public function deletePhoto(): void
    {
        if (!$this->setting || !$this->story_photo_path) {
            return;
        }

        if (Storage::disk('public')->exists($this->story_photo_path)) {
            Storage::disk('public')->delete($this->story_photo_path);
        }

        $this->setting->update([
            'story_photo_path' => null,
        ]);

        $this->story_photo_path = null;
        $this->dispatch('toast', message: 'Photo deleted.', type: 'success');
    }

    public function addChapter(): void
    {
        if (!$this->newChapterTitle || !$this->newChapterContent) {
            $this->dispatch('toast', message: 'Title and content are required.', type: 'error');
            return;
        }

        if (!$this->setting) {
            return;
        }

        $chapter = Chapter::create([
            'setting_id' => $this->setting->id,
            'title' => $this->newChapterTitle,
            'content' => $this->newChapterContent,
            'sort_order' => count($this->chapters),
        ]);

        $this->chapters[] = [
            'id' => $chapter->id,
            'title' => $chapter->title,
            'content' => $chapter->content,
            'sort_order' => $chapter->sort_order,
        ];

        $this->newChapterTitle = '';
        $this->newChapterContent = '';

        $this->dispatch('toast', message: 'Chapter added successfully!', type: 'success');
    }

    public function updateChapter($index): void
    {
        if (!isset($this->chapters[$index])) {
            return;
        }

        $chapter = Chapter::find($this->chapters[$index]['id']);
        if (!$chapter) {
            return;
        }

        $chapter->update([
            'title' => $this->chapters[$index]['title'],
            'content' => $this->chapters[$index]['content'],
        ]);

        $this->dispatch('toast', message: 'Chapter updated!', type: 'success');
    }

    public function deleteChapter($index): void
    {
        if (!isset($this->chapters[$index])) {
            return;
        }

        $chapterId = $this->chapters[$index]['id'];
        Chapter::find($chapterId)?->delete();

        unset($this->chapters[$index]);
        $this->chapters = array_values($this->chapters); // Re-index

        $this->dispatch('toast', message: 'Chapter deleted.', type: 'success');
    }

    public function render()
    {
        return view('livewire.admin.our-story-manager', [
            'setting' => $this->setting,
            'photoUrl' => $this->story_photo_path ? asset('storage/' . $this->story_photo_path) : null,
        ]);
    }
}