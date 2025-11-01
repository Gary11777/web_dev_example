# SiteStar.by - Professional Web Development Studio Website

A modern, responsive website for SiteStar.by web development studio built with Laravel, Tailwind CSS, and modern web technologies.

## 🚀 Features

- **Modern Design**: Clean, professional design with gradient backgrounds and smooth animations
- **Fully Responsive**: Optimized for all devices (mobile, tablet, desktop)
- **Tailwind CSS v4**: Latest version with modern utility classes
- **SEO-Friendly**: Proper meta tags and semantic HTML
- **Fast Performance**: Optimized assets with Vite
- **Easy Navigation**: Intuitive menu with mobile support

## 📄 Pages

1. **Home** (`/`) - Hero section, services overview, why choose us, results, and CTA
2. **Prices** (`/prices`) - Transparent pricing packages and additional services
3. **Portfolio** (`/portfolio`) - Project showcase across various industries
4. **Contact** (`/contact`) - Contact form, contact information, and FAQ

## 🎨 Design Features

- **Color Scheme**: Blue and indigo gradients with accent colors
- **Typography**: Clean, modern fonts with proper hierarchy
- **Icons**: SVG icons for better scalability
- **Cards**: Hover effects and shadows for interactive elements
- **Mobile Menu**: Responsive navigation with hamburger menu

## 🛠️ Technology Stack

- **Backend**: Laravel 12
- **Frontend**: Blade templates
- **Styling**: Tailwind CSS v4
- **Build Tool**: Vite 7
- **PHP**: 8.2+

## 📋 Content (Translated from Russian)

The website content has been translated from the original sitestar.by website:

### Services Offered:
- Website Development (Business cards & Multi-page sites)
- SEO Optimization
- Website Support & Maintenance
- Google Advertising Campaigns
- Design Consultation
- Hosting Assistance

### Key Value Propositions:
- Lowest prices in Belarus
- On-time delivery
- 1 month free support after creation
- Modern and functional design
- Client-focused approach
- Deep business understanding

## 🚀 Getting Started

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js & NPM
- Laravel Herd (recommended) or local server

### Installation

1. Install PHP dependencies:
```bash
composer install
```

2. Install Node dependencies:
```bash
npm install
```

3. Copy environment file:
```bash
cp .env.example .env
```

4. Generate application key:
```bash
php artisan key:generate
```

5. Build assets:
```bash
npm run build
```

### Development

If using Laravel Herd, the site is automatically available at:
```
http://web-dev-example.test
```

Or run the development server manually:
```bash
composer dev
```

This will start:
- Laravel development server
- Queue worker
- Vite development server

### Building for Production

```bash
npm run build
```

## 📱 Responsive Breakpoints

- **Mobile**: < 768px
- **Tablet**: 768px - 1024px
- **Desktop**: > 1024px

## 🎯 Key Components

### Layout (`resources/views/layouts/app.blade.php`)
- Fixed navigation bar
- Mobile-responsive menu
- Footer with contact information
- Integrated Vite assets

### Pages
- **Home**: Comprehensive landing page with all key sections
- **Prices**: Three pricing tiers with feature comparison
- **Portfolio**: Project showcase with 6 example projects
- **Contact**: Contact form and detailed contact information

## 📞 Contact Information

- **Phone**: +375 29 172-58-72
- **Email**: info@sitestar.by
- **Location**: Minsk, Belarus

## 🔧 Customization

### Colors
Main colors are defined in Tailwind CSS classes:
- Primary: `blue-600`
- Secondary: `indigo-700`
- Accent: Various gradient combinations

### Content
Edit the Blade files in `resources/views/`:
- `home.blade.php`
- `prices.blade.php`
- `portfolio.blade.php`
- `contact.blade.php`
- `layouts/app.blade.php`

### Styling
Tailwind CSS configuration in `resources/css/app.css`

## 📝 Routes

All routes are defined in `routes/web.php`:
- `GET /` - Home page
- `GET /prices` - Prices page
- `GET /portfolio` - Portfolio page
- `GET /contact` - Contact page

## 🌟 Best Practices Implemented

- **Semantic HTML**: Proper use of HTML5 elements
- **Accessibility**: Alt texts, ARIA labels where needed
- **Performance**: Optimized images and lazy loading
- **SEO**: Meta descriptions, proper heading hierarchy
- **Security**: CSRF protection on forms
- **Code Quality**: Clean, maintainable code structure

## 🔄 Future Enhancements

Potential improvements:
- Add contact form backend processing
- Implement email notifications
- Add CMS for easy content management
- Integrate Google Analytics
- Add multi-language support
- Implement blog section
- Add testimonials slider
- Integrate with CRM

## 📄 License

This project is proprietary to SiteStar.by.

## 👨‍💻 Development

Developed with modern web development practices and Laravel best practices.

---

**Note**: This is a demonstration website showcasing SiteStar.by's services and portfolio. All content has been translated from Russian to English while maintaining the original message and value propositions.
