<?php

namespace App\Livewire\Admin;

use App\Models\GalleryImage;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
class GalleryManager extends Component
{
    use WithFileUploads, WithPagination;

    public array $uploads = [];
    public bool $uploading = false;
    public ?int $deleteId = null;
    public bool $showModal = false;

    protected $rules = [
        'uploads' => 'required|array|min:1',
        'uploads.*' => 'image|max:20480|mimes:jpg,jpeg,png,gif,webp,heic,heif',
    ];

    public function uploadImages(): void
    {
        $this->validate();
        $this->uploading = true;

        foreach ($this->uploads as $upload) {
            try {
                // Use Intervention Image to optimize
                $img = \Intervention\Image\Laravel\Facades\Image::read($upload->getRealPath());
                
                // Get original dimensions before scaling
                $originalWidth = $img->width();
                $originalHeight = $img->height();
                
                // Scale down if larger than 2000px
                if ($originalWidth > 2000 || $originalHeight > 2000) {
                    $img->scaleDown(2000, 2000);
                }
                
                // Get final dimensions
                $finalWidth = $img->width();
                $finalHeight = $img->height();
                
                // Save as optimized JPEG
                $path = 'gallery/' . uniqid() . '.jpg';
                Storage::disk('public')->put($path, $img->toJpeg(80));
                
                // Create thumbnail for admin preview
                $thumbImg = \Intervention\Image\Laravel\Facades\Image::read($upload->getRealPath());
                $thumbImg->scaleDown(400, 400);
                $thumbPath = 'gallery/' . uniqid() . '_thumb.jpg';
                Storage::disk('public')->put($thumbPath, $thumbImg->toJpeg(80));
                
            } catch (\Exception $e) {
                // Fallback: store original if optimization fails
                $path = $upload->store('gallery', 'public');
                $thumbPath = null;
                $finalWidth = null;
                $finalHeight = null;
            }

            GalleryImage::create([
                'path' => $path,
                'thumbnail_path' => $thumbPath ?? null,
                'caption' => null,
                'sort_order' => GalleryImage::max('sort_order') + 1,
                'width' => $finalWidth ?? null,
                'height' => $finalHeight ?? null,
                'active' => true,
            ]);
        }

        $this->reset('uploads');
        $this->uploading = false;
        $this->resetPage();
        $this->dispatch('toast', message: 'Images uploaded and compressed successfully.', type: 'success');
    }

    public function confirmDelete(int $id): void
    {
        $this->deleteId = $id;
        $this->showModal = true;
    }

    public function deleteImage(): void
    {
        if ($this->deleteId) {
            $img = GalleryImage::find($this->deleteId);
            if ($img) {
                Storage::disk('public')->delete($img->path);
                if ($img->thumbnail_path) {
                    Storage::disk('public')->delete($img->thumbnail_path);
                }
                $img->delete();
                $this->dispatch('toast', message: 'Image deleted.', type: 'success');
            }
        }
        $this->showModal = false;
        $this->deleteId = null;
    }

    public function cancelDelete(): void
    {
        $this->showModal = false;
        $this->deleteId = null;
    }

    public function toggleActive(int $id): void
    {
        $img = GalleryImage::find($id);
        if ($img) {
            $img->update(['active' => !$img->active]);
        }
    }

    public function render()
    {
        return view('livewire.admin.gallery-manager', [
            'images' => GalleryImage::orderBy('sort_order')->paginate(20),
            'total' => GalleryImage::count(),
        ]);
    }
}