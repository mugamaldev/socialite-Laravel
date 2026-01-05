# Laravel Socialite – GitHub Login (Local Development)

A small Laravel demo project that demonstrates how to implement **GitHub authentication using Laravel Socialite** on a local development environment.

This project focuses on understanding and practicing the **OAuth authentication flow** using GitHub, including redirect, callback handling, and user data retrieval.

---

## 📌 About The Project

This project allows users to log in using their **GitHub account** through Laravel Socialite while running the application on a **local server (localhost / 127.0.0.1)**.

It is designed as a **learning and demonstration project** to showcase:
- How Laravel Socialite works
- How OAuth authentication flow operates
- How to configure GitHub OAuth for local development

---

## 🚀 Features

- GitHub OAuth login using Laravel Socialite
- Works on local development environment
- Clean and minimal authentication flow
- Easy to extend for other OAuth providers
- Laravel 11 compatible

---

## 🛠 Requirements

- PHP 8.1+
- Composer
- Laravel 11+
- Local server (XAMPP, Laravel Herd, Valet, etc.)
- GitHub account

---

## ⚙️ Installation & Local Setup

### 1️⃣ Clone the repository
```bash
git clone https://github.com/mugamaldev/socialite-Laravel.git
cd socialite-Laravel
composer install
cp .env.example .env
php artisan key:generate
http://127.0.0.1:8000/login
Don't Forget to change .env CREDS at the end of file