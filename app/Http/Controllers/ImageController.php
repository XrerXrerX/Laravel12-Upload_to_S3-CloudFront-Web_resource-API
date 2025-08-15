<?php

namespace App\Http\Controllers;

use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class ImageController extends Controller
{
    /**
     * Display the image upload page.
     */
    public function index(): Response
    {
        $images = Image::where('user_id', Auth::id())->latest()->get();
        
        // Transform images to include correct display path
        $transformedImages = $images->map(function ($image) {
            $displayPath = '';
            
            if ($image->storage_type === 's3') {
                // For S3, use CloudFront URL
                $displayPath = config('filesystems.disks.s3.url') . '/' . $image->file_path;
            } else {
                // For local, use storage path
                $displayPath = '/storage/' . $image->file_path;
            }
            
            return [
                'id' => $image->id,
                'title' => $image->title,
                'description' => $image->description,
                'filename' => $image->filename,
                'original_name' => $image->original_name,
                'file_path' => $image->file_path,
                'file_size' => $image->file_size,
                'mime_type' => $image->mime_type,
                'extension' => $image->extension,
                'storage_type' => $image->storage_type,
                'created_at' => $image->created_at,
                'updated_at' => $image->updated_at,
                'display_path' => $displayPath, // New field with correct path
                'url' => $image->url, // Keep original for compatibility
            ];
        });
        
        // Debug: Log what's being sent to frontend (only in development)
        if (config('app.debug')) {
            Log::info('Sending images to frontend:', [
                'count' => $transformedImages->count(),
                'sample_image' => $transformedImages->first() ? [
                    'id' => $transformedImages->first()['id'],
                    'storage_type' => $transformedImages->first()['storage_type'],
                    'file_path' => $transformedImages->first()['file_path'],
                    'display_path' => $transformedImages->first()['display_path'],
                ] : null
            ]);
        }
        
        return Inertia::render('Images/Index', [
            'images' => $transformedImages,
        ]);
    }

    /**
     * Display the image preview.
     */
    public function show(Image $image): Response
    {
        // Check if user owns the image
        if ($image->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Debug: Check file existence and generate URL
        $fileExists = false;
        $generatedUrl = '';
        
        if ($image->storage_type === 's3') {
            $fileExists = Storage::disk('s3')->exists($image->file_path);
            $generatedUrl = config('filesystems.disks.s3.url') . '/' . $image->file_path;
        } else {
            $fileExists = file_exists(storage_path('app/public/' . $image->file_path));
            $generatedUrl = url('storage/' . $image->file_path);
        }
        
        Log::info('Image debug info:', [
            'id' => $image->id,
            'file_path' => $image->file_path,
            'storage_type' => $image->storage_type,
            'file_exists' => $fileExists,
            'generated_url' => $generatedUrl,
            'accessor_url' => $image->url,
        ]);

        return Inertia::render('Images/Show', [
            'image' => $image,
            'debug' => [
                'file_exists' => $fileExists,
                'generated_url' => $generatedUrl,
                'storage_type' => $image->storage_type
            ]
        ]);
    }

    /**
     * Handle image upload.
     */
    public function store(Request $request)
    {
        // Debug: Log ALL request data first
        Log::info('=== UPLOAD REQUEST DEBUG ===');
        Log::info('Request method: ' . $request->method());
        Log::info('Request URL: ' . $request->url());
        Log::info('All request data:', $request->all());
        Log::info('Storage type from request: ' . ($request->storage_type ?? 'NULL'));
        Log::info('Has file: ' . ($request->hasFile('image') ? 'YES' : 'NO'));
        Log::info('================================');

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

            Log::info('Processing upload:', [
                'original_name' => $originalName,
                'filename' => $filename,
                'storage_type' => $storageType,
                'file_size' => $file->getSize(),
            ]);

            // Store file based on storage type
            if ($storageType === 's3') {
                Log::info('Uploading to S3...');
                $filePath = $file->storeAs('images', $filename, 's3');
                Log::info('S3 upload completed. File path: ' . $filePath);
            } else {
                Log::info('Uploading to local storage...');
                $filePath = $file->storeAs('images', $filename, 'public');
                Log::info('Local upload completed. File path: ' . $filePath);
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

            Log::info('Image record created:', [
                'id' => $image->id,
                'storage_type' => $image->storage_type,
                'file_path' => $image->file_path,
            ]);

            $storageName = $storageType === 's3' ? 'S3 Cloud' : 'Local Storage';
            return back()->with('success', "Image uploaded successfully to {$storageName}!");
        }

        return back()->with('error', 'No image selected.');
    }

    /**
     * Delete an image.
     */
    public function destroy(Image $image)
    {
        // Check if user owns the image
        if ($image->user_id !== Auth::id()) {
            return back()->with('error', 'Unauthorized action.');
        }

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

        return back()->with('success', 'Image deleted successfully!');
    }
}
