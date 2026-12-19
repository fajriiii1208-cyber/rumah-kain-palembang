/**
 * RUMAH KAIN PALEMBANG — API CLIENT
 * Wrapper fetch bersih: CSRF token, AbortController, error Bahasa Indonesia.
 */

function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

async function request(url, { method = 'GET', body = null, signal = undefined } = {}) {
    const headers = {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
    };

    if (body !== null) {
        headers['Content-Type'] = 'application/json';
    }

    const token = getCsrfToken();

    if (token) {
        headers['X-CSRF-TOKEN'] = token;
    }

    try {
        const response = await fetch(url, {
            method,
            headers,
            credentials: 'same-origin',
            cache: 'no-store',
            body: body !== null ? JSON.stringify(body) : undefined,
            signal,
        });

        let data = null;
        const contentType = response.headers.get('content-type') || '';

        if (contentType.includes('application/json')) {
            try {
                data = await response.json();
            } catch {
                data = null;
            }
        }

        if (!response.ok) {
            if (response.status === 422) {
                const errors = data?.errors || {};
                const firstError = Object.values(errors).flat()?.[0] || data?.message
                    || 'Data yang dikirim belum lengkap atau tidak valid.';

                return {
                    ok: false,
                    status: 422,
                    message: String(firstError),
                    errors,
                };
            }

            if (response.status === 429) {
                return {
                    ok: false,
                    status: 429,
                    message: 'Terlalu banyak permintaan dalam waktu singkat. Mohon tunggu beberapa detik lalu coba lagi.',
                    errors: {},
                };
            }

            if (response.status === 419) {
                return {
                    ok: false,
                    status: 419,
                    message: 'Sesi halaman sudah kedaluwarsa. Muat ulang halaman lalu coba lagi.',
                    errors: {},
                };
            }

            if (response.status === 404) {
                return {
                    ok: false,
                    status: 404,
                    message: data?.message || 'Data yang dicari tidak ditemukan.',
                    errors: {},
                };
            }

            return {
                ok: false,
                status: response.status,
                message: data?.message || 'Terjadi kesalahan pada server. Silakan coba beberapa saat lagi.',
                errors: {},
            };
        }

        return { ok: true, status: response.status, data };
    } catch (error) {
        if (error?.name === 'AbortError') {
            throw error;
        }

        return {
            ok: false,
            status: 0,
            message: 'Koneksi terputus. Periksa jaringan internet Anda lalu coba lagi.',
            errors: {},
        };
    }
}

export function fetchCatalog() {
    return request('/api/catalog');
}

export function postQuoteAtelier(payload, { signal } = {}) {
    return request('/api/quote/atelier', { method: 'POST', body: payload, signal });
}

export function postQuoteCabinet(payload, { signal } = {}) {
    return request('/api/quote/cabinet', { method: 'POST', body: payload, signal });
}

export function postPromoCheck({ code, mode, subtotal }, { signal } = {}) {
    return request('/api/promo/check', { method: 'POST', body: { code, mode, subtotal }, signal });
}

export function postOrder(payload, { signal } = {}) {
    return request('/api/orders', { method: 'POST', body: payload, signal });
}
