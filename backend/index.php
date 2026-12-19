<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/db.php';

/**
 * Ensure portfolio tables exist even when reusing an older Docker PostgreSQL volume.
 */
function ensurePortfolioSchema(PDO $pdo): void
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS projects (
            id SERIAL PRIMARY KEY,
            slug VARCHAR(120) NOT NULL UNIQUE,
            title VARCHAR(255) NOT NULL,
            category VARCHAR(80) NOT NULL,
            industry VARCHAR(255) DEFAULT 'Software Engineering',
            client_name VARCHAR(255) DEFAULT 'Personal Project',
            summary TEXT NOT NULL,
            description TEXT NOT NULL,
            tech_stack TEXT NOT NULL,
            accent_color VARCHAR(20) DEFAULT '#fbbf24',
            live_url TEXT DEFAULT '#',
            repo_url TEXT DEFAULT '#',
            year VARCHAR(16) DEFAULT '2026',
            is_featured BOOLEAN DEFAULT FALSE,
            sort_order INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS contact_messages (
            id SERIAL PRIMARY KEY,
            name VARCHAR(150) NOT NULL,
            email VARCHAR(200) NOT NULL,
            subject VARCHAR(255) DEFAULT 'Project Inquiry',
            message TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );
    ");

    $count = (int) $pdo->query('SELECT COUNT(*) FROM projects')->fetchColumn();
    if ($count === 0) {
        $stmt = $pdo->prepare('
            INSERT INTO projects
                (slug, title, category, industry, client_name, summary, description, tech_stack, accent_color, live_url, repo_url, year, is_featured, sort_order)
            VALUES
                (:slug, :title, :category, :industry, :client_name, :summary, :description, :tech_stack, :accent_color, :live_url, :repo_url, :year, :is_featured, :sort_order)
            ON CONFLICT (slug) DO NOTHING
        ');

        $defaults = [
            [
                'slug' => 'cloud-music-platform',
                'title' => 'Soundbeats Streaming',
                'category' => 'Full-Stack',
                'industry' => 'Media Streaming, Web Application, API Integration',
                'client_name' => 'Soundbeats Lab',
                'summary' => 'Full-stack music streaming platform powered by Laravel, PHP REST API, PostgreSQL, and YouTube Data API v3.',
                'description' => 'Engineered a responsive frosted-glass streaming application featuring endless search feeds, real-time channel discovery, liked tracks persistence in PostgreSQL, keyboard shortcuts, and containerized deployment with Docker Compose.',
                'tech_stack' => 'Laravel,PHP 8.2,PostgreSQL,Docker,YouTube API',
                'accent_color' => '#fbbf24',
                'live_url' => '#',
                'repo_url' => 'https://github.com/developer/soundbeats',
                'year' => '2026',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'fintech-analytics-dashboard',
                'title' => 'FinPulse Analytics',
                'category' => 'Full-Stack',
                'industry' => 'FinTech, Real-Time Analytics, SaaS Dashboard',
                'client_name' => 'FinPulse Co.',
                'summary' => 'Multi-tenant revenue analytics dashboard with role-based access control, automated exports, and live KPI tracking.',
                'description' => 'Designed and implemented a scalable SaaS analytics platform supporting sub-second SQL aggregations, JWT authentication, audit logging, webhook pipelines, and dark-mode data visualization components.',
                'tech_stack' => 'TypeScript,React,Node.js,PostgreSQL,Redis',
                'accent_color' => '#f59e0b',
                'live_url' => '#',
                'repo_url' => 'https://github.com/developer/finpulse',
                'year' => '2026',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'ecommerce-order-engine',
                'title' => 'SwiftCart Order Engine',
                'category' => 'Backend / API',
                'industry' => 'E-Commerce, Inventory Management, Microservices',
                'client_name' => 'SwiftCart Retail',
                'summary' => 'High-throughput RESTful API handling orders, inventory locks, payment webhooks, and automated shipping updates.',
                'description' => 'Built fault-tolerant backend services using PHP/Laravel and PostgreSQL transactions to eliminate overselling during flash sales. Integrated asynchronous job queues, rate limiting, and OpenAPI documentation.',
                'tech_stack' => 'PHP,Laravel,PostgreSQL,REST API,Docker',
                'accent_color' => '#38bdf8',
                'live_url' => '#',
                'repo_url' => 'https://github.com/developer/swiftcart-api',
                'year' => '2025',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'devops-deploy-cli',
                'title' => 'ShipKit CLI & Monitor',
                'category' => 'Backend / API',
                'industry' => 'DevOps, Developer Tooling, Cloud Infrastructure',
                'client_name' => 'Open Source',
                'summary' => 'Lightweight CLI tool and health monitor for Docker Compose stacks with automated zero-downtime restarts.',
                'description' => 'Created a developer productivity toolkit that inspects container healthchecks, streams structured logs, validates environment secrets, and dispatches Telegram/Slack alerts when latency thresholds are breached.',
                'tech_stack' => 'Docker,Linux,Bash,PHP,PostgreSQL',
                'accent_color' => '#a3e635',
                'live_url' => '#',
                'repo_url' => 'https://github.com/developer/shipkit',
                'year' => '2025',
                'is_featured' => false,
                'sort_order' => 4,
            ],
            [
                'slug' => 'dev-portfolio-system',
                'title' => 'GlassStack Portfolio CMS',
                'category' => 'UI / Frontend',
                'industry' => 'Personal Branding, Design Systems, Web Design',
                'client_name' => 'Self Project',
                'summary' => 'Dark matte metallic developer portfolio backed by a dynamic PostgreSQL CMS and containerized API.',
                'description' => 'Crafted a high-contrast dark UI featuring halftone dot textures, translucent 3D glass folders, circular SVG skill progress rings, scroll-spy navigation, and a PostgreSQL-backed project and contact management API.',
                'tech_stack' => 'HTML5,CSS3,JavaScript,Laravel,Docker',
                'accent_color' => '#fbbf24',
                'live_url' => '#',
                'repo_url' => 'https://github.com/developer/glassstack-portfolio',
                'year' => '2026',
                'is_featured' => false,
                'sort_order' => 5,
            ],
            [
                'slug' => 'smart-pos-platform',
                'title' => 'KhmerPOS Cloud',
                'category' => 'Full-Stack',
                'industry' => 'Retail, Point of Sale, Offline-First Web App',
                'client_name' => 'Local Merchant Network',
                'summary' => 'Fast browser-based Point of Sale system supporting KHQR payments, thermal receipt printing, and daily reports.',
                'description' => 'Delivered a practical POS system tailored for local businesses with bilingual Khmer/English interface, barcode scanner input, stock alerts, shift summaries, and automated daily PostgreSQL backups.',
                'tech_stack' => 'Laravel,JavaScript,PostgreSQL,Bootstrap,Docker',
                'accent_color' => '#fb923c',
                'live_url' => '#',
                'repo_url' => 'https://github.com/developer/khmerpos-cloud',
                'year' => '2024',
                'is_featured' => false,
                'sort_order' => 6,
            ],
        ];

        foreach ($defaults as $proj) {
            $stmt->bindValue(':slug', $proj['slug']);
            $stmt->bindValue(':title', $proj['title']);
            $stmt->bindValue(':category', $proj['category']);
            $stmt->bindValue(':industry', $proj['industry']);
            $stmt->bindValue(':client_name', $proj['client_name']);
            $stmt->bindValue(':summary', $proj['summary']);
            $stmt->bindValue(':description', $proj['description']);
            $stmt->bindValue(':tech_stack', $proj['tech_stack']);
            $stmt->bindValue(':accent_color', $proj['accent_color']);
            $stmt->bindValue(':live_url', $proj['live_url']);
            $stmt->bindValue(':repo_url', $proj['repo_url']);
            $stmt->bindValue(':year', $proj['year']);
            $stmt->bindValue(':is_featured', $proj['is_featured'], PDO::PARAM_BOOL);
            $stmt->bindValue(':sort_order', $proj['sort_order'], PDO::PARAM_INT);
            $stmt->execute();
        }
    }
}

function formatProject(array $row): array
{
    $stackRaw = $row['tech_stack'] ?? '';
    $stack = array_values(array_filter(array_map('trim', explode(',', $stackRaw))));

    return [
        'id' => (int) $row['id'],
        'slug' => $row['slug'],
        'title' => $row['title'],
        'category' => $row['category'],
        'industry' => $row['industry'] ?? 'Software Engineering',
        'client_name' => $row['client_name'] ?? 'Personal Project',
        'summary' => $row['summary'],
        'description' => $row['description'],
        'tech_stack' => $stack,
        'accent_color' => $row['accent_color'] ?? '#fbbf24',
        'live_url' => $row['live_url'] ?? '#',
        'repo_url' => $row['repo_url'] ?? '#',
        'year' => $row['year'] ?? '2026',
        'is_featured' => filter_var($row['is_featured'] ?? false, FILTER_VALIDATE_BOOLEAN),
    ];
}

try {
    $pdo = getDbConnection();
    ensurePortfolioSchema($pdo);

    $method = $_SERVER['REQUEST_METHOD'];
    $action = $_GET['action'] ?? 'projects';

    if ($method === 'GET' && $action === 'health') {
        echo json_encode(['status' => 'ok', 'service' => 'portfolio-backend']);
        exit;
    }

    if ($method === 'GET') {
        $category = trim($_GET['category'] ?? '');
        $featured = $_GET['featured'] ?? '';

        if ($featured === '1') {
            $stmt = $pdo->query('SELECT * FROM projects WHERE is_featured = TRUE ORDER BY sort_order ASC, id ASC');
            $rows = $stmt->fetchAll();
        } elseif ($category !== '' && strtolower($category) !== 'all') {
            $stmt = $pdo->prepare('SELECT * FROM projects WHERE LOWER(category) = LOWER(:category) ORDER BY sort_order ASC, id ASC');
            $stmt->execute([':category' => $category]);
            $rows = $stmt->fetchAll();
        } else {
            $stmt = $pdo->query('SELECT * FROM projects ORDER BY sort_order ASC, id ASC');
            $rows = $stmt->fetchAll();
        }

        echo json_encode([
            'status' => 'success',
            'data' => array_map('formatProject', $rows),
        ]);
        exit;
    }

    if ($method === 'POST' && $action === 'contact') {
        $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

        $name = trim((string) ($input['name'] ?? ''));
        $email = trim((string) ($input['email'] ?? ''));
        $subject = trim((string) ($input['subject'] ?? 'Project Inquiry'));
        $message = trim((string) ($input['message'] ?? ''));

        if ($name === '' || $email === '' || $message === '') {
            http_response_code(422);
            echo json_encode([
                'status' => 'error',
                'message' => 'Name, email, and message are required.',
            ]);
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(422);
            echo json_encode([
                'status' => 'error',
                'message' => 'Please enter a valid email address.',
            ]);
            exit;
        }

        $ins = $pdo->prepare('
            INSERT INTO contact_messages (name, email, subject, message)
            VALUES (:name, :email, :subject, :message)
            RETURNING id, created_at
        ');
        $ins->execute([
            ':name' => mb_substr($name, 0, 150),
            ':email' => mb_substr($email, 0, 200),
            ':subject' => mb_substr($subject !== '' ? $subject : 'Project Inquiry', 0, 255),
            ':message' => mb_substr($message, 0, 3000),
        ]);

        echo json_encode([
            'status' => 'success',
            'message' => 'Message received! I will get back to you soon.',
            'data' => $ins->fetch(),
        ]);
        exit;
    }

    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage(),
    ]);
}
