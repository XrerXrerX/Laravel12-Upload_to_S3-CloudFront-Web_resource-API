<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Cloud, Eye, HardDrive, Image, LoaderCircle, Trash2, Upload } from 'lucide-vue-next';
import { computed, ref } from 'vue';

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
    display_path: string; // New field from backend
    formatted_size: string;
    storage_type: 'local' | 's3';
    created_at: string;
}

interface Props {
    images: ImageType[];
}

const props = defineProps<Props>();

const form = useForm({
    image: null as File | null,
    title: '',
    description: '',
    storage_type: 'local' as 'local' | 's3',
});

// Filter state
const filterStorage = ref<'all' | 'local' | 's3'>('all');

// Computed property for filtered images
const filteredImages = computed(() => {
    if (filterStorage.value === 'all') {
        return props.images;
    }
    return props.images.filter((image) => image.storage_type === filterStorage.value);
});

// Filter functions
const setFilter = (type: 'all' | 'local' | 's3') => {
    filterStorage.value = type;
};

// Computed properties for statistics
const localImagesCount = computed(() => props.images.filter((img) => img.storage_type === 'local').length);
const s3ImagesCount = computed(() => props.images.filter((img) => img.storage_type === 's3').length);

const submit = () => {
    // Debug: Log form data before submission (only in development)
    if (import.meta.env.DEV) {
        console.log('Form data before submission:', {
            image: form.image?.name,
            title: form.title,
            description: form.description,
            storage_type: form.storage_type,
        });
    }

    form.post(route('images.store'), {
        onSuccess: () => {
            form.reset();
            form.storage_type = 'local';
        },
    });
};

const handleFileChange = (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files[0]) {
        form.image = target.files[0];
    }
};

const deleteImage = (imageId: number) => {
    if (confirm('Are you sure you want to delete this image?')) {
        router.delete(route('images.destroy', imageId));
    }
};

const getStorageIcon = (storageType: string) => {
    return storageType === 's3' ? Cloud : HardDrive;
};

const getStorageLabel = (storageType: string) => {
    return storageType === 's3' ? 'S3 Cloud' : 'Local Storage';
};

const getStorageColor = (storageType: string) => {
    return storageType === 's3' ? 'text-blue-600' : 'text-green-600';
};

// Helper function to get correct image URL
const getImageUrl = (image: ImageType) => {
    // Use display_path from backend (already correct for both S3 and local)
    return image.display_path;
};

// Helper function for debug logging
const debugLog = (message: string, url: string) => {
    if (import.meta.env.DEV) {
        console.log(message, url);
    }
};

const debugError = (message: string, url: string) => {
    if (import.meta.env.DEV) {
        console.error(message, url);
    }
};

// Helper function to check if in development mode
const isDev = () => import.meta.env.DEV;

// Debug: Log received images data (only in development)
if (import.meta.env.DEV) {
    console.log('=== FRONTEND DEBUG ===');
    console.log('Total images received:', props.images.length);
    console.log('All images data:', props.images);

    if (props.images.length > 0) {
        console.log('Sample image data:', {
            id: props.images[0].id,
            storage_type: props.images[0].storage_type,
            file_path: props.images[0].file_path,
            url: props.images[0].url,
        });

        // Test getImageUrl function
        console.log('getImageUrl result:', getImageUrl(props.images[0]));

        // Test all images
        props.images.forEach((image, index) => {
            console.log(`Image ${index + 1}:`, {
                id: image.id,
                storage_type: image.storage_type,
                file_path: image.file_path,
                display_path: image.display_path,
                url: image.url,
            });
        });
    }
}
</script>

<template>
    <AppLayout>
        <Head title="Image Gallery" />

        <div class="p-6">
            <div class="mx-auto max-w-6xl">
                <div class="mb-8">
                    <h1 class="text-3xl font-bold tracking-tight">Image Gallery</h1>
                    <p class="mt-2 text-muted-foreground">Upload and manage your images on Local Storage or S3 Cloud</p>
                </div>

                <!-- Upload Form -->
                <div class="mb-8 rounded-lg border bg-white p-6 shadow-sm">
                    <div class="mb-6">
                        <h2 class="mb-2 flex items-center gap-2 text-xl font-semibold text-black">
                            <Upload class="h-5 w-5" />
                            Upload New Image
                        </h2>
                        <p class="text-muted-foreground">Upload your images here. Maximum file size is 5MB.</p>
                    </div>

                    <form @submit.prevent="submit" class="space-y-6">
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                            <div class="space-y-2">
                                <Label class="text-black" for="image">Choose Image *</Label>
                                <Input id="image" type="file" @change="handleFileChange" accept="image/*" class="cursor-pointer" required />
                                <p class="text-sm text-muted-foreground">Supported formats: JPEG, PNG, JPG, GIF, WebP (Max: 5MB)</p>
                            </div>

                            <div class="space-y-2">
                                <Label class="text-black" for="title">Title</Label>
                                <Input id="title" type="text" v-model="form.title" placeholder="Enter image title" />
                            </div>

                            <div class="space-y-2">
                                <Label class="text-black" for="storage_type">Storage Type *</Label>
                                <select
                                    id="storage_type"
                                    v-model="form.storage_type"
                                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50"
                                >
                                    <option value="local">Local Storage</option>
                                    <option value="s3">S3 Cloud Storage</option>
                                </select>
                                <p class="text-sm text-muted-foreground">
                                    <span v-if="form.storage_type === 'local'">Store image on local server</span>
                                    <span v-else>Store image on AWS S3 cloud</span>
                                </p>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <Label class="text-black" for="description">Description</Label>
                            <textarea
                                id="description"
                                v-model="form.description"
                                placeholder="Enter image description"
                                rows="3"
                                class="flex min-h-[80px] w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50"
                            ></textarea>
                        </div>

                        <Button type="submit" :disabled="form.processing || !form.image" class="w-full md:w-auto">
                            <LoaderCircle v-if="form.processing" class="mr-2 h-4 w-4 animate-spin" />
                            <Upload v-else class="mr-2 h-4 w-4" />
                            {{ form.processing ? 'Uploading...' : `Upload to ${getStorageLabel(form.storage_type)}` }}
                        </Button>
                    </form>

                    <!-- Success/Error Messages -->
                    <div v-if="($page.props.flash as any)?.success" class="mt-4 rounded-lg border border-green-200 bg-green-50 p-4">
                        <p class="text-green-800">{{ ($page.props.flash as any).success }}</p>
                    </div>

                    <div v-if="($page.props.flash as any)?.error" class="mt-4 rounded-lg border border-red-200 bg-red-50 p-4">
                        <p class="text-red-800">{{ ($page.props.flash as any).error }}</p>
                    </div>
                </div>

                <!-- Image Gallery -->
                <div class="rounded-lg border bg-white p-6 shadow-sm">
                    <div class="mb-6">
                        <div class="flex items-center justify-between">
                            <h2 class="mb-2 flex items-center gap-2 text-xl font-semibold text-black">
                                <Image class="h-5 w-5" />
                                Your Images ({{ filteredImages.length }} of {{ images.length }})
                            </h2>

                            <!-- Filter Buttons -->
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-medium text-gray-600">Filter:</span>
                                <div class="flex rounded-lg border border-gray-200 bg-gray-50 p-1">
                                    <button
                                        @click="setFilter('all')"
                                        :class="[
                                            'flex items-center gap-1 rounded-md px-3 py-1 text-sm font-medium transition-colors',
                                            filterStorage === 'all' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600 hover:text-gray-900',
                                        ]"
                                    >
                                        <Image class="h-4 w-4" />
                                        All
                                    </button>
                                    <button
                                        @click="setFilter('local')"
                                        :class="[
                                            'flex items-center gap-1 rounded-md px-3 py-1 text-sm font-medium transition-colors',
                                            filterStorage === 'local' ? 'bg-white text-green-600 shadow-sm' : 'text-gray-600 hover:text-green-600',
                                        ]"
                                    >
                                        <HardDrive class="h-4 w-4" />
                                        Local ({{ localImagesCount }})
                                    </button>
                                    <button
                                        @click="setFilter('s3')"
                                        :class="[
                                            'flex items-center gap-1 rounded-md px-3 py-1 text-sm font-medium transition-colors',
                                            filterStorage === 's3' ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-600 hover:text-blue-600',
                                        ]"
                                    >
                                        <Cloud class="h-4 w-4" />
                                        S3 Cloud ({{ s3ImagesCount }})
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div v-if="filteredImages.length === 0" class="py-12 text-center">
                        <Image class="mx-auto h-12 w-12 text-gray-400" />
                        <h3 class="mt-2 text-sm font-medium text-gray-900">
                            {{ filterStorage === 'all' ? 'No images' : `No ${filterStorage === 'local' ? 'local' : 'S3 cloud'} images` }}
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            {{
                                filterStorage === 'all'
                                    ? 'Get started by uploading your first image.'
                                    : `No images found in ${filterStorage === 'local' ? 'local storage' : 'S3 cloud storage'}.`
                            }}
                        </p>
                    </div>

                    <div v-else class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                        <div
                            v-for="image in filteredImages"
                            :key="image.id"
                            class="group relative overflow-hidden rounded-lg border bg-white shadow-sm transition-all hover:shadow-md"
                        >
                            <div class="aspect-square overflow-hidden bg-gray-100">
                                <img
                                    :src="getImageUrl(image)"
                                    :alt="image.title || image.original_name"
                                    class="h-full w-full cursor-pointer object-cover transition-transform group-hover:scale-105"
                                    @click="() => router.visit(route('images.show', image.id))"
                                    @error="debugError('Gallery image failed to load:', getImageUrl(image))"
                                    @load="debugLog('Gallery image loaded successfully:', getImageUrl(image))"
                                />
                            </div>

                            <div class="p-4">
                                <div class="mb-2 flex items-center justify-between">
                                    <h3 class="line-clamp-1 font-medium text-gray-900">
                                        {{ image.title || image.original_name }}
                                    </h3>
                                    <div class="flex items-center gap-1">
                                        <component
                                            :is="getStorageIcon(image.storage_type)"
                                            class="h-4 w-4"
                                            :class="getStorageColor(image.storage_type)"
                                        />
                                        <span class="text-xs" :class="getStorageColor(image.storage_type)">
                                            {{ getStorageLabel(image.storage_type) }}
                                        </span>
                                    </div>
                                </div>

                                <p v-if="image.description" class="mb-2 line-clamp-2 text-sm text-gray-600">
                                    {{ image.description }}
                                </p>

                                <div class="mb-3 flex items-center justify-between text-xs text-gray-500">
                                    <span>{{ image.formatted_size }}</span>
                                    <span>{{ image.extension.toUpperCase() }}</span>
                                </div>

                                <div class="flex items-center gap-2">
                                    <Button variant="outline" size="sm" class="flex-1" @click="() => router.visit(route('images.show', image.id))">
                                        <Eye class="mr-1 h-3 w-3" />
                                        View
                                    </Button>
                                    <Button variant="outline" size="sm" @click="deleteImage(image.id)">
                                        <Trash2 class="h-3 w-3" />
                                    </Button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
