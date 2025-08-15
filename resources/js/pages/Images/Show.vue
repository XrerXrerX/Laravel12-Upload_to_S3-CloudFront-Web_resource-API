<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ArrowLeft, Cloud, Download, HardDrive, Trash2 } from 'lucide-vue-next';

interface ImageType {
    id: number;
    title: string | null;
    description: string | null;
    filename: string;
    original_name: string;
    file_path: string;
    file_size: string;
    mime_type: string;
    extension: string;
    url: string;
    formatted_size: string;
    storage_type: 'local' | 's3';
    created_at: string;
    updated_at: string;
}

interface DebugInfo {
    file_exists: boolean;
    generated_url: string;
    storage_type: string;
}

interface Props {
    image: ImageType;
    debug?: DebugInfo;
}

const props = defineProps<Props>();

const deleteImage = () => {
    if (confirm('Are you sure you want to delete this image?')) {
        router.delete(route('images.destroy', props.image.id));
    }
};

const openImage = (url: string) => {
    window.open(url, '_blank');
};

const getStorageIcon = (storageType: string) => {
    return storageType === 's3' ? Cloud : HardDrive;
};

const getStorageLabel = (storageType: string) => {
    return storageType === 's3' ? 'S3 Cloud Storage' : 'Local Storage';
};

const getStorageColor = (storageType: string) => {
    return storageType === 's3' ? 'text-blue-600' : 'text-green-600';
};

const getStorageDescription = (storageType: string) => {
    return storageType === 's3'
        ? 'This image is stored on AWS S3 cloud storage for better performance and reliability.'
        : 'This image is stored on your local server storage.';
};
</script>

<template>
    <AppLayout>
        <Head :title="image.title || 'Image Preview'" />

        <div class="p-6">
            <div class="mx-auto max-w-4xl">
                <!-- Back Button -->
                <div class="mb-6">
                    <Button variant="outline" @click="() => router.visit(route('images.index'))">
                        <ArrowLeft class="mr-2 h-4 w-4" />
                        Back to Gallery
                    </Button>
                </div>

                <!-- Image Preview -->
                <div class="mb-8 rounded-lg border bg-white p-6 shadow-sm">
                    <div class="mb-4 flex items-center justify-between">
                        <h1 class="text-2xl font-bold tracking-tight">
                            {{ image.title || image.original_name }}
                        </h1>
                        <div class="flex items-center gap-2">
                            <component :is="getStorageIcon(image.storage_type)" class="h-5 w-5" :class="getStorageColor(image.storage_type)" />
                            <span class="text-sm font-medium" :class="getStorageColor(image.storage_type)">
                                {{ getStorageLabel(image.storage_type) }}
                            </span>
                        </div>
                    </div>

                    <div class="flex justify-center">
                        <img
                            :src="image.url || debug?.generated_url"
                            :alt="image.title || image.original_name"
                            class="max-h-[600px] max-w-full rounded-lg object-contain shadow-lg"
                            @error="console.error('Image failed to load:', image.url || debug?.generated_url)"
                            @load="console.log('Image loaded successfully:', image.url || debug?.generated_url)"
                        />
                    </div>

                    <div v-if="image.description" class="mt-4">
                        <p class="text-gray-600">{{ image.description }}</p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-6 flex gap-3">
                        <Button @click="openImage(image.url || debug?.generated_url || '')">
                            <Download class="mr-2 h-4 w-4" />
                            Download
                        </Button>
                        <Button variant="destructive" @click="deleteImage">
                            <Trash2 class="mr-2 h-4 w-4" />
                            Delete
                        </Button>
                    </div>
                </div>

                <!-- Image Details -->
                <div class="grid gap-6 md:grid-cols-2">
                    <!-- File Information -->
                    <Card>
                        <CardHeader>
                            <CardTitle class="flex items-center gap-2">
                                <Download class="h-5 w-5" />
                                File Information
                            </CardTitle>
                        </CardHeader>
                        <CardContent class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-500">Original Name:</span>
                                <span class="text-sm">{{ image.original_name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-500">File Size:</span>
                                <span class="text-sm">{{ image.formatted_size }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-500">File Type:</span>
                                <span class="text-sm">{{ image.mime_type }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-500">Extension:</span>
                                <span class="text-sm">{{ image.extension.toUpperCase() }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-500">Upload Date:</span>
                                <span class="text-sm">{{ new Date(image.created_at).toLocaleDateString() }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-500">Modified Date:</span>
                                <span class="text-sm">{{ new Date(image.updated_at).toLocaleDateString() }}</span>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Storage Information -->
                    <Card>
                        <CardHeader>
                            <CardTitle class="flex items-center gap-2">
                                <component :is="getStorageIcon(image.storage_type)" class="h-5 w-5" :class="getStorageColor(image.storage_type)" />
                                Storage Information
                            </CardTitle>
                        </CardHeader>
                        <CardContent class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-500">Storage Type:</span>
                                <span class="text-sm font-medium" :class="getStorageColor(image.storage_type)">
                                    {{ getStorageLabel(image.storage_type) }}
                                </span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-500">File Path:</span>
                                <span class="text-sm break-all">{{ image.file_path }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-500">File Exists:</span>
                                <span class="text-sm" :class="debug?.file_exists ? 'text-green-600' : 'text-red-600'">
                                    {{ debug?.file_exists ? 'Yes' : 'No' }}
                                </span>
                            </div>
                            <div class="mt-4 rounded-lg bg-gray-50 p-3">
                                <p class="text-sm text-gray-600">
                                    {{ getStorageDescription(image.storage_type) }}
                                </p>
                            </div>
                        </CardContent>
                    </Card>
                </div>

                <!-- Debug Information (Development Only) -->
                <div v-if="debug" class="mt-6 rounded-lg border border-yellow-200 bg-yellow-50 p-4">
                    <h3 class="mb-2 font-medium text-yellow-800">Debug Information</h3>
                    <div class="space-y-1 text-sm text-yellow-700">
                        <div><strong>File Exists:</strong> {{ debug.file_exists ? 'Yes' : 'No' }}</div>
                        <div><strong>Generated URL:</strong> {{ debug.generated_url }}</div>
                        <div><strong>Storage Type:</strong> {{ debug.storage_type }}</div>
                        <div><strong>Accessor URL:</strong> {{ image.url || 'Not available' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
