<?php

namespace App\Http\Traits;

use Storage;

trait imgTrait
{
    /**
     * This function uploads image to storage
     * @param mixed $request
     * @return string
     */
    public function uploadImage($request): string
    {
        try {
            $imagePath = $request->file('image')->store('company', 'storage');
            return $imagePath;
        } catch (\Exception $e) {
            // Handle the exception as needed, e.g., log it or rethrow
            throw new \Exception('Error occurred during image upload: ' . $e->getMessage());
        }
    }
    /**
     * This function deletes image from storage
     * @param string $imagePath
     * @return void
     */
    public function deleteImage($imagePath)
    {
        try {
            Storage::disk('public')->delete($imagePath);
        } catch (\Exception $e) {
            // Handle the exception as needed, e.g., log it or rethrow
            throw new \Exception('Error occurred during image deletion: ' . $e->getMessage());
        }
    }
}