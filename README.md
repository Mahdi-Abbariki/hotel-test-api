# Hotel Booking API (Laravel)

hotel booking system with:
- Advanced room search + Redis caching
- Race-condition-safe booking (Cache::lock)
- 10-minute temporary room lock
- Events, audits, queued jobs

## Quick Start

```bash
git clone https://github.com/Mahdi-Abbariki/hotel-test-api
cd hotel-api
composer install
cp .env.example .env
php artisan key:generate
```

Edit .env → set DB + Redis connection

Make sure CACHE_DRIVER=redis and QUEUE_CONNECTION=redis

```bash
php artisan migrate --seed
php artisan serve
php artisan queue:work redis
```

## APIs
**API Docs:** http://localhost:8000/docs/api.json

**Try Now:** http://localhost:8000/docs/api


## Copyright

© 2025 Mahdi Abbariki — All Rights Reserved

Private project • Evaluation/Test purposes only • No copying allowed
