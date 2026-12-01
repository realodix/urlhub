@extends('layouts.backend')

@section('title', 'Change User Password "'.$user->name.'" ‹ '.str()->title(auth()->user()->name))
@section('content')
<div class="container-alt max-w-340 flex flex-wrap">
    <div class="md:w-3/12 flex justify-between">
        <div class="px-4 sm:px-0">
            <h3 class="text-lg font-medium text-slate-900 dark:text-white">Change Password</h3>
            <p class="mt-1 text-sm text-slate-600 dark:text-dark-400">
                Ensure your account is using a long, random password to stay secure.
            </p>
        </div>
    </div>

    <div class="w-full md:w-8/12 lg:w-6/12 mt-5 md:mt-0 md:ml-4">
        @include('partials.messages')

        <form method="post" action="{{ route('user.password.update', $user) }}">
            @csrf
            <div class="card card-master overflow-hidden"
                x-data="{
                    show: true,
                    newPassword: '',
                    confirmPassword: '',
                    generatePassword() {
                        const chars = 'abcdefghijklmnopqrstuvwxyz0123456789';
                        let password = '';
                        for (let i = 0; i < 7; i++) {
                            password += chars[Math.floor(Math.random() * chars.length)];
                        }

                        this.newPassword = password;
                        this.confirmPassword = password;
                        this.show = false; // Automatically reveal the password so the user can view
                    }
                }"
            >
                <div class="grid grid-cols-6 gap-6 p-6">
                    <!-- Current Password -->
                    <div class="col-span-6 lg:col-span-5">
                        <label for="current_password" class="form-label">Your Password</label>
                        <input id="current_password" type="password" name="current_password" required
                            placeholder="Enter your current password" class="form-input mt-1">
                    </div>

                    <!-- New Password -->
                    <div class="col-span-6 lg:col-span-5">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                            <label for="new_password" class="form-label mb-0">New Password</label>

                            <button type="button"
                                    x-on:click="generatePassword()"
                                    class="inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-1 rounded-md border border-indigo-200 bg-indigo-50 text-indigo-700 hover:bg-indigo-100 dark:border-indigo-500/40 dark:bg-indigo-500/15 dark:text-indigo-300 dark:hover:bg-indigo-500/25 transition cursor-pointer">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                </svg>
                                Generate Password
                            </button>
                        </div>

                        <div class="relative">
                            <input id="new_password"
                                   x-bind:type="show ? 'password' : 'text'"
                                   x-model="newPassword"
                                   name="new_password"
                                   required
                                   placeholder="Enter or generate a new password"
                                   class="form-input mt-1 block pr-10">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center text-sm leading-5 cursor-pointer">
                                <x-icon-eye-slash x-on:click="show=!show" x-bind:class="{'hidden!': !show, 'block': show}" />
                                <x-icon-eye x-on:click="show=!show" x-bind:class="{'block text-red-700': !show, 'hidden!': show}" />
                            </div>
                        </div>
                    </div>

                    <!-- Confirmation Password -->
                    <div class="col-span-6 lg:col-span-5">
                        <label for="new_password_confirmation" class="form-label">Confirmation</label>
                        <div class="relative">
                            <input id="new_password_confirmation"
                                   x-bind:type="show ? 'password' : 'text'"
                                   x-model="confirmPassword"
                                   name="new_password_confirmation"
                                   required
                                   placeholder="Retype the new password"
                                   class="form-input mt-1 block pr-10">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center text-sm leading-5 cursor-pointer">
                                <x-icon-eye-slash x-on:click="show=!show" x-bind:class="{'hidden!': !show, 'block': show}" />
                                <x-icon-eye x-on:click="show=!show" x-bind:class="{'block text-red-700': !show, 'hidden!': show}" />
                            </div>
                        </div>

                        <!-- Password Match Indicator -->
                        <p x-show="confirmPassword.length > 0 && newPassword !== confirmPassword"
                           x-transition
                           class="mt-1.5 text-xs text-red-600 dark:text-red-400">
                            Passwords do not match.
                        </p>
                        <p x-show="confirmPassword.length > 0 && newPassword === confirmPassword"
                           x-transition
                           class="mt-1.5 text-xs text-emerald-600 dark:text-emerald-400">
                            Passwords match.
                        </p>
                    </div>
                </div>

                {{-- Card Footer Action Bar --}}
                <div class="flex items-center justify-between gap-4 border-t border-slate-200/80 bg-slate-50/70 px-6 py-4 dark:border-dark-800 dark:bg-dark-950/50">
                    <span class="text-xs text-slate-500 dark:text-dark-400">
                        You will stay logged in after changing your password.
                    </span>
                    <button type="submit"
                        class="inline-flex h-9 shrink-0 cursor-pointer items-center justify-center rounded-xl bg-slate-900 px-5 text-xs font-semibold text-white shadow-xs transition-all hover:bg-slate-800 active:scale-[0.99] dark:bg-white dark:text-slate-950 dark:hover:bg-slate-100">
                        Change Password
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
