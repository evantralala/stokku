export function t(teks, ganti = {}) {
    const kamus = window.I18N || {};
    let hasil = typeof kamus[teks] === 'string' ? kamus[teks] : teks;

    hasil = hasil.replace(/\[\[(\w+)\|([^|\]]*)\|([^\]]*)\]\]/g, (_, kunci, satu, banyak) =>
        String(ganti[kunci] ?? '').replace(/<[^>]*>/g, '').trim() === '1' ? satu : banyak);

    Object.keys(ganti)
        .sort((a, b) => b.length - a.length)
        .forEach((kunci) => {
            hasil = hasil.split(':' + kunci).join(String(ganti[kunci]));
        });

    return hasil;
}
