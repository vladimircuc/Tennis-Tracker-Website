# Tennis Tracker

A comprehensive web application for tracking tennis practice sessions, match results, and monitoring your progress over time. Built with Laravel, featuring a modern UI with Tailwind CSS and interactive charts.

## About the Application

Tennis Tracker is a personal tennis performance management system that helps players:

- **Track Practice Sessions**: Log your practice sessions with details like duration, focus areas, intensity, and notes
- **Record Match Results**: Keep track of all your matches, including opponent, score, surface type, location, and match notes
- **Monitor Progress**: View detailed statistics and visualizations of your performance over time
- **Access Tennis Tips**: Browse and share tennis tips organized by category and difficulty level
- **Analyze Performance**: See weekly and monthly trends with interactive charts showing practice frequency, match results, and win rates

### Key Features

- 📊 **Dashboard Analytics**: Comprehensive overview with weekly stats, overall performance metrics, and visual charts
- 🎾 **Match Tracking**: Record wins, losses, scores, opponents, and match details
- 🏃 **Practice Logging**: Track practice sessions with focus areas, duration, and intensity levels
- 💡 **Tips Library**: Public tips section with categories like Serve, Footwork, Strategy, and more
- 📈 **Progress Visualization**: 12-week practice trends and 6-month match result charts
- 👤 **User Accounts**: Secure authentication with Laravel Breeze
- 🎨 **Modern UI**: Beautiful, responsive design built with Tailwind CSS

## How It Works

The application uses a Laravel backend with Blade templates for the frontend. Key components:

- **Authentication**: Laravel Breeze handles user registration, login, and password management
- **Database**: SQLite database stores users, matches, practice sessions, and tips
- **Frontend**: Vite builds assets with Tailwind CSS for styling and Chart.js for data visualization
- **Routing**: RESTful routes for matches, practice sessions, and tips with proper authentication middleware

### Application Structure

- **Home Dashboard**: Shows weekly stats, overall performance, recent activity, and focus areas
- **Match Tracker**: Create, view, edit, and delete match records
- **Practice Log**: Manage practice session entries
- **Tips**: Browse public tips and create/manage your own (authenticated users)
- **Contact**: Static contact page

## Prerequisites

Before running the application, ensure you have the following installed:

- **PHP 8.2+** - Required for Laravel 12
- **Composer** - PHP dependency manager
- **Node.js 18+** (or 20+) - For npm and Vite
- **Herd** (preferred) or **Laravel Valet** - Local development server
  - Herd automatically serves `*.test` domains
  - If using Valet, you'll need to configure it manually

## Installation & Setup

### 1. Clone the Repository

```bash
git clone <repository-url>
cd final_project
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### 3. Environment Configuration

```bash
# Copy the environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Database Setup

The application uses SQLite by default. The database file should already exist at `database/database.sqlite`. If not, create it:

```bash
touch database/database.sqlite
```

Run migrations and seed the database:

```bash
# Run database migrations
php artisan migrate

# Seed the database with demo data
php artisan db:seed
```

This will create:
- A demo user account (see login credentials below)
- Sample practice sessions
- Sample match records
- Tennis tips

### 5. Build Frontend Assets

```bash
# For development (with hot reload)
npm run dev

# For production
npm run build
```

### 6. Start the Development Server

If using **Herd**, the application should automatically be available at `final_project.test` (or your configured domain).

If using **Laravel's built-in server**:

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## Running the Application

### Development Mode

For development with hot module reloading:

```bash
# Terminal 1: Start Laravel server
php artisan serve

# Terminal 2: Start Vite dev server
npm run dev
```

Or use the convenient composer script (runs both concurrently):

```bash
composer run dev
```

### Production Mode

```bash
# Build assets
npm run build

# Start server
php artisan serve
```

## Demo Account

A seeded demo account is available for quick testing:

- **Email**: `demo@tennistracker.test`
- **Password**: `password`

You can log in with these credentials to explore the application with pre-populated data including practice sessions, matches, and statistics.

Alternatively, you can create your own account by clicking "Register" on the login page.

## Default Login Credentials

- **Email**: `demo@tennistracker.test`
- **Password**: `password`

This account includes:
- 25 practice sessions over the last 90 days
- 15 match records over the last 120 days
- Various focus areas and statistics

## Application Routes

### Public Routes
- `/` - Home page (shows dashboard if authenticated, welcome page if not)
- `/tips` - Browse all tennis tips
- `/tips/{tip}` - View individual tip
- `/contact` - Contact page
- `/login` - Login page
- `/register` - Registration page

### Authenticated Routes
- `/matches` - List all matches
- `/matches/create` - Create new match
- `/matches/{id}` - View match details
- `/matches/{id}/edit` - Edit match
- `/practice` - List all practice sessions
- `/practice/create` - Create new practice session
- `/practice/{id}` - View practice session details
- `/practice/{id}/edit` - Edit practice session
- `/tips/create` - Create new tip (authenticated users)
- `/tips/{tip}/edit` - Edit tip (authenticated users)

## Technology Stack

- **Backend**: Laravel 12
- **Frontend**: Blade Templates, Tailwind CSS, Alpine.js
- **Build Tool**: Vite
- **Charts**: Chart.js
- **Database**: SQLite
- **Authentication**: Laravel Breeze

## Testing

Run the test suite:

```bash
php artisan test
```

Or use the composer script:

```bash
composer test
```

## Additional Notes

- The application uses SQLite for simplicity, but can be configured to use MySQL or PostgreSQL by updating the `.env` file
- All user data is isolated per account - users can only see their own matches and practice sessions
- Tips are public and can be viewed by anyone, but only authenticated users can create/edit them
- The dashboard shows statistics based on the logged-in user's data

## Support

For issues or questions, please refer to the contact page or open an issue in the repository.

---

**Built with ❤️ using Laravel**
