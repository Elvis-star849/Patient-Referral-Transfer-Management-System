# PRTMS — Patient Referral & Transfer Management System

Hospital system for tracking **where a patient is**, **where they are going**, and **the status of that movement**.

This version is a small demo: **Patients**, **Admissions**, and **Referrals**. Ward transfers, reports, audit logs, and settings are parked.

## Setup

```bash
cd prtms
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Open [http://127.0.0.1:8000](http://127.0.0.1:8000). Password for every account: `password`

| Email | Role |
| --- | --- |
| tashinga@prtms.test | Admin (Hospital A) |
| doctor@hospital-a.test | Doctor (creates referrals) |
| referral@hospital-a.test | Referral Officer (Hospital A) |
| referral@hospital-b.test | Referral Officer (Hospital B — accepts incoming) |

Sign in as **tashinga@prtms.test** for the admin dashboard. Use the Hospital B referral officer to accept referrals sent from Hospital A.
