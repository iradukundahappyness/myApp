<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <!-- Profile Photo -->
        <div>
            <x-input-label :value="__('Profile Photo')" />
            <div class="mt-2 flex items-center gap-6">
                <div class="relative group">
                    <div class="relative">
                        <img id="profilePhotoPreview" src="{{ $user->profile_photo_url ?? '' }}" alt="{{ $user->name }}"
                             class="w-20 h-20 rounded-full object-cover border-2 border-gray-200 transition-all duration-300 group-hover:border-emerald-400 group-hover:shadow-lg group-hover:shadow-emerald-500/20
                             {{ $user->profile_photo_url ? '' : 'hidden' }}"
                             onerror="this.classList.add('hidden'); document.getElementById('profilePhotoInitials').classList.remove('hidden');">
                        <div id="profilePhotoInitials"
                             class="w-20 h-20 rounded-full bg-gradient-to-br from-emerald-400 to-blue-500 flex items-center justify-center text-white text-2xl font-bold transition-all duration-300 group-hover:shadow-lg group-hover:shadow-emerald-500/20
                             {{ $user->profile_photo_url ? 'hidden' : '' }}">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                    </div>
                    <div class="absolute inset-0 rounded-full bg-black/0 group-hover:bg-black/20 transition-all duration-300 flex items-center justify-center">
                        <i class="fas fa-camera text-white text-lg opacity-0 group-hover:opacity-100 transition-all duration-300"></i>
                    </div>
                </div>
                <div class="flex-1 space-y-3">
                    <div class="flex items-center gap-3">
                        <label for="profile_photo" class="cursor-pointer inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-500 hover:bg-emerald-600 active:bg-emerald-700 text-white text-sm font-medium rounded-xl shadow-sm hover:shadow-md hover:shadow-emerald-500/25 active:shadow-sm transition-all duration-200">
                            <i class="fas fa-upload text-xs"></i>
                            <span>Choose Photo</span>
                            <input id="profile_photo" name="profile_photo" type="file" class="hidden" accept="image/*" onchange="
                                const file = this.files[0];
                                const fileName = document.getElementById('selectedFileName');
                                if (file) {
                                    fileName.textContent = file.name;
                                    fileName.classList.remove('text-gray-400');
                                    fileName.classList.add('text-gray-700 dark:text-gray-300');
                                    const reader = new FileReader();
                                    reader.onload = function(e) {
                                        const img = document.getElementById('profilePhotoPreview');
                                        const initials = document.getElementById('profilePhotoInitials');
                                        img.src = e.target.result;
                                        img.classList.remove('hidden');
                                        initials.classList.add('hidden');
                                    };
                                    reader.readAsDataURL(file);
                                }
                            " />
                        </label>
                        <span id="selectedFileName" class="text-sm text-gray-400 truncate max-w-[180px]">No file chosen</span>
                    </div>
                    <div class="space-y-1">
                        <p class="text-xs text-gray-500 flex items-center gap-1.5">
                            <i class="fas fa-info-circle text-emerald-400"></i>
                            JPG, PNG, GIF or WebP. Max 2MB.
                        </p>
                        <x-input-error :messages="$errors->get('profile_photo')" />
                    </div>
                </div>
            </div>
        </div>

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
