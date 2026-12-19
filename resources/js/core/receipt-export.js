/**
 * RUMAH KAIN PALEMBANG — EKSPOR STRUK PNG (HTML5 CANVAS MURNI)
 * Menggambar nota linen resolusi tinggi lalu mengunduh sebagai nota-{order_code}.png
 */

import { barcodeBars } from './barcode.js';

const FONT_SERIF = 'Georgia, "Times New Roman", serif';
const FONT_SANS = '"Plus Jakarta Sans", "Segoe UI", Arial, sans-serif';
const FONT_MONO = '"JetBrains Mono", "Courier New", monospace';

function roundRect(ctx, x, y, w, h, r) {
    const radius = Math.min(r, w / 2, h / 2);
    ctx.beginPath();
    ctx.moveTo(x + radius, y);
    ctx.arcTo(x + w, y, x + w, y + h, radius);
    ctx.arcTo(x + w, y + h, x, y + h, radius);
    ctx.arcTo(x, y + h, x, y, radius);
    ctx.arcTo(x, y, x + w, y, radius);
    ctx.closePath();
}

function wrapText(ctx, text, maxWidth) {
    const words = String(text || '').split(/\s+/).filter(Boolean);
    const lines = [];
    let current = '';

    words.forEach((word) => {
        const candidate = current ? `${current} ${word}` : word;

        if (ctx.measureText(candidate).width > maxWidth && current) {
            lines.push(current);
            current = word;
        } else {
            current = candidate;
        }
    });

    if (current) {
        lines.push(current);
    }

    return lines.length ? lines : [''];
}

function drawDashedLine(ctx, x1, x2, y) {
    ctx.save();
    ctx.setLineDash([7, 6]);
    ctx.strokeStyle = 'rgba(91, 69, 61, 0.45)';
    ctx.lineWidth = 1.5;
    ctx.beginPath();
    ctx.moveTo(x1, y);
    ctx.lineTo(x2, y);
    ctx.stroke();
    ctx.restore();
}

export function drawReceiptCanvas(data) {
    const W = 900;
    const X = 70;
    const contentW = W - X * 2;
    const lineH = 46;

    // Hitung tinggi kanvas terlebih dahulu
    const measure = document.createElement('canvas').getContext('2d');
    measure.font = `600 23px ${FONT_SANS}`;

    const items = data.items || [];
    const itemBlocks = items.map((item) => {
        const labelLines = wrapText(measure, item.label || '', contentW - 170);
        measure.font = `15px ${FONT_SANS}`;
        const detailLines = item.detail_text ? wrapText(measure, item.detail_text, contentW - 170) : [];
        measure.font = `600 23px ${FONT_SANS}`;

        return { item, labelLines, detailLines, height: labelLines.length * 30 + detailLines.length * 22 + 16 };
    });

    const itemsHeight = itemBlocks.reduce((sum, block) => sum + Math.max(lineH, block.height), 0);
    const H = 470 + itemsHeight + 360 + (data.promo_code ? 48 : 0);
    const scale = 2;

    const canvas = document.createElement('canvas');
    canvas.width = W * scale;
    canvas.height = H * scale;
    const ctx = canvas.getContext('2d');
    ctx.scale(scale, scale);

    // Latar luar marun gelap
    const bg = ctx.createLinearGradient(0, 0, 0, H);
    bg.addColorStop(0, '#2a0712');
    bg.addColorStop(1, '#3b0816');
    ctx.fillStyle = bg;
    ctx.fillRect(0, 0, W, H);

    // Kertas linen
    const paperX = 36;
    const paperW = W - 72;
    ctx.save();
    ctx.shadowColor = 'rgba(0,0,0,0.45)';
    ctx.shadowBlur = 30;
    ctx.shadowOffsetY = 14;
    ctx.fillStyle = '#FBF7F1';
    roundRect(ctx, paperX, 46, paperW, H - 92, 14);
    ctx.fill();
    ctx.restore();

    // Aksen garis emas atas
    ctx.fillStyle = '#D4AF37';
    ctx.fillRect(X, 78, contentW, 4);

    let y = 132;

    // Header brand
    ctx.fillStyle = '#5A0F24';
    ctx.font = `700 34px ${FONT_SERIF}`;
    ctx.textAlign = 'center';
    ctx.fillText('RUMAH KAIN PALEMBANG', W / 2, y);
    y += 30;
    ctx.fillStyle = '#8b746b';
    ctx.font = `600 15px ${FONT_SANS}`;
    ctx.fillText('@rumahkain_palembang  ·  Nota Pesanan Resmi', W / 2, y);
    y += 26;

    // Badge status
    ctx.font = `700 15px ${FONT_SANS}`;
    const statusText = String(data.status_label || data.status || 'Menunggu Konfirmasi').toUpperCase();
    const statusW = ctx.measureText(statusText).width + 38;
    ctx.fillStyle = '#5A0F24';
    roundRect(ctx, W / 2 - statusW / 2, y, statusW, 34, 17);
    ctx.fill();
    ctx.fillStyle = '#F3DF9F';
    ctx.fillText(statusText, W / 2, y + 22);
    y += 56;

    drawDashedLine(ctx, X, W - X, y);
    y += 36;

    // Info kode & tanggal
    ctx.textAlign = 'left';
    ctx.fillStyle = '#8b746b';
    ctx.font = `600 13px ${FONT_SANS}`;
    ctx.fillText('KODE PESANAN', X, y);
    ctx.fillText('TANGGAL (WIB)', W / 2 + 10, y);
    y += 26;
    ctx.fillStyle = '#2b1b16';
    ctx.font = `700 24px ${FONT_MONO}`;
    ctx.fillText(data.order_code || '-', X, y);
    ctx.font = `600 19px ${FONT_MONO}`;
    ctx.fillText(data.created_at || '-', W / 2 + 10, y);
    y += 40;

    // Data pelanggan
    ctx.fillStyle = '#8b746b';
    ctx.font = `600 13px ${FONT_SANS}`;
    ctx.fillText('PEMESAN', X, y);
    ctx.fillText('PENGIRIMAN', W / 2 + 10, y);
    y += 26;
    ctx.fillStyle = '#2b1b16';
    ctx.font = `700 19px ${FONT_SANS}`;
    ctx.fillText(data.customer_name || '-', X, y);
    ctx.font = `500 16px ${FONT_SANS}`;
    ctx.fillText(data.customer_phone || '-', X, y + 24);
    ctx.font = `700 18px ${FONT_SANS}`;
    ctx.fillText(data.method_label || '-', W / 2 + 10, y);
    ctx.font = `500 15px ${FONT_SANS}`;
    const addrLines = wrapText(ctx, data.address || '-', W / 2 - X - 10);
    addrLines.slice(0, 2).forEach((line, index) => {
        ctx.fillText(line, W / 2 + 10, y + 24 + index * 21);
    });
    y += 78;

    if (data.mode === 'cabinet' || data.mode_label) {
        ctx.fillStyle = '#8b746b';
        ctx.font = `600 13px ${FONT_SANS}`;
        ctx.fillText(`MODE: ${String(data.mode_label || '').toUpperCase()}`, X, y);
        y += 20;
    }

    y += 8;
    drawDashedLine(ctx, X, W - X, y);
    y += 34;

    // Daftar item
    itemBlocks.forEach(({ item, labelLines, detailLines }) => {
        const qty = Number(item.quantity || 1);
        ctx.textAlign = 'left';
        ctx.fillStyle = '#2b1b16';
        ctx.font = `600 23px ${FONT_SANS}`;
        const startY = y;

        labelLines.forEach((line, index) => {
            ctx.fillText(line, X, startY + index * 28);
        });

        let detailY = startY + labelLines.length * 28;
        ctx.fillStyle = '#8b746b';
        ctx.font = `15px ${FONT_SANS}`;
        detailLines.forEach((line) => {
            ctx.fillText(line, X, detailY);
            detailY += 21;
        });

        ctx.textAlign = 'right';
        ctx.fillStyle = '#5A0F24';
        ctx.font = `700 22px ${FONT_MONO}`;
        const amountText = item.line_total > 0
            ? `${qty > 1 ? `${qty}x  ` : ''}${item.formatted_line_total || ''}`
            : (item.formatted_line_total || 'Termasuk');
        ctx.fillText(amountText, W - X, startY);
        y += Math.max(lineH, labelLines.length * 30 + detailLines.length * 22 + 16);
    });

    y += 6;
    drawDashedLine(ctx, X, W - X, y);
    y += 36;

    // Ringkasan
    const summaryRows = [
        ['Total Kain', data.total_meters || '0,00 m'],
        ['Subtotal', data.subtotal_formatted || 'Rp0'],
    ];

    if (Number(data.package_discount || 0) > 0) {
        summaryRows.push(['Diskon Paket', `- ${data.package_discount_formatted || ''}`]);
    }

    if (Number(data.bundle_savings || 0) > 0) {
        summaryRows.push(['Hemat Paket', `- ${data.bundle_savings_formatted || ''}`]);
    }

    if (data.promo_code && Number(data.discount_amount || 0) > 0) {
        summaryRows.push([`Promo ${data.promo_code}`, `- ${data.discount_amount_formatted || ''}`]);
    }

    if (Number(data.packaging_fee || 0) > 0) {
        summaryRows.push(['Biaya Kemasan', data.packaging_fee_formatted || '']);
    }

    summaryRows.push(['Estimasi Ongkir', data.shipping_estimate_formatted || 'Rp0']);

    ctx.font = `500 18px ${FONT_SANS}`;
    summaryRows.forEach(([label, value]) => {
        ctx.textAlign = 'left';
        ctx.fillStyle = '#5b453d';
        ctx.fillText(label, X, y);
        ctx.textAlign = 'right';
        ctx.fillStyle = '#2b1b16';
        ctx.font = `600 19px ${FONT_MONO}`;
        ctx.fillText(value, W - X, y);
        ctx.font = `500 18px ${FONT_SANS}`;
        y += 32;
    });

    y += 10;
    drawDashedLine(ctx, X, W - X, y);
    y += 44;

    ctx.textAlign = 'left';
    ctx.fillStyle = '#5A0F24';
    ctx.font = `700 22px ${FONT_SANS}`;
    ctx.fillText('TOTAL ESTIMASI', X, y + 6);
    ctx.textAlign = 'right';
    ctx.font = `700 38px ${FONT_MONO}`;
    ctx.fillText(data.grand_total_formatted || 'Rp0', W - X, y + 10);
    y += 58;

    // Barcode
    const code = String(data.order_code || 'RKP-AT-000000');
    const bars = barcodeBars(code);
    const bcX = X + 60;
    const bcW = contentW - 120;
    const bcY = y;
    ctx.fillStyle = '#2b1b16';
    bars.forEach((bar) => {
        const px = bcX + (bar.x / 220) * bcW;
        const pw = (bar.w / 220) * bcW;
        ctx.fillRect(px, bcY, Math.max(1.4, pw), 72);
    });
    y += 100;
    ctx.textAlign = 'center';
    ctx.fillStyle = '#5A0F24';
    ctx.font = `700 20px ${FONT_MONO}`;
    ctx.fillText(code, W / 2, y);
    y += 34;

    ctx.fillStyle = '#8b746b';
    ctx.font = `500 14px ${FONT_SANS}`;
    ctx.fillText('Terima kasih telah merancang wastra bersama Rumah Kain Palembang.', W / 2, y);
    y += 22;
    ctx.fillText('Simpan nota digital ini dan konfirmasi pesanan melalui WhatsApp butik.', W / 2, y);

    return canvas;
}

export function downloadReceiptPng(data) {
    const canvas = drawReceiptCanvas(data);
    const code = String(data.order_code || 'RKP').replace(/[^A-Za-z0-9\-]/g, '');
    const filename = `nota-${code}.png`;

    const triggerDownload = (url) => {
        const link = document.createElement('a');
        link.href = url;
        link.download = filename;
        document.body.appendChild(link);
        link.click();
        link.remove();
    };

    if (canvas.toBlob) {
        canvas.toBlob((blob) => {
            if (!blob) {
                triggerDownload(canvas.toDataURL('image/png'));

                return;
            }

            const url = URL.createObjectURL(blob);
            triggerDownload(url);
            setTimeout(() => URL.revokeObjectURL(url), 4000);
        }, 'image/png');
    } else {
        triggerDownload(canvas.toDataURL('image/png'));
    }
}

export function initReceiptExport() {
    const button = document.querySelector('[data-export-receipt]');

    if (!button) {
        return;
    }

    button.addEventListener('click', () => {
        const dataEl = document.getElementById('rk-receipt-data');

        if (!dataEl) {
            return;
        }

        try {
            const data = JSON.parse(dataEl.textContent || '{}');
            const originalLabel = button.innerHTML;
            button.disabled = true;
            button.innerHTML = 'Menyiapkan PNG...';

            setTimeout(() => {
                try {
                    downloadReceiptPng(data);
                } finally {
                    button.disabled = false;
                    button.innerHTML = originalLabel;
                }
            }, 60);
        } catch {
            window.alert('Data nota tidak dapat dibaca untuk ekspor PNG.');
        }
    });
}
