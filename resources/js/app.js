const api = '/api';
const tokenKey = 'praktikum_api_token';

const authDialog = document.getElementById('auth-dialog');
const authForm = document.getElementById('auth-form');
const blogDialog = document.getElementById('blog-dialog');
const blogForm = document.getElementById('blog-form');
const blogList = document.getElementById('blog-list');
const blogCount = document.getElementById('blog-count');
const toast = document.getElementById('toast');

let authMode = 'login';
let currentUser = null;

function getToken() {
    return localStorage.getItem(tokenKey);
}

function showToast(message, error = false) {
    toast.textContent = message;
    toast.classList.remove('hidden', 'bg-red-600', 'bg-slate-800');
    toast.classList.add(error ? 'bg-red-600' : 'bg-slate-800');
    window.setTimeout(() => toast.classList.add('hidden'), 3000);
}

async function apiRequest(path, options = {}) {
    const headers = {
        Accept: 'application/json',
        ...(options.body ? { 'Content-Type': 'application/json' } : {}),
        ...(getToken() ? { Authorization: `Bearer ${getToken()}` } : {}),
        ...options.headers,
    };

    const response = await fetch(`${api}${path}`, { ...options, headers });
    const data = await response.json().catch(() => ({}));

    if (! response.ok) {
        throw data;
    }

    return data;
}

function escapeHtml(value) {
    const element = document.createElement('div');
    element.textContent = value ?? '';
    return element.innerHTML;
}

function updateAuthUi() {
    const loggedIn = Boolean(currentUser);
    document.getElementById('login-button').classList.toggle('hidden', loggedIn);
    document.getElementById('register-button').classList.toggle('hidden', loggedIn);
    document.getElementById('logout-button').classList.toggle('hidden', !loggedIn);
    document.getElementById('create-button').classList.toggle('hidden', !loggedIn);
    document.getElementById('user-name').classList.toggle('hidden', !loggedIn);
    document.getElementById('user-name').textContent = loggedIn ? currentUser.name : '';
}

async function loadUser() {
    if (! getToken()) {
        currentUser = null;
        updateAuthUi();
        return;
    }

    try {
        const data = await apiRequest('/user');
        currentUser = data.user;
    } catch {
        localStorage.removeItem(tokenKey);
        currentUser = null;
    }

    updateAuthUi();
}

async function loadBlogs() {
    blogCount.textContent = 'Memuat...';

    try {
        const data = await apiRequest('/blogs');
        const blogs = data.data ?? [];
        blogCount.textContent = `${blogs.length} artikel`;

        if (! blogs.length) {
            blogList.innerHTML = '<div class="col-span-full rounded-2xl border border-white/10 p-8 text-center text-slate-500">Belum ada artikel.</div>';
            return;
        }

        blogList.innerHTML = blogs.map((blog) => {
            const canManage = currentUser && Number(blog.user_id) === Number(currentUser.id);
            return `
                <article class="flex min-h-52 flex-col rounded-2xl border border-white/10 bg-slate-900 p-6 transition hover:-translate-y-1 hover:border-violet-400/40">
                    <p class="mb-3 text-xs uppercase tracking-widest text-violet-300">${escapeHtml(blog.user?.name ?? 'Penulis')}</p>
                    <h3 class="text-lg font-semibold">${escapeHtml(blog.title)}</h3>
                    <p class="mt-3 line-clamp-4 flex-1 text-sm leading-6 text-slate-400">${escapeHtml(blog.content || 'Tidak ada isi artikel.')}</p>
                    ${canManage ? `
                        <div class="mt-5 flex gap-2">
                            <button type="button" data-edit-blog="${blog.id}" class="rounded-lg border border-white/10 px-3 py-1.5 text-sm hover:bg-white/5">Edit</button>
                            <button type="button" data-delete-blog="${blog.id}" class="rounded-lg border border-red-400/20 px-3 py-1.5 text-sm text-red-300 hover:bg-red-500/10">Hapus</button>
                        </div>
                    ` : ''}
                </article>
            `;
        }).join('');
    } catch (error) {
        blogCount.textContent = 'Gagal memuat';
        showToast(error.message ?? 'Gagal memuat artikel.', true);
    }
}

function openAuth(mode) {
    authMode = mode;
    authForm.reset();
    document.getElementById('auth-error').classList.add('hidden');
    document.getElementById('register-fields').classList.toggle('hidden', mode !== 'register');
    document.getElementById('confirmation-field').classList.toggle('hidden', mode !== 'register');
    document.getElementById('auth-title').textContent = mode === 'register' ? 'Daftar Akun' : 'Masuk';
    document.getElementById('auth-submit').textContent = mode === 'register' ? 'Daftar' : 'Masuk';
    authDialog.showModal();
}

document.getElementById('login-button').addEventListener('click', () => openAuth('login'));
document.getElementById('register-button').addEventListener('click', () => openAuth('register'));
document.querySelector('[data-close-dialog]').addEventListener('click', () => authDialog.close());
document.querySelector('[data-close-blog-dialog]').addEventListener('click', () => blogDialog.close());

authForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    const errorElement = document.getElementById('auth-error');
    errorElement.classList.add('hidden');

    const form = new FormData(authForm);
    const payload = Object.fromEntries(form.entries());

    try {
        const data = await apiRequest(authMode === 'register' ? '/register' : '/login', {
            method: 'POST',
            body: JSON.stringify(payload),
        });

        localStorage.setItem(tokenKey, data.access_token);
        currentUser = data.user;
        updateAuthUi();
        authDialog.close();
        await loadBlogs();
        showToast(authMode === 'register' ? 'Registrasi berhasil.' : 'Login berhasil.');
    } catch (error) {
        const message = error.errors
            ? Object.values(error.errors).flat()[0]
            : error.message ?? 'Operasi autentikasi gagal.';
        errorElement.textContent = message;
        errorElement.classList.remove('hidden');
    }
});

document.getElementById('logout-button').addEventListener('click', async () => {
    try {
        await apiRequest('/logout', { method: 'POST' });
    } catch {
        // Local logout still clears the browser session.
    }

    localStorage.removeItem(tokenKey);
    currentUser = null;
    updateAuthUi();
    await loadBlogs();
    showToast('Berhasil keluar.');
});

document.getElementById('create-button').addEventListener('click', () => {
    document.getElementById('blog-id').value = '';
    document.getElementById('blog-dialog-title').textContent = 'Tulis Blog';
    blogForm.reset();
    document.getElementById('blog-error').classList.add('hidden');
    blogDialog.showModal();
});

blogForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    const errorElement = document.getElementById('blog-error');
    errorElement.classList.add('hidden');

    const id = document.getElementById('blog-id').value;
    const payload = {
        title: document.getElementById('blog-title').value,
        content: document.getElementById('blog-content').value,
    };

    try {
        await apiRequest(id ? `/blogs/${id}` : '/blogs', {
            method: id ? 'PATCH' : 'POST',
            body: JSON.stringify(payload),
        });
        blogDialog.close();
        await loadBlogs();
        showToast(id ? 'Blog berhasil diperbarui.' : 'Blog berhasil dibuat.');
    } catch (error) {
        const message = error.errors
            ? Object.values(error.errors).flat()[0]
            : error.message ?? 'Gagal menyimpan blog.';
        errorElement.textContent = message;
        errorElement.classList.remove('hidden');
    }
});

blogList.addEventListener('click', async (event) => {
    const editButton = event.target.closest('[data-edit-blog]');
    const deleteButton = event.target.closest('[data-delete-blog]');

    if (editButton) {
        const id = editButton.dataset.editBlog;
        const data = await apiRequest(`/blogs/${id}`);
        document.getElementById('blog-id').value = id;
        document.getElementById('blog-dialog-title').textContent = 'Edit Blog';
        document.getElementById('blog-title').value = data.data.title;
        document.getElementById('blog-content').value = data.data.content ?? '';
        document.getElementById('blog-error').classList.add('hidden');
        blogDialog.showModal();
    }

    if (deleteButton && window.confirm('Hapus artikel ini?')) {
        try {
            await apiRequest(`/blogs/${deleteButton.dataset.deleteBlog}`, { method: 'DELETE' });
            await loadBlogs();
            showToast('Blog berhasil dihapus.');
        } catch (error) {
            showToast(error.message ?? 'Gagal menghapus blog.', true);
        }
    }
});

await loadUser();
await loadBlogs();
