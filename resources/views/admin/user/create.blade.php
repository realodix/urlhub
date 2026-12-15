@extends('layouts.admin')

@section('title', 'Add New User')
@section('content')
<div class="container-alt max-w-340">
    <div class="flex flex-wrap">
        <div class="flex justify-between md:w-3/12">
            <div class="px-4 sm:px-0">
                <h3 class="font-medium text-lg text-slate-900 dark:text-white">Add New User</h3>

                <p class="mt-1 text-sm text-slate-600 dark:text-dark-400">
                    Create a brand new user and add them to this site.
                </p>
            </div>
        </div>

        <div class="mt-5 md:mt-0 md:ml-4 w-full md:w-8/12 lg:w-6/12">
            @include('partials.messages')

            <form method="post" action="{{ route('user.store') }}">
                @csrf
                <div class="card card-master overflow-hidden"
                    x-data="{
                        show: true,
                        password: '',
                        generatePassword() {
                            const chars = 'abcdefghijklmnopqrstuvwxyz0123456789';
                            let generated = '';
                            for (let i = 0; i < 7; i++) {
                                generated += chars[Math.floor(Math.random() * chars.length)];
                            }

                            this.password = generated;
                            this.show = false; // Automatically reveal the password so the user can view
                        }
                    }"
                >
                    <div class="grid grid-cols-6 gap-6 p-6">
                        <!-- Username -->
                        <div class="col-span-6 lg:col-span-5">
                            <label for="username" class="form-label">Username</label>
                            <input id="username" name="username" type="text" required value="{{ old('username') }}"
                                   placeholder="Enter username" class="form-input mt-1">
                        </div>

                        <!-- E-mail Address -->
                        <div class="col-span-6 lg:col-span-5">
                            <label for="email" class="form-label">E-mail Address</label>
                            <input id="email" type="email" name="email" required value="{{ old('email') }}"
                                   placeholder="user@example.com" class="form-input mt-1">
                        </div>

                        <!-- Password -->
                        <div class="col-span-6 lg:col-span-5">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                                <label for="password" class="form-label mb-0">Password</label>

                                <!-- Generate Strong Password Button -->
                                <button type="button"
                                        x-on:click="generatePassword()"
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 border border-indigo-200 dark:border-indigo-500/40 rounded-md bg-indigo-50 hover:bg-indigo-100 dark:bg-indigo-500/15 dark:hover:bg-indigo-500/25 transition font-medium text-xs text-indigo-700 dark:text-indigo-300 cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                    </svg>
                                    Generate Password
                                </button>
                            </div>

                            <div class="relative">
                                <input id="password"
                                       x-bind:type="show ? 'password' : 'text'"
                                       x-model="password"
                                       name="password"
                                       required
                                       placeholder="Enter or generate a password"
                                       class="form-input block mt-1 pr-10">
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 text-sm leading-5 cursor-pointer">
                                    <x-icon-eye-slash x-on:click="show=!show" x-bind:class="{'hidden!': !show, 'block text-blue-600 dark:text-blue-500': show}" />
                                    <x-icon-eye x-on:click="show=!show" x-bind:class="{'text-red-600 dark:text-red-500': !show, 'hidden!': show}" />
                                </div>
                            </div>
                        </div>

                        <!-- Role -->
                        <div class="col-span-6 lg:col-span-5">
                            <label for="role" class="form-label">Role</label>
                            <select id="role" name="role" class="form-input mt-1">
                                <option value="user" @selected(old('role') === 'user')>User</option>
                                <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                            </select>
                        </div>
                    </div>

                    {{-- Card Footer Action Bar --}}
                    <div class="flex items-center justify-between gap-4 px-6 py-4 border-t border-neutral-200 dark:border-dark-800 bg-neutral-50 dark:bg-dark-950/50">
                        <span class="text-xs text-slate-500 dark:text-dark-400">
                            The new user can sign in immediately after creation.
                        </span>
                        <button type="submit" class="btn-prim">Add New User</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
