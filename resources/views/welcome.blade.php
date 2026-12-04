<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Praktikum Blog</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-950 text-slate-100">
        <header class="border-b border-white/10 bg-slate-950/90">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4">
                <a href="/" class="flex items-center gap-3">
                    <span class="grid size-9 place-items-center rounded-xl bg-violet-500 font-bold text-white">B</span>
                    <span class="font-semibold">Praktikum Blog</span>
                </a>
                <div class="flex items-center gap-3">
                    <span id="user-name" class="hidden text-sm text-slate-300"></span>
                    <button id="login-button" type="button" class="rounded-lg border border-white/15 px-4 py-2 text-sm hover:bg-white/5">Masuk</button>
                    <button id="register-button" type="button" class="rounded-lg bg-violet-500 px-4 py-2 text-sm font-semibold hover:bg-violet-400">Daftar</button>
                    <button id="logout-button" type="button" class="hidden rounded-lg border border-white/15 px-4 py-2 text-sm hover:bg-white/5">Keluar</button>
                    <button id="create-button" type="button" class="hidden rounded-lg bg-violet-500 px-4 py-2 text-sm font-semibold hover:bg-violet-400">Tulis Blog</button>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-5 py-10">
            <section class="mb-10 rounded-3xl border border-violet-400/20 bg-linear-to-br from-violet-500/15 to-slate-900 px-7 py-10">
                <p class="mb-3 text-sm font-semibold uppercase tracking-[0.25em] text-violet-300">Praktikum Laravel</p>
                <h1 class="max-w-2xl text-4xl font-bold tracking-tight sm:text-5xl">Bagikan cerita, catatan, dan pengetahuan.</h1>
                <p class="mt-4 max-w-xl text-slate-400">Kelola artikel melalui API yang dilindungi Laravel Passport dan otorisasi pengguna.</p>
            </section>

            <section>
                <div class="mb-5 flex items-center justify-between">
                    <h2 class="text-xl font-semibold">Artikel terbaru</h2>
                    <span id="blog-count" class="text-sm text-slate-500">Memuat...</span>
                </div>
                <div id="blog-list" class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                    <div class="h-48 animate-pulse rounded-2xl border border-white/10 bg-white/5"></div>
                    <div class="h-48 animate-pulse rounded-2xl border border-white/10 bg-white/5"></div>
                    <div class="h-48 animate-pulse rounded-2xl border border-white/10 bg-white/5"></div>
                </div>
            </section>
        </main>

        <dialog id="auth-dialog" class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl bg-slate-900 p-0 text-slate-100 backdrop:bg-black/70">
            <form id="auth-form" class="p-6">
                <div class="mb-6 flex items-center justify-between">
                    <h2 id="auth-title" class="text-xl font-semibold">Masuk</h2>
                    <button type="button" data-close-dialog class="text-slate-400 hover:text-white" aria-label="Tutup">&times;</button>
                </div>
                <div id="register-fields" class="hidden">
                    <label class="mb-5 block">
                        <span class="mb-2 block text-sm text-slate-300">Nama</span>
                        <input name="name" type="text" class="w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2.5 outline-none focus:border-violet-400">
                    </label>
                </div>
                <label class="mb-5 block">
                    <span class="mb-2 block text-sm text-slate-300">Email</span>
                    <input name="email" type="email" required class="w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2.5 outline-none focus:border-violet-400">
                </label>
                <label class="mb-5 block">
                    <span class="mb-2 block text-sm text-slate-300">Password</span>
                    <input name="password" type="password" required class="w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2.5 outline-none focus:border-violet-400">
                </label>
                <div id="confirmation-field" class="hidden">
                    <label class="mb-5 block">
                        <span class="mb-2 block text-sm text-slate-300">Konfirmasi Password</span>
                        <input name="password_confirmation" type="password" class="w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2.5 outline-none focus:border-violet-400">
                    </label>
                </div>
                <p id="auth-error" class="mb-4 hidden rounded-lg bg-red-500/10 px-3 py-2 text-sm text-red-300"></p>
                <button id="auth-submit" type="submit" class="w-full rounded-lg bg-violet-500 px-4 py-2.5 font-semibold hover:bg-violet-400">Masuk</button>
            </form>
        </dialog>

        <dialog id="blog-dialog" class="m-auto w-[calc(100%-2rem)] max-w-lg rounded-2xl bg-slate-900 p-0 text-slate-100 backdrop:bg-black/70">
            <form id="blog-form" class="p-6">
                <input id="blog-id" type="hidden">
                <div class="mb-6 flex items-center justify-between">
                    <h2 id="blog-dialog-title" class="text-xl font-semibold">Tulis Blog</h2>
                    <button type="button" data-close-blog-dialog class="text-slate-400 hover:text-white" aria-label="Tutup">&times;</button>
                </div>
                <label class="mb-5 block">
                    <span class="mb-2 block text-sm text-slate-300">Judul</span>
                    <input id="blog-title" name="title" type="text" required maxlength="255" class="w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2.5 outline-none focus:border-violet-400">
                </label>
                <label class="mb-5 block">
                    <span class="mb-2 block text-sm text-slate-300">Konten</span>
                    <textarea id="blog-content" name="content" rows="7" maxlength="10000" class="w-full resize-y rounded-lg border border-white/10 bg-slate-950 px-3 py-2.5 outline-none focus:border-violet-400"></textarea>
                </label>
                <p id="blog-error" class="mb-4 hidden rounded-lg bg-red-500/10 px-3 py-2 text-sm text-red-300"></p>
                <button type="submit" class="w-full rounded-lg bg-violet-500 px-4 py-2.5 font-semibold hover:bg-violet-400">Simpan</button>
            </form>
        </dialog>

        <div id="toast" class="fixed right-5 bottom-5 hidden max-w-sm rounded-lg bg-slate-800 px-4 py-3 text-sm shadow-xl"></div>
    </body>
</html>
