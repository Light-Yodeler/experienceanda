#!/bin/bash
# ============================================================
# Script Upload Otomatis via FTP ke Shared Hosting
# Menggunakan lftp untuk upload massal
# ============================================================

FTP_HOST="153.92.9.1"
FTP_USER="experienceanda@experienceanda.mkz.my.id"
FTP_PASS='T6$IjJap'
LOCAL_DIR="/Users/muhammad_syahid_ramadhon/Documents/web/belajar_web/laravel/login_page"

echo "=============================================="
echo " 🚀 Upload Laravel ke Hosting via FTP"
echo "=============================================="
echo ""

# Cek apakah lftp tersedia
if ! command -v lftp &> /dev/null; then
    echo "❌ lftp tidak ditemukan. Install dengan: brew install lftp"
    exit 1
fi

echo "📡 Menghubungkan ke server FTP..."

# -------------------------------------------------------
# BAGIAN 1: Upload folder public/ ke root FTP (public_html)
# -------------------------------------------------------
echo ""
echo "📁 [1/3] Mengupload folder PUBLIC ke root server..."
echo "     (ini adalah public_html hosting)"

lftp -u "$FTP_USER","$FTP_PASS" "$FTP_HOST" <<EOF_PUBLIC
set ssl:verify-certificate no
set ftp:passive-mode true
set net:timeout 30
set net:max-retries 3

# Upload isi folder public/ ke root FTP (= public_html)
lcd "$LOCAL_DIR/public"
cd /

# Upload semua file dari public/ ke root
mirror --reverse --delete --verbose \
  --exclude-glob ".DS_Store" \
  ./ /

# Timpa index.php dengan versi modifikasi
put "$LOCAL_DIR/deploy/public_html/index.php" -o /index.php

quit
EOF_PUBLIC

echo "✅ Folder public/ berhasil diupload!"

# -------------------------------------------------------
# BAGIAN 2: Buat folder /laravel dan upload sisa file
# -------------------------------------------------------
echo ""
echo "📁 [2/3] Mengupload file Laravel ke folder /laravel di server..."

lftp -u "$FTP_USER","$FTP_PASS" "$FTP_HOST" <<EOF_LARAVEL
set ssl:verify-certificate no
set ftp:passive-mode true
set net:timeout 60
set net:max-retries 3

lcd "$LOCAL_DIR"
cd /

# Buat folder laravel jika belum ada
mkdir -p laravel

# Upload folder-folder Laravel (kecuali public/, node_modules, .git, deploy)
mirror --reverse --verbose \
  --exclude-glob ".DS_Store" \
  --exclude-glob ".git" \
  --exclude-glob ".gitattributes" \
  --exclude-glob ".gitignore" \
  --exclude-glob ".env" \
  --exclude-glob ".phpunit.result.cache" \
  --exclude-glob "database_export.sql" \
  --exclude-glob "phpunit.xml" \
  --exclude "^public/" \
  --exclude "^node_modules/" \
  --exclude "^deploy/" \
  --exclude "^untitled folder/" \
  ./ /laravel/

# Upload .env.production sebagai .env
put "$LOCAL_DIR/.env.production" -o /laravel/.env

quit
EOF_LARAVEL

echo "✅ File Laravel berhasil diupload ke /laravel!"

# -------------------------------------------------------
# BAGIAN 3: Set permission storage dan bootstrap/cache
# -------------------------------------------------------
echo ""
echo "📁 [3/3] Selesai upload!"
echo ""
echo "=============================================="
echo " ✅ Upload Selesai!"
echo "=============================================="
echo ""
echo "Langkah selanjutnya (via phpMyAdmin):"
echo "1. Buka: https://phpmyadmin.markazvirtual.com"
echo "2. Login: u1659760_experienceanda / T6\$IjJap"
echo "3. Pilih/buat database: u1659760_experienceanda"
echo "4. Klik Import → pilih file: database_export.sql"
echo ""
echo "Setelah import database:"
echo "Website aktif di: https://experienceanda.mkz.my.id"
