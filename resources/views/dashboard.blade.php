@extends('layouts.admin')

@section('title', 'LNX-Zero Dashboard')
@section('page_title', 'System Dashboard')

@section('content')
<!-- Info boxes -->
<div class="row">
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
            <span class="info-box-icon bg-info elevation-1"><i class="fas fa-server"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Backend PHP</span>
                <span class="info-box-number">v{{ PHP_VERSION }}</span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box mb-3">
            <span class="info-box-icon bg-danger elevation-1"><i class="fab fa-laravel"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Laravel Version</span>
                <span class="info-box-number">v{{ Illuminate\Foundation\Application::VERSION }}</span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box mb-3">
            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-database"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">PostgreSQL (PgBouncer)</span>
                <span class="info-box-number">
                    @try
                        {{ DB::select('select version()')[0]->version }}
                    @catch (\Exception $e)
                        Error Connecting: {{ $e->getMessage() }}
                    @endtry
                </span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box mb-3">
            <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-cubes"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Stack Name</span>
                <span class="info-box-number">lnx-zero</span>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Main Card -->
    <div class="col-md-8">
        <div class="card card-outline card-primary shadow-sm">
            <div class="card-header">
                <h3 class="card-title">Welcome to lnx-zero Secure Template</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <h5>Congratulations! Your full-stack template is fully configured with Gold-Standard security.</h5>
                <p>This workspace is running 100% in Docker containers with connection pooling via PgBouncer and hot-reload asset compiling via Vite.</p>
                
                <hr>
                
                <h6>Active Docker Services & Security Features:</h6>
                <ul>
                    <li><strong>Application Container</strong> (PHP 8.4 FPM + Composer + Node.js)</li>
                    <li><strong>Web Container</strong> (Nginx serving on HTTPS port 8443, SSL/TLS, Security Headers, Hidden Versions)</li>
                    <li><strong>Database Container</strong> (PostgreSQL 16 - Isolated, no public ports)</li>
                    <li><strong>Connection Pooling</strong> (PgBouncer running on port 6432)</li>
                    <li><strong>Input Sanitization</strong> (Middleware protecting against XSS)</li>
                    <li><strong>Brute Force Protection</strong> (Laravel Breeze Rate Limiter enabled)</li>
                    <li><strong>RBAC (Role Based Access Control)</strong> (Spatie Permission integrated)</li>
                </ul>
            </div>
        </div>
        
        <!-- Table Card -->
        <div class="card shadow-sm">
            <div class="card-header border-transparent">
                <h3 class="card-title">Sample Data Verification</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table m-0">
                        <thead>
                            <tr>
                                <th>Database Table</th>
                                <th>Status</th>
                                <th>Count</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><code>users</code></td>
                                <td><span class="badge badge-success">Migrated</span></td>
                                <td>
                                    @try
                                        {{ DB::table('users')->count() }}
                                    @catch (\Exception $e)
                                        N/A
                                    @endtry
                                </td>
                            </tr>
                            <tr>
                                <td><code>migrations</code></td>
                                <td><span class="badge badge-success">Migrated</span></td>
                                <td>
                                    @try
                                        {{ DB::table('migrations')->count() }}
                                    @catch (\Exception $e)
                                        N/A
                                    @endtry
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Sidebar Card -->
    <div class="col-md-4">
        <div class="card bg-gradient-info shadow-sm">
            <div class="card-header border-0">
                <h3 class="card-title">
                    <i class="fas fa-info-circle mr-1"></i>
                    Template Info
                </h3>
            </div>
            <div class="card-body">
                <p>Use this workspace as a secure boilerplate to start any Laravel project with AdminLTE and PostgreSQL.</p>
                <p>To run migrations inside Docker:</p>
                <code>docker compose exec app php artisan migrate</code>
            </div>
        </div>
    </div>
</div>
@endsection
