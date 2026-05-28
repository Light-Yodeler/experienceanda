#!/bin/bash
# ============================================================
# Script Setup Post-Upload Laravel ke Shared Hosting
# Jalankan via SSH setelah semua file di-upload via FTP
# ============================================================

echo "🚀 Memulai setup Laravel di server..."

# ---- KONFIGURASI (ubah sesuai hosting Anda) ----
LARAVEL_DIR="$HOME/laravel"        # Folder Laravel di server
PUBLIC_DIR="$HOME/public_html"     # Folder public hosting

# 1. Masuk ke folder Laravel
cd "$LARAVEL_DIR" || { echo "❌ Folder $LARAVEL_DIR tidak ditemukan!"; exit 1; }

# 2. Set permission yang benar
echo "📁 Setting permissions..."
find . -type f -exec chmod 644 {} \;
find . -type d -exec chmod 755 {} \;
chmod -R 775 storage bootstrap/cache

# 3. Install dependencies (jika vendor belum ada)
if [ ! -d "vendor" ]; then
    echo "📦 Menginstall Composer dependencies..."
    composer install --no-dev --optimize-autoloader --no-interaction
else
    echo "✅ Folder vendor sudah ada, skip install."
fi

# 4. Buat .env dari .env.production
if [ ! -f ".env" ]; then
    echo "⚙️  Membuat file .env..."
    cp .env.production .env
    echo "⚠️  PENTING: Edit file .env dan isi DB_DATABASE, DB_USERNAME, DB_PASSWORD!"
else
    echo "✅ File .env sudah ada."
fi

# 5. Generate APP_KEY jika belum ada
if grep -q "APP_KEY=$" .env; then
    echo "🔑 Generating APP_KEY..."
    php artisan key:generate --force
fi

# 6. Jalankan migrasi
echo "🗄️  Menjalankan migrasi database..."
php artisan migrate --force

# 7. Buat storage link
echo "🔗 Membuat storage link..."
php artisan storage:link

# 8. Cache config, routes, views
echo "⚡ Optimizing Laravel..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo ""
echo "✅ Setup selesai! Cek website Anda di browser."
echo ""
echo "📌 Langkah selanjutnya jika ada error:"
echo "   - Cek: tail -f $LARAVEL_DIR/storage/logs/laravel.log"
echo "   - Pastikan .env sudah diisi dengan benar"
