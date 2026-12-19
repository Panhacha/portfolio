<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PortfolioController extends Controller
{
    private function backendUrl(): string
    {
        return rtrim(env('BACKEND_API_URL', 'http://backend'), '/');
    }

    private function fallbackProjects(): array
    {
        return [
            [
                'id' => 1,
                'slug' => 'cloud-music-platform',
                'title' => 'Soundbeats Streaming',
                'category' => 'Full-Stack',
                'industry' => 'Media Streaming, Web Application, API Integration',
                'client_name' => 'Soundbeats Lab',
                'summary' => 'Full-stack music streaming platform powered by Laravel, PHP REST API, PostgreSQL, and YouTube Data API v3.',
                'description' => 'Engineered a responsive frosted-glass streaming application featuring endless search feeds, real-time channel discovery, liked tracks persistence in PostgreSQL, keyboard shortcuts, and containerized deployment with Docker Compose.',
                'tech_stack' => ['Laravel', 'PHP 8.2', 'PostgreSQL', 'Docker', 'YouTube API'],
                'accent_color' => '#fbbf24',
                'live_url' => '#',
                'repo_url' => 'https://github.com/developer/soundbeats',
                'year' => '2026',
                'is_featured' => true,
            ],
            [
                'id' => 2,
                'slug' => 'fintech-analytics-dashboard',
                'title' => 'FinPulse Analytics',
                'category' => 'Full-Stack',
                'industry' => 'FinTech, Real-Time Analytics, SaaS Dashboard',
                'client_name' => 'FinPulse Co.',
                'summary' => 'Multi-tenant revenue analytics dashboard with role-based access control, automated exports, and live KPI tracking.',
                'description' => 'Designed and implemented a scalable SaaS analytics platform supporting sub-second SQL aggregations, JWT authentication, audit logging, webhook pipelines, and dark-mode data visualization components.',
                'tech_stack' => ['TypeScript', 'React', 'Node.js', 'PostgreSQL', 'Redis'],
                'accent_color' => '#f59e0b',
                'live_url' => '#',
                'repo_url' => 'https://github.com/developer/finpulse',
                'year' => '2026',
                'is_featured' => true,
            ],
            [
                'id' => 3,
                'slug' => 'ecommerce-order-engine',
                'title' => 'SwiftCart Order Engine',
                'category' => 'Backend / API',
                'industry' => 'E-Commerce, Inventory Management, Microservices',
                'client_name' => 'SwiftCart Retail',
                'summary' => 'High-throughput RESTful API handling orders, inventory locks, payment webhooks, and automated shipping updates.',
                'description' => 'Built fault-tolerant backend services using PHP/Laravel and PostgreSQL transactions to eliminate overselling during flash sales. Integrated asynchronous job queues, rate limiting, and OpenAPI documentation.',
                'tech_stack' => ['PHP', 'Laravel', 'PostgreSQL', 'REST API', 'Docker'],
                'accent_color' => '#38bdf8',
                'live_url' => '#',
                'repo_url' => 'https://github.com/developer/swiftcart-api',
                'year' => '2025',
                'is_featured' => true,
            ],
            [
                'id' => 4,
                'slug' => 'devops-deploy-cli',
                'title' => 'ShipKit CLI & Monitor',
                'category' => 'Backend / API',
                'industry' => 'DevOps, Developer Tooling, Cloud Infrastructure',
                'client_name' => 'Open Source',
                'summary' => 'Lightweight CLI tool and health monitor for Docker Compose stacks with automated zero-downtime restarts.',
                'description' => 'Created a developer productivity toolkit that inspects container healthchecks, streams structured logs, validates environment secrets, and dispatches Telegram/Slack alerts when latency thresholds are breached.',
                'tech_stack' => ['Docker', 'Linux', 'Bash', 'PHP', 'PostgreSQL'],
                'accent_color' => '#a3e635',
                'live_url' => '#',
                'repo_url' => 'https://github.com/developer/shipkit',
                'year' => '2025',
                'is_featured' => false,
            ],
            [
                'id' => 5,
                'slug' => 'dev-portfolio-system',
                'title' => 'GlassStack Portfolio CMS',
                'category' => 'UI / Frontend',
                'industry' => 'Personal Branding, Design Systems, Web Design',
                'client_name' => 'Self Project',
                'summary' => 'Dark matte metallic developer portfolio backed by a dynamic PostgreSQL CMS and containerized API.',
                'description' => 'Crafted a high-contrast dark UI featuring halftone dot textures, translucent 3D glass folders, circular SVG skill progress rings, scroll-spy navigation, and a PostgreSQL-backed project and contact management API.',
                'tech_stack' => ['HTML5', 'CSS3', 'JavaScript', 'Laravel', 'Docker'],
                'accent_color' => '#fbbf24',
                'live_url' => '#',
                'repo_url' => 'https://github.com/developer/glassstack-portfolio',
                'year' => '2026',
                'is_featured' => false,
            ],
            [
                'id' => 6,
                'slug' => 'smart-pos-platform',
                'title' => 'KhmerPOS Cloud',
                'category' => 'Full-Stack',
                'industry' => 'Retail, Point of Sale, Offline-First Web App',
                'client_name' => 'Local Merchant Network',
                'summary' => 'Fast browser-based Point of Sale system supporting KHQR payments, thermal receipt printing, and daily reports.',
                'description' => 'Delivered a practical POS system tailored for local businesses with bilingual Khmer/English interface, barcode scanner input, stock alerts, shift summaries, and automated daily PostgreSQL backups.',
                'tech_stack' => ['Laravel', 'JavaScript', 'PostgreSQL', 'Bootstrap', 'Docker'],
                'accent_color' => '#fb923c',
                'live_url' => '#',
                'repo_url' => 'https://github.com/developer/khmerpos-cloud',
                'year' => '2024',
                'is_featured' => false,
            ],
        ];
    }

    public function index()
    {
        $projects = [];
        $backendOnline = false;

        try {
            $response = Http::timeout(4)->get($this->backendUrl());
            if ($response->successful()) {
                $projects = $response->json('data', []);
                $backendOnline = true;
            }
        } catch (\Throwable $e) {
            $projects = $this->fallbackProjects();
        }

        if (empty($projects)) {
            $projects = $this->fallbackProjects();
        }

        return view('portfolio', compact('projects', 'backendOnline'));
    }

    public function projects(Request $request)
    {
        try {
            $response = Http::timeout(4)->get($this->backendUrl(), $request->only(['category', 'featured']));
            return response()->json($response->json(), $response->status());
        } catch (\Throwable $e) {
            $items = $this->fallbackProjects();
            $category = trim((string) $request->query('category', ''));
            if ($category !== '' && strtolower($category) !== 'all') {
                $items = array_values(array_filter(
                    $items,
                    fn ($p) => strtolower($p['category']) === strtolower($category)
                ));
            }
            return response()->json([
                'status' => 'success',
                'source' => 'fallback',
                'data' => $items,
            ]);
        }
    }

    public function contact(Request $request)
    {
        try {
            $response = Http::timeout(5)->post($this->backendUrl() . '?action=contact', $request->all());
            return response()->json($response->json(), $response->status());
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Backend database is currently offline. Please try again after starting Docker.',
            ], 503);
        }
    }
}

