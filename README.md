# SiteStar.by - Web Development Studio Website

A modern, professional website for SiteStar.by web development studio built with Laravel, Vue.js, and Tailwind CSS.

## Features

- **Modern Stack**: Built with Laravel 12, Vue.js 3, and Tailwind CSS 4
- **Responsive Design**: Mobile-first responsive design that works on all devices
- **Interactive Components**: Vue.js components for enhanced user experience
- **SEO Optimized**: Semantic HTML and proper meta tags
- **Contact Form**: Functional contact form with validation
- **Portfolio Showcase**: Beautiful portfolio section to showcase projects
- **Services Page**: Detailed services information
- **About Page**: Company information and mission

## Technologies Used

- **Backend**: Laravel 12
- **Frontend**: Vue.js 3, Tailwind CSS 4
- **Build Tool**: Vite
- **Package Manager**: npm

## Installation

1. Clone the repository:
```bash
git clone <repository-url>
cd web_dev_example
```

2. Install PHP dependencies:
```bash
composer install
```

3. Install JavaScript dependencies:
```bash
npm install
```

4. Copy environment file:
```bash
cp .env.example .env
```

5. Generate application key:
```bash
php artisan key:generate
```

6. Build assets:
```bash
npm run build
```

7. Start the development server:
```bash
php artisan serve
```

For development with hot reload:
```bash
npm run dev
```

## Project Structure

```
app/
├── Http/
│   └── Controllers/
│       └── PageController.php     # Page controllers
resources/
├── js/
│   ├── app.js                      # Main JavaScript entry
│   ├── bootstrap.js               # Bootstrap file
│   └── components/
│       └── CounterWidget.vue      # Vue component example
├── css/
│   └── app.css                     # Main CSS file
└── views/
    ├── layouts/
    │   └── app.blade.php           # Main layout
    └── pages/
        ├── home.blade.php          # Homepage
        ├── about.blade.php        # About page
        ├── services.blade.php     # Services page
        ├── portfolio.blade.php    # Portfolio page
        └── contact.blade.php      # Contact page
routes/
└── web.php                         # Web routes
```

## Pages

- **Home** (`/`): Hero section, services overview, and call-to-action
- **About** (`/about`): Company information, mission, and technologies
- **Services** (`/services`): Detailed list of services offered
- **Portfolio** (`/portfolio`): Showcase of recent projects
- **Contact** (`/contact`): Contact form and information

## Development

### Running Development Server

```bash
php artisan serve
```

### Building Assets

```bash
npm run build
```

### Development with Hot Reload

```bash
npm run dev
```

## Vue.js Components

The project includes Vue.js for interactive components. Example component included:
- `CounterWidget.vue`: A simple counter component demonstrating Vue.js integration

To use Vue components in your Blade templates, mount them using the app.js initialization code.

## Tailwind CSS

The project uses Tailwind CSS 4 with custom configuration. Styles are defined in `resources/css/app.css`.

## Contact Form

The contact form includes:
- Name validation
- Email validation
- Optional phone field
- Message validation
- CSRF protection

Form submissions are handled by `PageController@submitContact`.

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Credits

Built with:
- [Laravel](https://laravel.com)
- [Vue.js](https://vuejs.org)
- [Tailwind CSS](https://tailwindcss.com)
- [Vite](https://vitejs.dev)
