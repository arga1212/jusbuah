<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Profile" subtitle="Manage your account settings and preferences" />
    </x-slot>

    <div class="space-y-6">
        @if(session('status'))
            <x-alert type="success" :message="session('status')" />
        @endif

        <x-card>
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </x-card>

        <x-card>
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </x-card>

        <x-card>
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </x-card>
    </div>
</x-app-layout>
