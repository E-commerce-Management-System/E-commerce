<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

trait UploadImageTrait
{
    protected function imageManager(): ImageManager
    {
        return ImageManager::usingDriver(Driver::class);
    }

    /**
     * Upload រូបភាព ១ សន្លឹក ព្រមទាំង Resize
     */
    public function uploadImage(UploadedFile $file, string $folder, ?int $width = 800, ?int $height = null): string
    {
        $filename = Str::uuid().'.'.$file->getClientOriginalExtension();
        $path = "{$folder}/{$filename}";

        if ($width) {
            $image = $this->imageManager()->decode($file->getRealPath());
            $image->scaleDown(width: $width, height: $height);
            Storage::disk('public')->put($path, (string) $image->encode());
        } else {
            Storage::disk('public')->putFileAs($folder, $file, $filename);
        }

        return $path;
    }

    /**
     * Upload រូបភាពច្រើនសន្លឹកក្នុងពេលតែមួយ (ឧ. Product Gallery)
     *
     * @param  UploadedFile[]  $files
     * @return string[]
     */
    public function uploadMultipleImages(array $files, string $folder, ?int $width = 1200, ?int $height = null): array
    {
        $paths = [];

        foreach ($files as $file) {
            $paths[] = $this->uploadImage($file, $folder, $width, $height);
        }

        return $paths;
    }

    /**
     * លុបរូបភាពចេញពី Storage
     */
    public function deleteImage(?string $path): bool
    {
        if ($path && Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->delete($path);
        }

        return false;
    }

    /**
     * ជំនួសរូបភាពចាស់ដោយថ្មី (លុបចាស់ + Upload ថ្មី)
     */
    public function replaceImage(?string $oldPath, UploadedFile $newFile, string $folder, ?int $width = 800): string
    {
        $this->deleteImage($oldPath);

        return $this->uploadImage($newFile, $folder, $width);
    }

    /**
     * Return full public URL របស់រូបភាព
     */
    public function imageUrl(?string $path): ?string
    {
        return $path ? Storage::disk('public')->url($path) : null;
    }
}