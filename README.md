# Room Booking API & Mobile App

This project contains a complete room booking system with:
- Laravel API backend
- Flutter mobile application for borrowers

## API Setup (Laravel)

1. Navigate to the api directory:
```bash
cd api
```

2. Install PHP dependencies:
```bash
composer install
```

3. Set up environment variables:
```bash
cp .env.example .env
```
Edit the `.env` file to match your database configuration.

4. Generate application key:
```bash
php artisan key:generate
```

5. Run database migrations:
```bash
php artisan migrate
```

6. Start the server:
```bash
php artisan serve
```

The API will be available at http://127.0.0.1:8000

## Mobile App Setup (Flutter)

1. Navigate to the app_pinjamruang directory:
```bash
cd app_pinjamruang
```

2. Install Flutter dependencies:
```bash
flutter pub get
```

3. Run the application:
```bash
flutter run
```

## API Endpoints

- Register: POST /api/register
- Login: POST /api/login
- Get User: GET /api/user (requires authentication)
- Rooms: GET/POST/PUT/DELETE /api/rooms (requires authentication)
- Available Rooms: GET /api/rooms/available (requires authentication)
- Bookings: GET/POST/PUT/DELETE /api/bookings (requires authentication)
- User Bookings: GET /api/bookings/user/{user} (requires authentication)
- Room Bookings: GET /api/bookings/room/{room} (requires authentication)
- Statistics: GET /api/bookings/statistics (requires authentication)

## Features

- User registration and authentication
- Room browsing and searching
- Room booking with conflict detection
- Booking management (view, cancel)
- Statistics dashboard
- Responsive UI/UX design# UKKBARU
