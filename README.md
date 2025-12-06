
<p align="center">
  <a href="https://github.com/your-username/whisper">
    <img src="https://raw.githubusercontent.com/your-username/whisper/main/public/logo.svg" alt="Whisper Logo" width="80" height="80">
  </a>
</p>

<h1 align="center">Whisper</h1>

<p align="center">
  A real-time chat application built with Laravel.
</p>

<p align="center">
  <a href="https://github.com/your-username/whisper/actions"><img src="https://github.com/your-username/whisper/workflows/build/badge.svg" alt="Build Status"></a>
  <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework.svg" alt="Latest Stable Version"></a>
  <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework.svg" alt="License"></a>
</p>

## About Whisper

Whisper is a simple yet powerful real-time chat application built with the Laravel framework. It provides a seamless and interactive chatting experience, allowing users to register, log in, and exchange messages instantly.

## Features

- **User Authentication:** Secure user registration and login system.
- **Real-time Messaging:** Instant message delivery using Laravel's broadcasting capabilities.
- **Eloquent Relationships:** Clean and maintainable database structure with Laravel's Eloquent ORM.
- **RESTful API:** A well-defined API for handling messages.
- **Blade Templating:** A simple and intuitive user interface built with Laravel's Blade templating engine.

## Technologies

- [Laravel 12](https://laravel.com)
- [Laravel Reverb](https://laravel.com/docs/11.x/reverb)
- [SQLite](https://www.sqlite.org/index.html)
- [Tailwind CSS](https://tailwindcss.com)
- [Alpine.js](https://alpinejs.dev)

## Installation

1.  **Clone the repository:**

    ```bash
    git clone https://github.com/your-username/whisper.git
    cd whisper
    ```

2.  **Install dependencies:**

    ```bash
    composer install
    npm install
    ```

3.  **Set up your environment:**

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4.  **Configure your database:**

    Create a `database.sqlite` file in the `database` directory:

    ```bash
    touch database/database.sqlite
    ```

    Then, run the database migrations:

    ```bash
    php artisan migrate
    ```

5.  **Install and configure Laravel Reverb:**

    ```bash
    php artisan install:reverb
    ```

6.  **Build assets:**

    ```bash
    npm run build
    ```

## Usage

1.  **Start the Reverb server:**

    ```bash
    php artisan reverb:start
    ```

2.  **Start the development server:**

    ```bash
    php artisan serve
    ```

3.  **Run the queue worker:**

    ```bash
    php artisan queue:work
    ```

Now, you can access the application at `http://localhost:8000`.

## Testing

To run the application's test suite, use the following command:

```bash
php artisan test
```

## Contributing

Contributions are welcome! Please feel free to submit a pull request.

1.  Fork the repository.
2.  Create a new branch (`git checkout -b feature/your-feature`).
3.  Commit your changes (`git commit -m 'Add some feature'`).
4.  Push to the branch (`git push origin feature/your-feature`).
5.  Open a pull request.

## License

Whisper is open-source software licensed under the [MIT license](https://opensource.org/licenses/MIT).
