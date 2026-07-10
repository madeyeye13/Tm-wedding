<?php

namespace App\Livewire\Public;

use App\Models\GalleryImage;
use App\Models\Setting;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.frontend')]
class GalleryPage extends Component
{
    use WithPagination;

    public string $password = '';
    public bool $authenticated = false;
    public bool $wrongPassword = false;
    public bool $rememberMe = false;

    public function mount(): void
    {
        $setting = Setting::first();
        $galleryPassword = $setting?->gallery_password;

        if (!$galleryPassword) {
            // No password set, gallery is public
            $this->authenticated = true;
            return;
        }

        // Check if guest has auth cookie
        if (request()->cookie('gallery_auth') === md5($galleryPassword)) {
            $this->authenticated = true;
        }
    }

    public function unlockGallery(): void
    {
        $setting = Setting::first();
        $galleryPassword = $setting?->gallery_password;

        if (!$galleryPassword || $this->password === $galleryPassword) {
            $this->authenticated = true;
            $this->wrongPassword = false;
            $this->password = '';

            // Set cookie if remember me is checked
            if ($this->rememberMe && $galleryPassword) {
                cookie()->queue(cookie('gallery_auth', md5($galleryPassword), 60 * 24 * 30));
            }
        } else {
            $this->wrongPassword = true;
            $this->password = '';
        }
    }

    public function render()
    {
        $images = $this->authenticated
            ? GalleryImage::where('active', true)->orderBy('sort_order')->paginate(20)
            : collect();

        $imagesData = $this->authenticated && $images instanceof \Illuminate\Pagination\LengthAwarePaginator
            ? $images->map(function ($i) {
                return [
                    'url' => $i->getUrlAttribute(),
                    'thumbnail' => $i->getThumbnailAttribute(),
                    'caption' => $i->caption ?? '',
                ];
            })->values()->toArray()
            : [];

        $setting = Setting::first();

        return view('livewire.public.gallery-page', [
            'images' => $images,
            'imagesData' => $imagesData,
            'needsPassword' => (bool) $setting?->gallery_password,
        ]);
    }
}