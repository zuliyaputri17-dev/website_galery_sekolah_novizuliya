import Alpine from 'alpinejs';

const THEME_KEY = 'dwiguna-theme';
const LIKES_KEY = 'dwiguna_likes';
const COMMENTS_KEY = 'dwiguna_comments';
const NAME_KEY = 'dwiguna_name';
const VISITOR_KEY = 'dwiguna_visitor';

function readList(key) {
    try {
        const value = JSON.parse(localStorage.getItem(key) ?? '[]');

        return Array.isArray(value) ? value.map(Number) : [];
    } catch {
        return [];
    }
}

function writeList(key, values) {
    try {
        localStorage.setItem(key, JSON.stringify([...new Set(values.map(Number))]));
    } catch {
        // Storage might be unavailable (private mode); the backend still enforces limits.
    }
}

function getVisitorToken() {
    try {
        let token = localStorage.getItem(VISITOR_KEY);

        if (!token || !/^[A-Za-z0-9_-]{16,64}$/.test(token)) {
            token =
                typeof crypto !== 'undefined' && typeof crypto.randomUUID === 'function'
                    ? crypto.randomUUID()
                    : `v-${Date.now().toString(36)}-${Math.random().toString(36).slice(2, 12)}`;

            localStorage.setItem(VISITOR_KEY, token);
        }

        return token;
    } catch {
        return null;
    }
}

function applyTheme(theme) {
    document.documentElement.classList.toggle('dark', theme === 'dark');

    try {
        localStorage.setItem(THEME_KEY, theme);
    } catch {
        // Ignore storage errors.
    }
}

window.toggleDwigunaTheme = () => {
    applyTheme(document.documentElement.classList.contains('dark') ? 'light' : 'dark');
};

window.addEventListener('storage', (event) => {
    if (event.key === THEME_KEY && event.newValue) {
        document.documentElement.classList.toggle('dark', event.newValue === 'dark');
    }
});

document.addEventListener('alpine:init', () => {
    Alpine.data('galleryPage', (photos) => ({
        photos,
        activeId: null,
        counts: Object.fromEntries(photos.map((photo) => [photo.id, photo.likes_count])),
        commentCounts: Object.fromEntries(photos.map((photo) => [photo.id, photo.comments_count])),
        liked: readList(LIKES_KEY),
        commented: readList(COMMENTS_KEY),
        likingId: null,
        submitting: false,
        name: (() => {
            try {
                return localStorage.getItem(NAME_KEY) ?? '';
            } catch {
                return '';
            }
        })(),
        body: '',
        formError: '',
        formSuccess: '',
        flash: '',
        flashType: 'success',

        get activePhoto() {
            return this.photos.find((photo) => photo.id === this.activeId) ?? null;
        },

        isLiked(id) {
            return this.liked.includes(id);
        },

        hasCommented(id) {
            return this.commented.includes(id);
        },

        markLiked(id) {
            this.liked = [...this.liked, id];
            writeList(LIKES_KEY, this.liked);
        },

        markCommented(id) {
            this.commented = [...this.commented, id];
            writeList(COMMENTS_KEY, this.commented);
        },

        notify(message, type = 'success') {
            this.flash = message;
            this.flashType = type;

            window.clearTimeout(this.flashTimer);
            this.flashTimer = window.setTimeout(() => {
                this.flash = '';
            }, 3200);
        },

        headers() {
            const token = getVisitorToken();

            return {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                ...(token ? { 'X-Visitor-Token': token } : {}),
            };
        },

        async likePhoto(id) {
            if (this.likingId === id || this.isLiked(id)) {
                return;
            }

            this.likingId = id;

            try {
                const response = await fetch(`/photos/${id}/like`, {
                    method: 'POST',
                    headers: this.headers(),
                    body: JSON.stringify({}),
                });
                const data = await response.json();

                if (response.ok || response.status === 409) {
                    this.counts[id] = data.likes_count ?? this.counts[id];
                    this.markLiked(id);
                    this.notify(data.message ?? 'Terima kasih atas dukunganmu!');
                } else {
                    this.notify(data.message ?? 'Gagal menyukai foto. Silakan coba lagi.', 'error');
                }
            } catch {
                this.notify('Koneksi bermasalah. Silakan coba lagi.', 'error');
            } finally {
                this.likingId = null;
            }
        },

        openPhoto(id) {
            this.activeId = id;
            this.body = '';
            this.formError = '';
            this.formSuccess = '';

            document.documentElement.classList.add('overflow-hidden');
        },

        closePhoto() {
            this.activeId = null;
            document.documentElement.classList.remove('overflow-hidden');
        },

        async submitComment() {
            const photo = this.activePhoto;

            if (!photo || this.submitting || this.hasCommented(photo.id)) {
                return;
            }

            this.submitting = true;
            this.formError = '';

            try {
                const response = await fetch(`/photos/${photo.id}/comments`, {
                    method: 'POST',
                    headers: this.headers(),
                    body: JSON.stringify({ name: this.name, body: this.body }),
                });
                const data = await response.json();

                if (response.ok) {
                    photo.comments.unshift(data.comment);
                    this.commentCounts[photo.id] = data.comments_count ?? this.commentCounts[photo.id] + 1;
                    this.markCommented(photo.id);
                    this.body = '';
                    this.formSuccess = data.message;

                    try {
                        localStorage.setItem(NAME_KEY, this.name);
                    } catch {
                        // Ignore storage errors.
                    }

                    this.notify(data.message);
                } else if (response.status === 409) {
                    this.markCommented(photo.id);
                    this.formSuccess = data.message;
                } else if (response.status === 422) {
                    const errors = data.errors ?? {};
                    this.formError = Object.values(errors).flat()[0] ?? data.message ?? 'Periksa kembali isianmu.';
                } else {
                    this.formError = data.message ?? 'Komentar gagal dikirim. Silakan coba lagi.';
                }
            } catch {
                this.formError = 'Koneksi bermasalah. Silakan coba lagi.';
            } finally {
                this.submitting = false;
            }
        },
    }));
});

window.Alpine = Alpine;
Alpine.start();
