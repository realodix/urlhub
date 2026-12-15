<x-modal name="add-password-modal" maxWidth="md">
    <x-slot:title>
        <div class="flex items-center gap-3">
            <div class="flex shrink-0 items-center justify-center w-10 h-10 rounded-full bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
            </div>
            <div>
                <h3 class="font-semibold text-lg leading-tight text-neutral-900 dark:text-neutral-100">
                    Protect Link with Password
                </h3>
                <p class="mt-0.5 text-xs text-neutral-500 dark:text-neutral-400">
                    Target link: <span class="px-1.5 py-0.5 rounded bg-emerald-50 dark:bg-emerald-900/30 font-mono font-medium text-emerald-600 dark:text-emerald-400">{{ $url->keyword }}</span>
                </p>
            </div>
        </div>
    </x-slot:title>

    <form method="post" action="{{ route('link.password.store', $url) }}" class="mt-4 space-y-5"
        x-data="{
            showPass: false,
            showConfirm: false,
            password: '',
            passwordConfirmation: '',
            generatePassword() {
                const chars = 'abcdefghijklmnopqrstuvwxyz0123456789';
                let pass = '';
                for (let i = 0; i < 7; i++) {
                    pass += chars.charAt(Math.floor(Math.random() * chars.length));
                }
                this.password = pass;
                this.passwordConfirmation = pass;
                this.showPass = true;
                this.showConfirm = true;
            }
        }"
    >
        @csrf

        <div class="flex items-start gap-2.5 p-3 border border-amber-200 dark:border-amber-800/50 rounded-lg bg-amber-50 dark:bg-amber-900/20 text-xs text-amber-800 dark:text-amber-300">
            <svg class="shrink-0 mt-0.5 size-4 text-amber-500" viewBox="0 0 24 24" fill="currentColor"><path d="M12.8534 5.314C12.4635 4.67593 11.5368 4.67593 11.1468 5.314L3.71295 17.4785C3.30573 18.1449 3.7853 19 4.56623 19H19.434C20.2149 19 20.6945 18.1449 20.2873 17.4785L12.8534 5.314ZM9.44027 4.2711C10.6101 2.3569 13.3902 2.3569 14.56 4.2711L21.9938 16.4356C23.2155 18.4347 21.7768 21 19.434 21H4.56623C2.22344 21 0.784738 18.4347 2.00639 16.4356L9.44027 4.2711ZM12.0001 8.99999C12.5524 8.99999 13.0001 9.44771 13.0001 9.99999V13C13.0001 13.5523 12.5524 14 12.0001 14C11.4478 14 11.0001 13.5523 11.0001 13V9.99999C11.0001 9.44771 11.4478 8.99999 12.0001 8.99999ZM10.8517 16.5001C10.8517 15.865 11.3665 15.3501 12.0017 15.3501C12.6368 15.3501 13.1517 15.8649 13.1517 16.5001C13.1517 17.1352 12.6368 17.6501 12.0017 17.6501C11.3665 17.6501 10.8517 17.1352 10.8517 16.5001Z" fill="currentColor"></path></svg>
            <span>This link will be locked. Visitors must enter a password before being redirected to the destination URL.</span>
        </div>

        <div class="space-y-4">
            <!-- Input Password -->
            <div class="flex flex-col gap-1.5">
                <div class="flex items-center justify-between">
                    <label for="add_password" class="form-label mb-0">Password</label>
                    <button type="button" @click="generatePassword()" class="flex items-center gap-1 transition font-medium text-xs text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Generate Password
                    </button>
                </div>

                <div class="relative">
                    <input :type="showPass ? 'text' : 'password'"
                           name="password"
                           id="add_password"
                           x-model="password"
                           required
                           placeholder="Enter new password"
                           class="form-input w-full pr-10">

                    <button type="button"
                            @click="showPass = !showPass"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 focus:outline-none text-neutral-400 hover:text-neutral-600 dark:hover:text-neutral-300">
                        <svg x-show="!showPass" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                        <svg x-show="showPass" style="display: none;" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Input Confirm Password -->
            <div class="flex flex-col gap-1.5">
                <label for="add_password_confirmation" class="form-label">Confirm Password</label>
                <div class="relative">
                    <input :type="showConfirm ? 'text' : 'password'"
                           name="password_confirmation"
                           id="add_password_confirmation"
                           x-model="passwordConfirmation"
                           required
                           placeholder="Retype the new password"
                           class="form-input w-full pr-10">

                    <button type="button"
                            @click="showConfirm = !showConfirm"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 focus:outline-none text-neutral-400 hover:text-neutral-600 dark:hover:text-neutral-300">
                        <svg x-show="!showConfirm" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                        <svg x-show="showConfirm" style="display: none;" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                        </svg>
                    </button>
                </div>

                <p x-show="passwordConfirmation.length > 0 && password !== passwordConfirmation"
                   style="display: none;"
                   class="mt-1 text-xs text-red-600 dark:text-red-400">
                    Passwords do not match.
                </p>
            </div>
        </div>

        <!-- Footer Actions -->
        <div class="flex items-center justify-end gap-2 pt-4 border-t border-neutral-200 dark:border-dark-700">
            <button type="submit"
                :disabled="passwordConfirmation.length > 0 && password !== passwordConfirmation"
                class="btn-prim disabled:opacity-50 disabled:cursor-not-allowed"
            >
                Set Password
            </button>
        </div>
    </form>
</x-modal>
