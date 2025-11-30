# Peanech Real Estate

[![Laravel](https://img.shields.io/badge/Laravel-12.x-red.svg)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.4+-blue.svg)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.x-orange.svg)](https://mysql.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4.x-38B2AC.svg)](https://tailwindcss.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

A modern, full-stack real estate platform built with Laravel 12.x for Cambodia's property market. Peanech connects buyers, renters, agents, and admins through a responsive web experience, operational admin tools, and optional payment integrations.

![Peanech Home Page](templates/images/HomePage.png)

## 🚀 Features

### Public Website
- **Property Discovery:** Featured properties, hot developments, location-based filters
- **Advanced Search:** Filter by type, price, bedrooms, bathrooms, area, status, and location
- **Property Details:** Image galleries, agent information, contact forms, related properties
- **Content Pages:** Real estate news, investment guides, partner agency logos

### User Portal
- **Personal Dashboard:** Favorites, saved searches, recent views, messaging
- **Profile Management:** Contact info, password, notification preferences
- **Favorites System:** Add/remove properties, grouped by type and location
- **Messaging:** Threaded conversations with agents and support

### Agent Workflow
- **Listing Management:** Create and update property details, upload images, manage status
- **Lead Handling:** Reply to inquiries, add notes, set reminders
- **Agency Branding:** Custom agency profiles, licensing information

### Admin Panel
- **Analytics Dashboard:** Traffic metrics, conversion rates, inventory KPIs
- **Content Management:** Pages, news articles, guides, partner logos, media library
- **User & Agent Management:** CRUD operations, role assignments, activity monitoring
- **Finance & Reports:** Payment tracking, reconciliation, performance reports
- **System Settings:** Branding, localization, feature toggles

### Optional Integrations
- **ABA PayWay:** Card payments, cash payments, QR code transactions
- **REST API:** JWT-based authentication for mobile applications
- **Media Library:** Async uploads, thumbnail generation, CDN support

## 🛠 Tech Stack

- **Backend:** Laravel 12.x, PHP 8.4+
- **Database:** MySQL 8.x with PDO
- **Frontend:** Blade Templates, Tailwind CSS v4, Alpine.js
- **Authentication:** Laravel Sanctum (for API), built-in Auth for web
- **Caching:** Redis/File caching for performance
- **Queues:** Laravel Queues for background jobs
- **Testing:** PHPUnit, Laravel Dusk (optional)

## 📋 Requirements

- PHP 8.4 or higher
- MySQL 8.x
- Composer
- Node.js & npm (for Tailwind CSS)
- Git

## 🚀 Installation

1. **Clone the repository:**
   ```bash
   git clone https://github.com/sisovin/laravel-peanech.com.git
   cd laravel-peanech.com
   ```

2. **Install PHP dependencies:**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies:**
   ```bash
   npm install
   ```

4. **Environment Configuration:**
   ```bash
   cp .env.example .env
   ```
   Configure your `.env` file with database credentials, app key, and other settings.

5. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```

6. **Database Setup:**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

7. **Build Assets:**
   ```bash
   npm run build
   # or for development
   npm run dev
   ```

8. **Start the Development Server:**
   ```bash
   php artisan serve
   ```

Visit `http://localhost:8000` to access the application.

## 📖 Usage

### For Users
- Browse properties on the home page
- Use advanced search and filters
- Save favorite properties
- Contact agents directly
- View real estate news and guides

### For Agents
- Register as an agent
- Create and manage property listings
- Upload property images
- Respond to user inquiries
- Manage agency information

### For Admins
- Access admin panel at `/admin`
- Manage users, agents, and properties
- Create content and news articles
- Monitor analytics and reports
- Configure system settings

## 🏗 Project Structure

```
peanech-real-estate/
├── app/
│   ├── Http/Controllers/     # Web controllers
│   ├── Models/              # Eloquent models
│   ├── Policies/            # Access control policies
│   └── Services/            # Business logic services
├── database/
│   ├── migrations/          # Database migrations
│   └── seeders/            # Database seeders
├── public/                  # Public assets
├── resources/
│   ├── views/              # Blade templates
│   │   ├── public/         # Public pages
│   │   ├── user/           # User dashboard
│   │   └── admin/          # Admin panel
│   ├── css/                # Stylesheets
│   └── js/                 # JavaScript files
├── routes/
│   ├── web.php            # Web routes
│   └── api.php            # API routes
└── tests/                 # Test files
```

## 🔒 Security

- CSRF protection on all forms
- Secure password hashing with bcrypt
- Role-based access control with Gates/Policies
- Input validation and sanitization
- HTTPS enforcement in production
- Secure session management

## 🧪 Testing

Run the test suite:

```bash
php artisan test
```

For browser testing with Laravel Dusk:

```bash
php artisan dusk
```

## 📚 API Documentation

When the optional REST API is enabled, endpoints include:

- `POST /api/v1/auth/login` - User authentication
- `GET /api/v1/properties` - List properties with filters
- `POST /api/v1/properties/{id}/favorite` - Add to favorites
- `GET /api/v1/user/dashboard` - User dashboard data

Full API documentation available at `/api/documentation` when enabled.

## 🚀 Deployment

Peanech Real Estate can be deployed to various cloud platforms. Below are detailed guides for popular options including Vercel, Heroku, Railway, and DigitalOcean.

### General Prerequisites

Before deploying, ensure:

1. **Environment Variables:** Copy `.env.example` to `.env` and configure:
   ```env
   APP_NAME=Peanech Real Estate
   APP_ENV=production
   APP_KEY=base64:your-generated-key
   APP_DEBUG=false
   APP_URL=https://yourdomain.com

   DB_CONNECTION=mysql
   DB_HOST=your-db-host
   DB_PORT=3306
   DB_DATABASE=your-db-name
   DB_USERNAME=your-db-user
   DB_PASSWORD=your-db-password

   CACHE_DRIVER=file
   QUEUE_CONNECTION=database
   SESSION_DRIVER=file

   MAIL_MAILER=smtp
   MAIL_HOST=your-smtp-host
   MAIL_PORT=587
   MAIL_USERNAME=your-email
   MAIL_PASSWORD=your-email-password
   MAIL_ENCRYPTION=tls
   MAIL_FROM_ADDRESS=noreply@yourdomain.com
   ```

2. **Generate App Key:**
   ```bash
   php artisan key:generate
   ```

3. **Optimize for Production:**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   composer install --optimize-autoloader --no-dev
   ```

4. **Build Assets:**
   ```bash
   npm run build
   ```

### Vercel Deployment

⚠️ **Note:** Vercel is primarily designed for static sites and serverless functions. Laravel deployment on Vercel requires using serverless functions and may have limitations for full application features.

1. **Install Vercel CLI:**
   ```bash
   npm install -g vercel
   ```

2. **Create `vercel.json` in project root:**
   ```json
   {
     "version": 2,
     "builds": [
       {
         "src": "api/index.php",
         "use": "@vercel/php"
       }
     ],
     "routes": [
       {
         "src": "/(.*)",
         "dest": "/api/index.php"
       }
     ],
     "env": {
       "APP_KEY": "@app_key",
       "DB_CONNECTION": "@db_connection"
     }
   }
   ```

3. **Create `api/index.php`:**
   ```php
   <?php
   require __DIR__ . '/../vendor/autoload.php';

   $app = require_once __DIR__ . '/../bootstrap/app.php';

   $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

   $response = $kernel->handle(
       $request = Illuminate\Http\Request::capture()
   );

   $response->send();

   $kernel->terminate($request, $response);
   ```

4. **Deploy:**
   ```bash
   vercel
   ```

5. **Set Environment Variables:**
   ```bash
   vercel env add APP_KEY
   vercel env add DB_CONNECTION
   # Add other required env vars
   ```

**Limitations on Vercel:**
- No persistent file storage
- Limited execution time for serverless functions
- Database connections may timeout
- Queues and scheduled tasks not supported

### Heroku Deployment

1. **Install Heroku CLI:**
   ```bash
   # Download from https://devcenter.heroku.com/articles/heroku-cli
   ```

2. **Create `Procfile` in project root:**
   ```
   web: vendor/bin/heroku-php-apache2 public/
   ```

3. **Create `composer.json` script (if not present):**
   ```json
   "scripts": {
       "post-install-cmd": [
           "php artisan migrate --force",
           "php artisan db:seed --force"
       ]
   }
   ```

4. **Initialize Git Repository:**
   ```bash
   git init
   git add .
   git commit -m "Initial commit"
   ```

5. **Create Heroku App:**
   ```bash
   heroku create your-app-name
   ```

6. **Add Buildpacks:**
   ```bash
   heroku buildpacks:add heroku/php
   heroku buildpacks:add heroku/nodejs
   ```

7. **Set Environment Variables:**
   ```bash
   heroku config:set APP_KEY=$(php artisan key:generate --show)
   heroku config:set APP_ENV=production
   heroku config:set APP_DEBUG=false
   # Set database and other env vars
   ```

8. **Deploy:**
   ```bash
   git push heroku main
   ```

9. **Run Migrations:**
   ```bash
   heroku run php artisan migrate --force
   heroku run php artisan db:seed --force
   ```

### Railway Deployment

1. **Install Railway CLI:**
   ```bash
   npm install -g @railway/cli
   ```

2. **Login to Railway:**
   ```bash
   railway login
   ```

3. **Create `railway.json` in project root:**
   ```json
   {
     "build": {
       "builder": "NIXPACKS"
     },
     "deploy": {
       "startCommand": "php artisan serve --host=0.0.0.0 --port=$PORT"
     }
   }
   ```

4. **Create `package.json` scripts (if not present):**
   ```json
   "scripts": {
       "build": "npm run build",
       "start": "php artisan serve --host=0.0.0.0 --port=8000"
   }
   ```

5. **Initialize Railway Project:**
   ```bash
   railway init
   ```

6. **Add Database:**
   ```bash
   railway add mysql
   ```

7. **Deploy:**
   ```bash
   railway up
   ```

8. **Set Environment Variables:**
   ```bash
   railway variables set APP_KEY=your-key
   railway variables set APP_ENV=production
   # Set other variables
   ```

9. **Run Migrations:**
   ```bash
   railway run php artisan migrate --force
   ```

### DigitalOcean App Platform

1. **Create App Spec (`app.yaml`):**
   ```yaml
   name: peanech-real-estate
   services:
   - name: web
     source_dir: /
     github:
       repo: your-username/peanech-real-estate
       branch: main
     run_command: php artisan serve --host=0.0.0.0 --port=$PORT
     environment_slug: php
     instance_count: 1
     instance_size_slug: basic-xxs
     envs:
     - key: APP_ENV
       value: production
     - key: APP_KEY
       type: SECRET
       value: your-app-key
     databases:
     - name: peanech-db
       engine: MYSQL
       version: "8"
       size: db-s-1vcpu-1gb
   ```

2. **Create DigitalOcean App:**
   - Go to DigitalOcean Dashboard
   - Create new App
   - Connect your GitHub repository
   - Use the app spec above

3. **Configure Environment Variables:**
   - Set all required environment variables in the App settings

4. **Deploy:**
   - Push to your main branch or trigger manual deploy

### AWS Elastic Beanstalk

1. **Install AWS CLI and EB CLI:**
   ```bash
   pip install awsebcli
   ```

2. **Initialize EB Application:**
   ```bash
   eb init
   ```

3. **Create Environment:**
   ```bash
   eb create production
   ```

4. **Configure Database:**
   - Use RDS for MySQL database
   - Update environment variables

5. **Deploy:**
   ```bash
   eb deploy
   ```

### General Deployment Checklist

- [ ] Environment variables configured
- [ ] Database migrations run
- [ ] Assets compiled (`npm run build`)
- [ ] Storage permissions set (if using file storage)
- [ ] SSL certificate configured
- [ ] Domain DNS configured
- [ ] Monitoring and logging set up
- [ ] Backup strategy implemented

### Post-Deployment Tasks

1. **Verify Application:**
   ```bash
   # Test basic functionality
   curl https://yourdomain.com
   ```

2. **Run Maintenance Commands:**
   ```bash
   php artisan storage:link  # If using public storage
   php artisan queue:work    # If using queues
   ```

3. **Set Up Monitoring:**
   - Configure error logging
   - Set up uptime monitoring
   - Configure performance monitoring

4. **Security Hardening:**
   - Ensure HTTPS is enforced
   - Configure firewall rules
   - Set up regular security updates
   - Implement rate limiting

For specific platform documentation, refer to their official guides. Choose the platform that best fits your needs based on cost, scalability requirements, and technical preferences.

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

### Development Guidelines

- Follow PSR-12 coding standards
- Write tests for new features
- Update documentation as needed
- Use meaningful commit messages

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🙏 Acknowledgments

- Laravel Framework
- Tailwind CSS
- Font Awesome Icons
- All contributors and the open-source community

## 📞 Support

For support, email support@peanech.com or join our Discord community.

---

**Peanech Real Estate** - Cambodia's #1 Property Portal