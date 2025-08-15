<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { DropdownMenu, DropdownMenuContent, DropdownMenuItem, DropdownMenuTrigger } from '@/components/ui/dropdown-menu';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthBase from '@/layouts/AuthLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ChevronDown, LoaderCircle } from 'lucide-vue-next';

const form = useForm({
    name: '',
    email: '',
    phone: '',
    address: '',
    date_of_birth: '',
    gender: '',
    username: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};

const genderOptions = [
    { value: 'male', label: 'Male' },
    { value: 'female', label: 'Female' },
    { value: 'other', label: 'Other' },
];

const getGenderLabel = (value: string) => {
    const option = genderOptions.find((opt) => opt.value === value);
    return option ? option.label : 'Select your gender';
};
</script>

<template>
    <AuthBase title="Create an account" description="Enter your details below to create your account">
        <Head title="Register" />

        <form method="POST" @submit.prevent="submit" class="flex flex-col gap-6">
            <div class="grid gap-6">
                <!-- Name -->
                <div class="grid gap-2">
                    <Label for="name">Full Name *</Label>
                    <Input
                        id="name"
                        type="text"
                        required
                        autofocus
                        :tabindex="1"
                        autocomplete="name"
                        v-model="form.name"
                        placeholder="Enter your full name"
                    />
                    <InputError :message="form.errors.name" />
                </div>

                <!-- Username -->
                <div class="grid gap-2">
                    <Label for="username">Username</Label>
                    <Input id="username" type="text" :tabindex="2" autocomplete="username" v-model="form.username" placeholder="Choose a username" />
                    <InputError :message="form.errors.username" />
                </div>

                <!-- Email -->
                <div class="grid gap-2">
                    <Label for="email">Email Address *</Label>
                    <Input id="email" type="email" required :tabindex="3" autocomplete="email" v-model="form.email" placeholder="email@example.com" />
                    <InputError :message="form.errors.email" />
                </div>

                <!-- Phone -->
                <div class="grid gap-2">
                    <Label for="phone">Phone Number</Label>
                    <Input id="phone" type="tel" :tabindex="4" autocomplete="tel" v-model="form.phone" placeholder="Enter your phone number" />
                    <InputError :message="form.errors.phone" />
                </div>

                <!-- Date of Birth -->
                <div class="grid gap-2">
                    <Label for="date_of_birth">Date of Birth</Label>
                    <Input id="date_of_birth" type="date" :tabindex="5" v-model="form.date_of_birth" />
                    <InputError :message="form.errors.date_of_birth" />
                </div>

                <!-- Gender -->
                <div class="grid gap-2">
                    <Label for="gender">Gender</Label>
                    <DropdownMenu>
                        <DropdownMenuTrigger as-child>
                            <Button variant="outline" class="justify-between" :tabindex="6">
                                {{ getGenderLabel(form.gender) }}
                                <ChevronDown class="h-4 w-4" />
                            </Button>
                        </DropdownMenuTrigger>
                        <DropdownMenuContent>
                            <DropdownMenuItem v-for="option in genderOptions" :key="option.value" @click="form.gender = option.value">
                                {{ option.label }}
                            </DropdownMenuItem>
                        </DropdownMenuContent>
                    </DropdownMenu>
                    <InputError :message="form.errors.gender" />
                </div>

                <!-- Address -->
                <div class="grid gap-2">
                    <Label for="address">Address</Label>
                    <textarea
                        id="address"
                        :tabindex="7"
                        v-model="form.address"
                        placeholder="Enter your address"
                        rows="3"
                        class="flex min-h-[80px] w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50"
                    ></textarea>
                    <InputError :message="form.errors.address" />
                </div>

                <!-- Password -->
                <div class="grid gap-2">
                    <Label for="password">Password *</Label>
                    <Input
                        id="password"
                        type="password"
                        required
                        :tabindex="8"
                        autocomplete="new-password"
                        v-model="form.password"
                        placeholder="Create a strong password"
                    />
                    <InputError :message="form.errors.password" />
                </div>

                <!-- Confirm Password -->
                <div class="grid gap-2">
                    <Label for="password_confirmation">Confirm Password *</Label>
                    <Input
                        id="password_confirmation"
                        type="password"
                        required
                        :tabindex="9"
                        autocomplete="new-password"
                        v-model="form.password_confirmation"
                        placeholder="Confirm your password"
                    />
                    <InputError :message="form.errors.password_confirmation" />
                </div>

                <Button type="submit" class="mt-2 w-full" tabindex="10" :disabled="form.processing">
                    <LoaderCircle v-if="form.processing" class="h-4 w-4 animate-spin" />
                    Create account
                </Button>
            </div>

            <div class="text-center text-sm text-muted-foreground">
                Already have an account?
                <TextLink :href="route('login')" class="underline underline-offset-4" :tabindex="11">Log in</TextLink>
            </div>
        </form>
    </AuthBase>
</template>
