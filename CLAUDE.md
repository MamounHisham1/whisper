# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

Whisper is a real-time chat application built with Laravel 12. It features user authentication, real-time messaging using Laravel broadcasting, and a clean Eloquent ORM structure.

## Development Commands

### Backend (PHP/Laravel)
- **Start development server**: `php artisan serve`
- **Run tests**: `php artisan test`
- **Run migrations**: `php artisan migrate`
- **Start Reverb server**: `php artisan reverb:start`
- **Queue worker**: `php artisan queue:work`
- **Full development mode**: `composer dev` (starts server, queue, logs, and Vite concurrently)

### Frontend (JavaScript/Vite)
- **Build assets**: `npm run build`
- **Development server**: `npm run dev`

## Architecture

### Real-time Communication
- Uses Laravel Reverb for WebSocket broadcasting
- Messages are broadcast via the `MessageSent` event on the `chat` channel
- Frontend uses Laravel Echo with Pusher.js for real-time updates

### Key Components
- **Models**: `User`, `Message` (with user relationship)
- **Controllers**: `MessageController` handles chat functionality, `RegisterController`, `LoginController`
- **Events**: `MessageSent` broadcasts messages to all users
- **Database**: SQLite with migrations for users and messages tables

### Routes
- `/` - Main chat interface (MessageController@index)
- `/messages` - POST endpoint for sending messages
- `/register`, `/login` - Authentication routes

### Frontend Setup
- Vite configuration in `vite.config.js` with Tailwind CSS
- Laravel Echo setup in `resources/js/echo.js`
- Bootstrap file in `resources/js/bootstrap.js` configures Axios and CSRF tokens

## Authentication & Broadcasting
- User authentication uses Laravel's built-in Auth system
- Messages are associated with users via `user_id` foreign key
- Broadcasting uses public `chat` channel for all users
- Events include user data via `load('user')` relationship

## Database Schema
- `users` table: Standard Laravel user structure
- `messages` table: `id`, `user_id` (foreign key), `content` (text), `timestamps`