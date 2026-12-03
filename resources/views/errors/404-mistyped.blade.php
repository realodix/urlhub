<!DOCTYPE html>
<html lang="en" class="h-full antialiased">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>404 - Page not found | {{ config('app.name') }}</title>

    @vite(['resources/css/main.css', 'resources/js/app.js'])
</head>

<body class="relative flex flex-col min-h-full bg-[#FAFAFA] selection:bg-neutral-900 text-neutral-900 selection:text-white">
    <!-- Subtle Grid & Radial Gradient Background -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none -z-10">
        <!-- Fine Grid Pattern via Inline SVG Data URI -->
        <div class="absolute inset-0 opacity-[0.45]"
            style="background-image: url(&quot;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='32' height='32' viewBox='0 0 32 32'%3E%3Cpath d='M0 32V.5H32' fill='none' stroke='%23E5E5E5' stroke-width='1'/%3E%3C/svg%3E&quot;); mask-image: radial-gradient(ellipse 80% 70% at 50% 35%, #000 40%, transparent 100%); -webkit-mask-image: radial-gradient(ellipse 80% 70% at 50% 35%, #000 40%, transparent 100%);">
        </div>
        <!-- Top Subtle Ambient Glow -->
        <div class="absolute top-0 left-1/2 w-205 h-105 rounded-full opacity-40 blur-3xl -translate-x-1/2 -translate-y-1/2"
            style="background: radial-gradient(circle, rgba(212,212,216,0.65) 0%, rgba(250,250,250,0) 70%);"></div>
    </div>

    <main class="flex flex-1 flex-col items-center justify-center px-4 sm:px-6 lg:px-8 py-12">
        <div class="w-full max-w-xl">
            <div class="relative overflow-hidden p-6 sm:p-10 border border-neutral-200/90 rounded-2xl bg-white/95 shadow-[0_8px_30px_rgb(0,0,0,0.04)] backdrop-blur-md">
                <div class="flex items-center justify-between gap-2 mb-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1 border border-amber-200/80 rounded-full bg-amber-50/70 font-medium text-xs text-amber-800">
                        <span class="relative flex w-2 h-2">
                            <span class="absolute inline-flex w-full h-full rounded-full bg-amber-400 opacity-75 animate-ping"></span>
                            <span class="relative inline-flex w-2 h-2 rounded-full bg-amber-500"></span>
                        </span>
                        <span>Error 404 - Page not found</span>
                    </div>

                    <div class="flex items-center justify-center w-8 h-8 border border-neutral-200/80 rounded-lg bg-neutral-50 text-neutral-400">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="m18.84 12.25 1.72-1.71h-.02a5.004 5.004 0 0 0-.12-7.07 5.006 5.006 0 0 0-6.95 0l-1.72 1.71" />
                            <path d="m5.17 11.75-1.71 1.71a5.004 5.004 0 0 0 .12 7.07 5.006 5.006 0 0 0 6.95 0l1.71-1.71" />
                            <line x1="8" y1="2" x2="8" y2="5" />
                            <line x1="2" y1="8" x2="5" y2="8" />
                            <line x1="16" y1="19" x2="16" y2="22" />
                            <line x1="19" y1="16" x2="22" y2="16" />
                        </svg>
                    </div>
                </div>

                <h1 class="font-semibold text-2xl sm:text-3xl tracking-tight text-neutral-900">
                    You’ve got the wrong address.
                </h1>

                <p class="mt-4 text-sm sm:text-[15px] leading-relaxed sm:leading-7 text-neutral-600">
                    You may have mis-typed the URL or simply clicked on a broken link or QR code. {{ config('app.name') }} links are
                    <code class="inline-flex items-center mx-0.5 px-1.5 border border-neutral-200/90 rounded-md bg-neutral-100/90 shadow-[0_1px_0_rgba(0,0,0,0.03)] font-mono font-medium text-[13px] text-neutral-800">CAse SeNsiTivE</code>,
                    so double check that everything is correct and try again.
                </p>

                <p class="mt-4 text-sm sm:text-[15px] leading-relaxed sm:leading-7 text-neutral-600">
                    If you continue to see this error, we suggest reaching out to the person or organization that shared it with you. P.S. You do not need to sign up (or sign in) to access a {{ config('app.name') }} link.
                </p>

                <div class="flex items-center justify-end mt-7">
                    <a href="{{ url('/') }}" class="inline-flex items-center justify-center gap-2 w-full sm:w-auto px-4 py-2.5 border border-neutral-900 focus:outline-none rounded-xl bg-neutral-900 hover:bg-neutral-800 shadow-xs hover:shadow-md focus:ring-2 focus:ring-neutral-900/20 active:scale-[0.99] transition-all duration-150 font-medium text-sm text-white">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                            <polyline points="9 22 9 12 15 12 15 22" />
                        </svg>
                        <span>Back to Home</span>
                    </a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
