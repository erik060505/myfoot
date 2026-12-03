# MYFOOT – Shoe Store Website

MYFOOT is a web-based shoe e-commerce application built using Laravel. This project provides an online shopping platform where customers can browse shoe collections, view product details, add products to their shopping cart, and proceed with checkout.

## 1. Technologies Used

- **Backend:** Laravel (PHP)
- **Frontend:** HTML, CSS, JavaScript, Blade
- **CSS Framework:** Tailwind CSS
- **Build Tool:** Vite
- **Database:** MySQL
- **Icons:** Font Awesome 6.4

## 2. Prerequisites

Before installing the project, make sure you have installed the following software:

- PHP (compatible with the Laravel version used)
- Composer
- Node.js and NPM
- MySQL Database
- Git
- XAMPP (recommended for local MySQL and PHP environment)

## 3. Installation Guide

### Step 1: Clone the Repository

Open your terminal or command prompt and run:

```bash
git clone YOUR_GITHUB_REPOSITORY_URL
```

Navigate to the project directory:

```bash
cd MYFOOT
```

### Step 2: Install PHP Dependencies

Run the following command to install Laravel dependencies:

```bash
composer install
```

### Step 3: Install Frontend Dependencies

Install the required Node.js packages:

```bash
npm install
```

### Step 4: Configure Environment File

Copy the example environment file:

```bash
cp .env.example .env
```

For Windows Command Prompt, you can use:

```cmd
copy .env.example .env
```

Generate the Laravel application key:

```bash
php artisan key:generate
```

### Step 5: Configure Database

1. Open XAMPP and start Apache and MySQL (if using XAMPP).
2. Open phpMyAdmin at `http://localhost/phpmyadmin`.
3. Create a new database named:

```text
myfoot
```

4. Open the `.env` file in your project directory.
5. Update the database configuration:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=myfoot
DB_USERNAME=root
DB_PASSWORD=
```

Note: Adjust the database username and password according to your local MySQL configuration.

### Step 6: Run Database Migrations

Create the required database tables:

```bash
php artisan migrate
```

If your project includes database seeders and you want to populate initial data, run:

```bash
php artisan db:seed
```

Alternatively, if you want to migrate and seed everything together:

```bash
php artisan migrate --seed
```

### Step 7: Create Storage Link

Run the following command to connect Laravel's public storage directory:

```bash
php artisan storage:link
```

### Step 8: Run the Application

Open two terminal windows.

**Terminal 1 – Start Laravel Server**

```bash
php artisan serve
```

**Terminal 2 – Start Vite Development Server**

```bash
npm run dev
```

### Step 9: Access the Website

Open your browser and visit:

```text
http://127.0.0.1:8000
```

MYFOOT should now be running locally on your computer.

## 4. Useful Commands

| Command | Description |
|---|---|
| `php artisan serve` | Start Laravel development server |
| `php artisan migrate` | Run database migrations |
| `php artisan migrate:fresh` | Drop and recreate all database tables |
| `php artisan db:seed` | Run database seeders |
| `npm run dev` | Start Vite development server |
| `npm run build` | Build frontend assets for production |
| `php artisan optimize:clear` | Clear Laravel cached configuration and files |

**Important:** Do not run `php artisan migrate:fresh` on a database containing important data because it will delete existing tables and their data.

## 5. Project Structure

```text
MYFOOT/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   └── Models/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
│   ├── images/
│   └── build/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
│   └── web.php
├── storage/
├── .env.example
├── composer.json
├── package.json
└── README.md
```

## 6. Notes

- Make sure your MySQL database is running before accessing the application.
- Never share your `.env` file or upload sensitive credentials to GitHub.
- Make sure all required dependencies are installed before running the application.
- If you encounter configuration issues, try running `php artisan optimize:clear`.

## 7. Author

**MYFOOT – Shoe Store Website**

Developed as a web-based e-commerce project using Laravel.

GitHub Repository: YOUR_GITHUB_REPOSITORY_URL