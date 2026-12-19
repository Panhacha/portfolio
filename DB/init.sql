-- Developer Portfolio Database Schema (PostgreSQL / Supabase-compatible)
DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS projects;

CREATE TABLE projects (
    id SERIAL PRIMARY KEY,
    slug VARCHAR(120) NOT NULL UNIQUE,
    title VARCHAR(255) NOT NULL,
    category VARCHAR(80) NOT NULL,
    industry VARCHAR(255) DEFAULT 'Software Engineering',
    client_name VARCHAR(255) DEFAULT 'Personal Project',
    summary TEXT NOT NULL,
    description TEXT NOT NULL,
    tech_stack TEXT NOT NULL, -- comma-separated technologies
    accent_color VARCHAR(20) DEFAULT '#fbbf24',
    live_url TEXT DEFAULT '#',
    repo_url TEXT DEFAULT '#',
    year VARCHAR(16) DEFAULT '2026',
    is_featured BOOLEAN DEFAULT FALSE,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE contact_messages (
    id SERIAL PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(200) NOT NULL,
    subject VARCHAR(255) DEFAULT 'Project Inquiry',
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO projects (slug, title, category, industry, client_name, summary, description, tech_stack, accent_color, live_url, repo_url, year, is_featured, sort_order) VALUES
    (
        'cloud-music-platform',
        'Soundbeats Streaming',
        'Full-Stack',
        'Media Streaming, Web Application, API Integration',
        'Soundbeats Lab',
        'Full-stack music streaming platform powered by Laravel, PHP REST API, PostgreSQL, and YouTube Data API v3.',
        'Engineered a responsive frosted-glass streaming application featuring endless search feeds, real-time channel discovery, liked tracks persistence in PostgreSQL, keyboard shortcuts, and containerized deployment with Docker Compose.',
        'Laravel,PHP 8.2,PostgreSQL,Docker,YouTube API',
        '#fbbf24',
        'http://localhost:8080',
        'https://github.com/developer/soundbeats',
        '2026',
        TRUE,
        1
    ),
    (
        'fintech-analytics-dashboard',
        'FinPulse Analytics',
        'Full-Stack',
        'FinTech, Real-Time Analytics, SaaS Dashboard',
        'FinPulse Co.',
        'Multi-tenant revenue analytics dashboard with role-based access control, automated exports, and live KPI tracking.',
        'Designed and implemented a scalable SaaS analytics platform supporting sub-second SQL aggregations, JWT authentication, audit logging, webhook pipelines, and dark-mode data visualization components.',
        'TypeScript,React,Node.js,PostgreSQL,Redis',
        '#f59e0b',
        '#',
        'https://github.com/developer/finpulse',
        '2026',
        TRUE,
        2
    ),
    (
        'ecommerce-order-engine',
        'SwiftCart Order Engine',
        'Backend / API',
        'E-Commerce, Inventory Management, Microservices',
        'SwiftCart Retail',
        'High-throughput RESTful API handling orders, inventory locks, payment webhooks, and automated shipping updates.',
        'Built fault-tolerant backend services using PHP/Laravel and PostgreSQL transactions to eliminate overselling during flash sales. Integrated asynchronous job queues, rate limiting, and OpenAPI documentation.',
        'PHP,Laravel,PostgreSQL,REST API,Docker',
        '#38bdf8',
        '#',
        'https://github.com/developer/swiftcart-api',
        '2025',
        TRUE,
        3
    ),
    (
        'devops-deploy-cli',
        'ShipKit CLI & Monitor',
        'Backend / API',
        'DevOps, Developer Tooling, Cloud Infrastructure',
        'Open Source',
        'Lightweight CLI tool and health monitor for Docker Compose stacks with automated zero-downtime restarts.',
        'Created a developer productivity toolkit that inspects container healthchecks, streams structured logs, validates environment secrets, and dispatches Telegram/Slack alerts when latency thresholds are breached.',
        'Docker,Linux,Bash,PHP,PostgreSQL',
        '#a3e635',
        '#',
        'https://github.com/developer/shipkit',
        '2025',
        FALSE,
        4
    ),
    (
        'dev-portfolio-system',
        'GlassStack Portfolio CMS',
        'UI / Frontend',
        'Personal Branding, Design Systems, Web Design',
        'Self Project',
        'Dark matte metallic developer portfolio backed by a dynamic PostgreSQL CMS and containerized API.',
        'Crafted a high-contrast dark UI featuring halftone dot textures, translucent 3D glass folders, circular SVG skill progress rings, scroll-spy navigation, and a PostgreSQL-backed project and contact management API.',
        'HTML5,CSS3,JavaScript,Laravel,Docker',
        '#fbbf24',
        '#',
        'https://github.com/developer/glassstack-portfolio',
        '2026',
        FALSE,
        5
    ),
    (
        'smart-pos-platform',
        'KhmerPOS Cloud',
        'Full-Stack',
        'Retail, Point of Sale, Offline-First Web App',
        'Local Merchant Network',
        'Fast browser-based Point of Sale system supporting KHQR payments, thermal receipt printing, and daily reports.',
        'Delivered a practical POS system tailored for local businesses with bilingual Khmer/English interface, barcode scanner input, stock alerts, shift summaries, and automated daily PostgreSQL backups.',
        'Laravel,JavaScript,PostgreSQL,Bootstrap,Docker',
        '#fb923c',
        '#',
        'https://github.com/developer/khmerpos-cloud',
        '2024',
        FALSE,
        6
    );
