# Statistical Business Register (SBR) Demo

A Laravel application demonstrating a Statistical Business Register interface built with Vue 3, Inertia.js, and Tailwind CSS.

![SBR Records Interface](screenshot.png)

## Features

-   **Modern Stack**: Laravel 12 + Vue 3 + Inertia.js + TypeScript + Tailwind CSS
-   **Business Records Management**: View, filter, and search business records
-   **Interactive UI**:
    -   Filter sidebar with status and search functionality
    -   Sortable data table with pagination
    -   Detail drawer showing comprehensive business information
-   **Real-time Filtering**: Instant search and status filtering
-   **Responsive Design**: Clean, modern interface optimized for data management

## Technology Stack

-   **Backend**: Laravel 12 with Eloquent ORM
-   **Frontend**: Vue 3 with Composition API and TypeScript
-   **Styling**: Tailwind CSS
-   **Build Tool**: Vite with HMR
-   **Database**: SQLite (development) with factory-generated demo data
-   **Authentication**: Laravel Breeze

## Getting Started

### Prerequisites

-   PHP 8.2+
-   Composer
-   Node.js 20.19+ or 22.12+
-   npm or yarn

### Installation

1. Clone the repository
2. Install PHP dependencies:
    ```bash
    composer install
    ```
3. Install Node dependencies:
    ```bash
    npm install --legacy-peer-deps
    ```
4. Set up environment:
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
5. Run migrations and seed demo data:
    ```bash
    php artisan migrate:fresh --seed --seeder=RecordSeeder
    ```

### Development

Start both servers for development:

```bash
# Terminal 1: Laravel server
php artisan serve --host=127.0.0.1 --port=8080

# Terminal 2: Vite dev server
npm run dev
```

Visit `http://127.0.0.1:8080/records` to view the application.

### Production Build

```bash
npm run build
```

## Demo Data

The application includes 150 sample business records with realistic data including:

-   Business identification (OKPO, OKED codes)
-   Organization details (legal forms, ownership)
-   Contact information and addresses
-   Approval status and dates

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. This demo showcases Laravel's capabilities with modern frontend integration.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
