# Technical Test 🚗 Vehicle Booking System

Aplikasi **Vehicle Booking System** adalah sistem berbasis web yang digunakan untuk melakukan pemesanan kendaraan operasional perusahaan dengan alur **pengajuan → persetujuan (approval) → manajemen kendaraan**.


## 🛠️ Teknologi yang Digunakan
| Laravel 10 | PHP 8.2.12     | MySQL | TailwindCSS |
| :-------- | :------- | :------------------------- |  :------------------------- |
| <img src="https://avatars.githubusercontent.com/u/958072?s=200&v=4" width="150"> | <img src="https://avatars.githubusercontent.com/u/25158?s=200&v=4" width="150"> | <img src="https://avatars.githubusercontent.com/u/2452804?s=200&v=4" width="150"> | <img src="https://avatars.githubusercontent.com/u/67109815?s=200&v=4" width="150">



## 📄 Partial Screenshots 
### 1. `Admin` Dashboard
![App Screenshot](https://github.com/dinaaalyh/vehicle-booking-management/blob/main/public/admin/dashboard.png?raw=true)

### 2. `Admin` Dashboard Pemesanan
![App Screenshot](https://github.com/dinaaalyh/vehicle-booking-management/blob/main/public/admin/pemesanan.png?raw=true)

### 3. `Admin` Dashboard Form
![App Screenshot](https://github.com/dinaaalyh/vehicle-booking-management/blob/main/public/admin/form-input.png?raw=true)

### 4. `Admin` Dashboard Responsive
![App Screenshot](https://github.com/dinaaalyh/vehicle-booking-management/blob/main/public/admin/responsive-dashboard.png?raw=true)

### 5. `Approver` Dashboard
![App Screenshot](https://github.com/dinaaalyh/vehicle-booking-management/blob/main/public/approver/approval-page.png?raw=true)



## 🗳 Installation 

Clone Repository

```bash
git clone https://github.com/dinaaalyh/vehicle-booking-management.git
```

Install dependencies

```bash
composer i
```
```bash
npm i
```

Copy File Environment

```bash
cp .env.example .env
```

Konfigurasi Database (.env)

```bash
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=<nama_database>
DB_USERNAME=<username>
DB_PASSWORD=<password jika ada>
```

Generate App Key

```bash
php artisan key:generate
```

Migrasi & Seeder

```bash
php artisan migrate:fresh --seed
```

Jalankan Server

```bash
php artisan serve
```



## 🔑 Akun Autentikasi

### 1. Admin


| username | password  |
| :-------- | :------- |
| `admin` | `admin` |

### 2. Approver


| username | password  |
| :-------- | :------- |
| `approver2` | `approver` |
| `approver3` | `approver` |
| `approver4` | `approver` |
| `approver5` | `approver` |
| `approver6` | `approver` |
| `approver7` | `approver` |
| `approver8` | `approver` |
| `approver9` | `approver` |



## 🤹🏻‍♂️ ERD 
### Relational
![App Screenshot](https://github.com/dinaaalyh/vehicle-booking-management/blob/main/public/images/ERD.drawio.png?raw=true)
