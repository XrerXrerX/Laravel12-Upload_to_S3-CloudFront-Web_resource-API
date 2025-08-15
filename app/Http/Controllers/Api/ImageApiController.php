<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ImageUpload;
use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ImageApiController extends Controller
{
    /**
     * Get all images for authenticated user
     */
    public function index(Request $request)
    {
        $images = $request->user()->images()->latest()->get();
        return ImageUpload::collection($images);
    }

    /**
     * Get specific image
     */
    public function show(Request $request, $imageId)
    {
        $image = $request->user()->images()->findOrFail($imageId);
        return new ImageUpload($image);
    }

    /**
     * Upload new image
     */
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // Max 5MB
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500',
            'storage_type' => 'required|in:local,s3',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $originalName = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '_' . uniqid() . '.' . $extension;
            $storageType = $request->storage_type;

            // Store file based on storage type
            if ($storageType === 's3') {
                $filePath = $file->storeAs('images', $filename, 's3');
            } else {
                $filePath = $file->storeAs('images', $filename, 'public');
            }

            $image = Image::create([
                'user_id' => Auth::id(),
                'title' => $request->title,
                'description' => $request->description,
                'filename' => $filename,
                'original_name' => $originalName,
                'file_path' => $filePath,
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'extension' => $extension,
                'storage_type' => $storageType,
            ]);

            $storageName = $storageType === 's3' ? 'S3 Cloud' : 'Local Storage';
            
            return response()->json([
                'message' => "Image uploaded successfully to {$storageName}!",
                'image' => new ImageUpload($image)
            ], 201);
        }

        return response()->json([
            'message' => 'No image selected.'
        ], 400);
    }

    /**
     * Update image
     */
    public function update(Request $request, $imageId)
    {
        $image = $request->user()->images()->findOrFail($imageId);

        $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500',
        ]);

        $image->update([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return response()->json([
            'message' => 'Image updated successfully!',
            'image' => new ImageUpload($image)
        ]);
    }

    /**
     * Delete image
     */
    public function destroy(Request $request, $imageId)
    {
        $image = $request->user()->images()->findOrFail($imageId);

        // Delete file from storage
        if ($image->storage_type === 's3') {
            Storage::disk('s3')->delete($image->file_path);
        } else {
            if (file_exists(storage_path('app/public/' . $image->file_path))) {
                unlink(storage_path('app/public/' . $image->file_path));
            }
        }

        // Delete from database
        $image->delete();

        return response()->json([
            'message' => 'Image deleted successfully!'
        ]);
    }

    /**
     * Get image statistics
     */
    public function stats(Request $request)
    {
        $user = $request->user();
        
        $stats = [
            'total_images' => $user->images()->count(),
            'local_images' => $user->images()->where('storage_type', 'local')->count(),
            's3_images' => $user->images()->where('storage_type', 's3')->count(),
            'total_size' => $user->images()->sum('file_size'),
            'recent_uploads' => $user->images()->latest()->take(5)->get()->map(function($image) {
                return [
                    'id' => $image->id,
                    'title' => $image->title,
                    'filename' => $image->filename,
                    'created_at' => $image->created_at
                ];
            })
        ];

        return response()->json($stats);
    }
}
