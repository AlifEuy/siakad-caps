<x-app-layout>

        <div class="w-full grid lg:grid-cols-5 gap-4 items-start">
            <div class="ui-card lg:col-span-3 p-4 sm:p-8 bg-surface-container-lowest shadow sm:rounded-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
            <div class="ui-card lg:col-span-2 p-4 sm:p-8 bg-surface-container-lowest shadow sm:rounded-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>
</x-app-layout>
