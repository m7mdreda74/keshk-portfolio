<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PersonalInfo;
use App\Models\Skill;
use App\Models\Service;
use App\Models\Stat;
use App\Models\Project;
use App\Models\ResumeItem;
use App\Models\Testimonial;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Truncate tables first to ensure no duplicates and fresh data
        PersonalInfo::truncate();
        Skill::truncate();
        Service::truncate();
        Stat::truncate();
        Project::truncate();
        ResumeItem::truncate();
        Testimonial::truncate();

        // 1. Personal Info
        PersonalInfo::create([
            'name'          => 'Mohamed Reda Keshk',
            'profile'       => 'Full-Stack Developer',
            'email'         => 'm7mdreda74@gmail.com',
            'phone'         => '+201099670724',
            'bio'           => "Full-Stack Developer experienced in building web applications with Vue.js on the frontend and Laravel 13 on the backend. Delivered SaaS, ERP, e-commerce, real-estate, education, dawah, sales-CRM, and content platforms, connecting responsive interfaces to secure REST APIs and relational databases. Comfortable with multi-tenant architecture, role-based access control, real-time features, testing, and production workflows.",
            'profile_image' => 'assets/img/profile-suit.svg',
            'hero_image'    => 'assets/img/hero-img.png',
            'resume_link'   => 'https://drive.google.com/file/d/1cx9mcpk2_F80zQqhPfEO1uG1dJ9wIWdC/view?usp=sharing',
            'linkedin'      => 'https://www.linkedin.com/in/m0hamed-keshk',
            'github'        => 'https://github.com/m7mdreda74',
            'whatsapp'      => 'http://wa.me/201099670724',
            'telegram'      => 'http://t.me/m7md_reda74',
            'facebook'      => 'https://www.facebook.com/share/1JNP9vrxzq/',
            'instagram'     => 'https://www.instagram.com/m7md_reda74',
            'copyright'     => '© 2026 Mohamed Reda Keshk. All Rights Reserved.',
        ]);

        // 2. Skills — from updated CV
        Skill::create(['name' => 'Laravel 13 & PHP',            'percentage' => 95]);
        Skill::create(['name' => 'Vue.js 3 & Inertia.js',    'percentage' => 95]);
        Skill::create(['name' => 'RESTful APIs & Sanctum',   'percentage' => 95]);
        Skill::create(['name' => 'MySQL & Relational DB',    'percentage' => 90]);
        Skill::create(['name' => 'Multi-Tenant Architecture','percentage' => 90]);
        Skill::create(['name' => 'Filament PHP & RBAC',      'percentage' => 90]);
        Skill::create(['name' => 'JavaScript & TypeScript',  'percentage' => 90]);
        Skill::create(['name' => 'Tailwind CSS & Next.js',   'percentage' => 85]);
        Skill::create(['name' => 'Git & GitHub Actions',     'percentage' => 90]);
        Skill::create(['name' => 'WebSockets & Real-Time',   'percentage' => 85]);
        Skill::create(['name' => 'PostgreSQL & Optimization','percentage' => 85]);
        Skill::create(['name' => 'Testing & PHPUnit',        'percentage' => 85]);

        // 3. Services — derived from proven project work in CV
        Service::create([
            'title'       => 'Full-Stack Web Development',
            'description' => 'Building modern, high-performance web applications with responsive Vue.js 3 / Inertia.js interfaces connected to robust Laravel backends.',
            'icon'        => 'bi bi-globe',
        ]);
        Service::create([
            'title'       => 'Multi-Tenant SaaS Platforms',
            'description' => 'Architecting scalable cloud SaaS platforms with database-per-tenant isolation, automated onboarding, subdomain routing, and billing gateways.',
            'icon'        => 'bi bi-server',
        ]);
        Service::create([
            'title'       => 'Retail & Supermarket ERP Systems',
            'description' => 'Engineering comprehensive ERP solutions with high-speed POS terminals, barcode scanning, cashier shifts, double-entry accounting, and WhatsApp reports.',
            'icon'        => 'bi bi-shop',
        ]);
        Service::create([
            'title'       => 'RESTful API & Integration',
            'description' => 'Designing secure, versioned RESTful APIs with Laravel Sanctum, idempotent transactions, payment gateways, and third-party webhook integrations.',
            'icon'        => 'bi bi-code-slash',
        ]);
        Service::create([
            'title'       => 'Admin Dashboards & RBAC CMS',
            'description' => 'Building rich administrative portals with Filament PHP, dynamic page builders, Spatie RBAC permission matrices, and interactive business analytics.',
            'icon'        => 'bi bi-layout-text-sidebar-reverse',
        ]);
        Service::create([
            'title'       => 'Database Design & Optimization',
            'description' => 'Designing normalized relational schemas (MySQL, PostgreSQL), advanced query optimization, indexing strategies, and caching for peak performance.',
            'icon'        => 'bi bi-diagram-3',
        ]);

        // 4. Stats
        Stat::create(['label' => 'Projects Delivered',   'count' => 19]);
        Stat::create(['label' => 'SaaS & ERP Platforms', 'count' => 5]);
        Stat::create(['label' => 'GitHub Repositories',  'count' => 25]);
        Stat::create(['label' => 'Months of Experience', 'count' => 24]);

        // 5. Projects — All 17 projects from the updated CV
        Project::create([
            'title'        => 'Melton Cloud Multi-Tenant SaaS Platform',
            'category'     => 'saas',
            'description'  => '(Aug 2026 – Nov 2026) Architected a multi-tenant cloud SaaS platform with automated merchant onboarding, dynamic subdomain routing, tiered subscriptions, feature quotas, and billing gateways. Built a centralized SuperAdmin platform for tenant verification and approvals, cross-domain one-time-token support impersonation, audit logging, and tenant database/storage isolation.',
            'image'        => 'assets/img/portfolio/restaurant.png',
            'details_link' => 'https://saas.meltoneg.com',
        ]);

        Project::create([
            'title'        => 'Melton Supermarket & Retail ERP',
            'category'     => 'erp',
            'description'  => '(Aug 2026 – Nov 2026) Engineered a full-featured retail and supermarket ERP with a high-speed POS terminal, weighted-scale barcode checkout, hold/recall cart management, cashier shifts, cash reconciliation, and direct thermal printing. Implemented multi-branch inventory, double-entry general ledger, fixed-asset depreciation, cost centers, cheque and vault transfers, Shopify/Bosta webhooks, and automated end-of-day WhatsApp financial reports.',
            'image'        => 'assets/img/portfolio/servello.png',
            'details_link' => 'https://meltoneg.com',
        ]);

        Project::create([
            'title'        => 'The Vision Network MLM & Affiliate Platform',
            'category'     => 'web',
            'description'  => '(Aug 2026 – Sep 2026) Architected and developed a multi-tier network marketing (MLM) and affiliate commissions platform featuring binary/level tree genealogy, plan subscriptions, and automated BV/points rewards distribution. Engineered dynamic commission engines with automated placement algorithms, double-entry wallet ledgers, fraud-resilient point transfers, multi-gateway deposits (Stripe, PayPal, Crypto), automated withdrawals, localized Arabic/English responsive portals, and idempotent transaction locking.',
            'image'        => 'assets/img/portfolio/blog.png',
            'details_link' => 'https://thevision-network.com',
        ]);

        Project::create([
            'title'        => 'Aqar Online Real Estate Platform',
            'category'     => 'web',
            'description'  => '(May 2026 – Oct 2026) Built a bilingual property marketplace and role-based dashboards for buyers, owners, brokers, companies, and admins. Integrated Sanctum, Paymob, maps, signed media, inquiries, messaging, notifications, and responsive RTL interfaces.',
            'image'        => 'assets/img/portfolio/grand-travel.png',
            'details_link' => 'https://aqaratonline.net',
        ]);

        Project::create([
            'title'        => 'Barka Global ERP & REST API',
            'category'     => 'erp',
            'description'  => '(Jun 2026 – Dec 2026) Delivered sales, purchasing, inventory, treasury, expenses, settlements, cheque tracking, and financial reporting modules. Secured APIs with token authentication, granular RBAC, idempotency, audit logs, notifications, and QR invoices.',
            'image'        => 'assets/img/portfolio/servello.png',
            'details_link' => 'https://barkaglobal.com',
        ]);

        Project::create([
            'title'        => 'Primo Studio Streaming Platform',
            'category'     => 'api',
            'description'  => '(May 2026 – Oct 2026) Built Laravel/Vue admin and reseller dashboards for managing movies, series, live matches, and other video content. Developed mobile APIs for browsing, search, filtering, playback, secure CRUD, and media metadata.',
            'image'        => 'assets/img/portfolio/glovy.jpg',
            'details_link' => 'https://iptvdemo.needbots.com/',
        ]);

        Project::create([
            'title'        => 'Elmenus SaaS Platform',
            'category'     => 'saas',
            'description'  => '(Apr 2026 – Jul 2026) Built a restaurant management SaaS using database-per-tenant architecture with automated provisioning, migrations, and subdomain setup. Implemented hierarchical RBAC and order, menu, reservation, inventory, and low-stock modules.',
            'image'        => 'assets/img/portfolio/restaurant.png',
            'details_link' => 'https://elmenus.net/',
        ]);

        Project::create([
            'title'        => 'Mashi Real Estate Platform',
            'category'     => 'api',
            'description'  => '(May 2026 – Oct 2026) Delivered web and Android property experiences with listings, search, bookings, favorites, and Arabic/English support. Built shared APIs with Sanctum, OTP, RBAC, FCM, maintenance requests, uploads, ratings, and caching.',
            'image'        => 'assets/img/portfolio/grand-travel.png',
            'details_link' => 'https://mashimarketing.com/',
        ]);

        Project::create([
            'title'        => 'Elwazer Tours Platform',
            'category'     => 'web',
            'description'  => '(Jun 2026 – Jul 2026) Built a tourism and property management SPA with role-based dashboards and automated booking workflows. Added WhatsApp reminders, OTP verification, caching, 25+ automated tests, and GitHub Actions checks.',
            'image'        => 'assets/img/portfolio/elwazer.png',
            'details_link' => 'https://elwazer.com/',
        ]);

        Project::create([
            'title'        => 'Serv5 Company Website',
            'category'     => 'web',
            'description'  => '(Mar 2026 – Oct 2026) Designed & developed scalable RESTful APIs (v1) with Laravel Sanctum authentication. Built a feature-rich admin panel via Filament PHP with a custom Page Builder for dynamic page creation, and engineered a dynamic services and pricing plan engine.',
            'image'        => 'assets/img/portfolio/serv5.png',
            'details_link' => 'https://serv5.com.eg/',
        ]);

        Project::create([
            'title'        => 'Grand Travel — Luxury Travel Platform',
            'category'     => 'web',
            'description'  => '(Jun 2024 – Sep 2024) Luxury travel platform featuring an admin dashboard for managing tour packages, destinations, and bookings across 10+ countries. Implemented MySQL relational structure supporting multi-currency (USD, EUR, JPY) and backend logic for specialized tours.',
            'image'        => 'assets/img/portfolio/grand-travel.png',
            'details_link' => 'https://grandtravel1.com/',
        ]);

        Project::create([
            'title'        => 'Glovy — Parkinson\'s Aid Platform',
            'category'     => 'api',
            'description'  => '(Aug 2023 – Jul 2024) A platform helping Parkinson\'s patients, integrating a mobile app, ML-based disease diagnosis models, and real-time Firebase sensor readings via a Laravel REST backend.',
            'image'        => 'assets/img/portfolio/glovy.jpg',
            'details_link' => 'https://github.com/m7mdreda74/Glovy-API',
        ]);

        Project::create([
            'title'        => 'Blog Platform',
            'category'     => 'web',
            'description'  => '(Dec 2022 – May 2023) A Laravel MVC platform for publishing articles and comments. Includes user authentication, CRUD operations for posts, and interactive comment features.',
            'image'        => 'assets/img/portfolio/blog.png',
            'details_link' => 'https://github.com/m7mdreda74/Blog',
        ]);

        Project::create([
            'title'        => 'Mobile-Shopee E-Commerce',
            'category'     => 'web',
            'description'  => '(May 2023 – Dec 2023) A PHP/HTML/CSS/JS e-commerce website for a mobile shop, including product catalog, cart management, and CRUD operations for products and categories.',
            'image'        => 'assets/img/portfolio/mobile-shopee.png',
            'details_link' => 'https://github.com/m7mdreda74/E-CommerceMobileShopee',
        ]);

        Project::create([
            'title'        => 'Education Platform',
            'category'     => 'web',
            'description'  => '(Aug 2026 – Present) Building a full education platform with Laravel 12, Inertia.js and Vue 3: admin, teacher, student and parent panels with RBAC, teaching groups, academic plans, gradebook, assignments, assessments and announcements. Implemented live classes with Jitsi/JaaS and strict session entry windows, payments with receipt review, and scheduled reminders via GitHub Actions cron. Hardened security and performance with encrypted payment-gateway secrets, private file storage with signed downloads, Redis cache/sessions, SEO and responsive design across all screens.',
            'image'        => 'assets/img/portfolio/blog.png',
            'details_link' => 'https://almagd-gate.vercel.app',
        ]);

        Project::create([
            'title'        => 'Discover Islam',
            'category'     => 'api',
            'description'  => '(Oct 2026 – Dec 2026) Built the Laravel/MySQL backend and RESTful APIs for a multilingual (Arabic/English/French, i18n) non-profit dawah platform with Sharia-reviewed content and new-Muslim support services, integrated with a React/Next.js frontend. Implemented API authentication and dynamic role-based access control (RBAC) for five roles (user, preacher, volunteer, employee, super admin) using Laravel Sanctum and Spatie Permission, and improved database performance through MySQL indexing, eager loading, and N+1 query elimination.',
            'image'        => 'assets/img/portfolio/discover-islam.svg',
            'details_link' => 'https://www.discoverislamway.com/en',
        ]);

        Project::create([
            'title'        => 'Saleszawy CMS',
            'category'     => 'saas',
            'description'  => '(Jun 2026 – Dec 2026) Built a Laravel/Filament CMS and admin dashboard for the Saleszawy sales-CRM website, managing pages, features, pricing plans, FAQs, blog, documentation, and contact requests with full CRUD operations and Filament Shield role-based permissions, serving content to a Next.js frontend. Optimized content delivery performance with caching and database indexing. SaaS: https://saas.saleszawy.com/login',
            'image'        => 'assets/img/portfolio/saleszawy.svg',
            'details_link' => 'https://saleszawy.com/',
        ]);

        Project::create([
            'title'        => 'MatchIn',
            'category'     => 'api',
            'description'  => '(Sep 2026 – Nov 2026) Developed the Laravel REST API and MySQL backend for MatchIn, a professional-networking and skill-development mobile app published on Google Play, powering job discovery and application tracking for the mobile client. Google Play: https://play.google.com/store/apps/details?id=com.app.MatchIn',
            'image'        => 'assets/img/portfolio/matchin.svg',
            'details_link' => 'https://play.google.com/store/apps/details?id=com.app.MatchIn',
        ]);

        Project::create([
            'title'        => 'WorkWise',
            'category'     => 'api',
            'description'  => '(Aug 2026 – Oct 2026) Developed the Laravel REST API and MySQL backend for WorkWise, an employee-management mobile app published on Google Play, powering attendance tracking and history, leave requests, notifications, and location-based attendance for the mobile client. Google Play: https://play.google.com/store/apps/details?id=com.alimohamed.workwise',
            'image'        => 'assets/img/portfolio/workwise.svg',
            'details_link' => 'https://play.google.com/store/apps/details?id=com.alimohamed.workwise',
        ]);



        // 6. Resume Items
        // --- Education ---
        ResumeItem::create([
            'type'         => 'education',
            'title'        => 'Bachelor of Computer and Information Sciences — Information Systems Department',
            'organization' => 'Mansoura University, Egypt',
            'duration'     => '2020 – 2024',
            'description'  => 'Studied core computer science fundamentals with specialization in Information Systems, database design, software engineering, and system analysis.',
        ]);
        ResumeItem::create([
            'type'         => 'education',
            'title'        => 'Fullstack Training Program',
            'organization' => 'ITI (Information Technology Institute) — Mansoura',
            'duration'     => 'Aug 2024 – Sep 2024',
            'description'  => 'Intensive fullstack training covering Vue.js, Laravel, MySQL, clean architecture, and modern web development workflows.',
        ]);
        ResumeItem::create([
            'type'         => 'education',
            'title'        => 'Backend Training Program',
            'organization' => 'NTI (National Telecommunications Institute) — Mansoura',
            'duration'     => 'May 2024 – Aug 2024',
            'description'  => 'Focused training in PHP, SQL, and Laravel backend development including REST API design, security, and database management.',
        ]);

        // --- Experience ---
        ResumeItem::create([
            'type'         => 'experience',
            'title'        => 'Full-Stack Developer',
            'organization' => 'Serv5 — Mansoura, Egypt',
            'duration'     => 'Mar 2026 – Present',
            'description'  => 'Develop and maintain Laravel applications, REST APIs, database workflows, and administrative dashboards for business and SaaS products. Implement authentication, RBAC, validation, caching, reporting, automated tests, and third-party integrations. Contribute to full-stack products using Vue.js, Inertia.js, Next.js, Filament, and GitHub Actions.',
        ]);
        ResumeItem::create([
            'type'         => 'experience',
            'title'        => 'Backend Developer',
            'organization' => 'Grand Travel — Remote',
            'duration'     => 'Jun 2024 – Sep 2024',
            'description'  => 'Built Laravel modules for tour packages, destinations, bookings, offers, and dynamic website content. Designed MySQL schemas and a CMS for managing tours, blog posts, FAQs, promotions, and multi-currency listings.',
        ]);
        ResumeItem::create([
            'type'         => 'experience',
            'title'        => 'Back-End Member',
            'organization' => 'CIS Team MU — Mansoura University',
            'duration'     => 'Nov 2022 – Dec 2023',
            'description'  => 'Contributed as a backend developer in a student-activity technology team, collaborating on web projects and strengthening PHP/Laravel skills in a team environment.',
        ]);

        // 7. Testimonials
        Testimonial::create([
            'name'  => 'Saul Goodman',
            'role'  => 'Attorney & Founder',
            'quote' => 'Proin iaculis purus consequat sem cure digni ssim donec porttitora entum suscipit rhoncus. Accusantium quam, ultricies eget id, aliquam eget nibh et.',
            'stars' => 5,
            'image' => 'assets/img/testimonials/testimonials-1.jpg',
        ]);
        Testimonial::create([
            'name'  => 'Sara Wilsson',
            'role'  => 'Creative Director',
            'quote' => 'Export tempor illum tamen malis malis eram quae irure esse labore quem cillum quid cillum eram malis quorum velit fore eram velit sunt aliqua noster.',
            'stars' => 5,
            'image' => 'assets/img/testimonials/testimonials-2.jpg',
        ]);
        Testimonial::create([
            'name'  => 'Jena Karlis',
            'role'  => 'E-Shop Owner',
            'quote' => 'Enim nisi quem export duis labore cillum quae magna enim sint quorum nulla quem veniam duis minim tempor labore quem eram duis noster aute.',
            'stars' => 5,
            'image' => 'assets/img/testimonials/testimonials-3.jpg',
        ]);
    }
}
