# Dapoer Warisan Ibu

Website katalog statis yang siap dideploy ke Vercel. Halaman menggunakan HTML, CSS, dan gambar; tidak memerlukan build command, PHP runtime, atau database.

## Struktur

- `index.html` — halaman utama.
- `assets/css/style.css` — stylesheet.
- `assets/images/` — gambar katalog dan logo.

## Deploy ke Vercel

1. Push repository ini ke GitHub, GitLab, atau Bitbucket.
2. Import repository dari dashboard Vercel.
3. Biarkan Framework Preset sebagai **Other**.
4. Kosongkan Build Command dan Output Directory, lalu deploy dari root repository.

Vercel akan menyajikan `index.html` dan folder `assets/` langsung sebagai file statis.
