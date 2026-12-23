<div align="center">

# `php-booking-scheduler-api` — Service Booking Scheduler API (Laravel 11)

**UTC `BookingSlot` Value Object · Double-Booking Prevention (`lockForUpdate`) · Transactional PostgreSQL Migration**

[![CI](https://img.shields.io/badge/CI-GitHub%20Actions-2088FF?style=flat-square&logo=githubactions&logoColor=white)](./.github/workflows/ci.yml)
[![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com/)

</div>

---

## 🇺🇸 English
Laravel 11 scheduling API preventing double-booking with immutable UTC `BookingSlot` value objects and transactional `lockForUpdate()` overlap checks (returning HTTP `409` on conflict).

## 🇵🇹/🇧🇷 Português
API de agendamento em Laravel 11 que previne *double-booking* com Value Object `BookingSlot` em UTC e checagem transacional com `lockForUpdate()` (retornando HTTP `409` em conflito).
