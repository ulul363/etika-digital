# Etika Digital

## Cara Install dan Jalankan Aplikasi
```bash
git clone https://github.com/username/etika-digital.git
composer install
cd etika-digital
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
