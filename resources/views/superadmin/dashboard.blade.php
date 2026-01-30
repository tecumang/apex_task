@extends('superadmin.layout.app')

@section('title', 'Apex Task - Superadmin Dashboard')

@section('content')
<style>
    :root {
        --admin-primary: #1a202c;
        --admin-secondary: #2d3748;
        --admin-accent: #4299e1;
        --admin-success: #48bb78;
        --admin-warning: #ed8936;
        --admin-danger: #f56565;
        --admin-info: #38b2ac;
        --admin-gold: #d69e2e;
        --text-primary: #2d3748;
        --text-secondary: #718096;
        --text-light: #a0aec0;
        --border-light: #e2e8f0;
        --bg-light: #f7fafc;
        --bg-white: #ffffff;
        --shadow-sm: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    .admin-container {
        background: var(--bg-white);
        border-radius: 24px;
        box-shadow: var(--shadow-xl);
        margin: 2rem auto;
        overflow: hidden;
        position: relative;
    }

    .admin-header {
        background: linear-gradient(135deg, var(--admin-primary) 0%, var(--admin-secondary) 100%);
        color: white;
        padding: 3rem 2.5rem;
        position: relative;
        overflow: hidden;
    }

    .admin-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
        border-radius: 50%;
    }

    .admin-header::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -10%;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%);
        border-radius: 50%;
    }

    .admin-title {
        font-size: 2.8rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        position: relative;
        z-index: 2;
    }

    .admin-subtitle {
        font-size: 1.2rem;
        opacity: 0.9;
        position: relative;
        z-index: 2;
        font-weight: 300;
    }

    .admin-crown {
        position: absolute;
        top: 2rem;
        right: 2rem;
        font-size: 2rem;
        color: var(--admin-gold);
        z-index: 3;
    }

    .metrics-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
        padding: 2.5rem;
        background: var(--bg-light);
    }

    .admin-metric-card {
        background: var(--bg-white);
        border-radius: 16px;
        padding: 2rem;
        box-shadow: var(--shadow-md);
        border: 1px solid var(--border-light);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .admin-metric-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--metric-color, var(--admin-accent));
        transition: height 0.3s ease;
    }

    .admin-metric-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow-lg);
    }

    .admin-metric-card:hover::before {
        height: 8px;
    }

    .admin-metric-card.primary { --metric-color: var(--admin-accent); }
    .admin-metric-card.success { --metric-color: var(--admin-success); }
    .admin-metric-card.warning { --metric-color: var(--admin-warning); }
    .admin-metric-card.info { --metric-color: var(--admin-info); }

    .metric-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.5rem;
    }

    .metric-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        color: white;
        background: var(--metric-color, var(--admin-accent));
        box-shadow: var(--shadow-sm);
    }

    .metric-value {
        font-size: 2.8rem;
        font-weight: 900;
        color: var(--text-primary);
        line-height: 1;
        margin-bottom: 0.5rem;
    }

    .metric-label {
        font-size: 1rem;
        color: var(--text-secondary);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .metric-details {
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid var(--border-light);
        font-size: 0.85rem;
        color: var(--text-light);
        line-height: 1.4;
    }

    .content-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 2rem;
        padding: 2.5rem;
    }

    .system-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        padding: 2.5rem;
        background: var(--bg-light);
    }

    .admin-card {
        background: var(--bg-white);
        border-radius: 16px;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-light);
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .admin-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
    }

    .card-header-admin {
        background: linear-gradient(135deg, var(--bg-light) 0%, #e2e8f0 100%);
        padding: 1.5rem;
        border-bottom: 1px solid var(--border-light);
        font-weight: 700;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        font-size: 1.1rem;
    }

    .card-header-admin i {
        margin-right: 0.75rem;
        color: var(--admin-accent);
        font-size: 1.2rem;
    }

    .card-list {
        max-height: 300px;
        overflow-y: auto;
    }

    .list-item-admin {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--border-light);
        transition: all 0.2s ease;
        position: relative;
    }

    .list-item-admin:hover {
        background: rgba(66, 153, 225, 0.02);
        transform: translateX(4px);
    }

    .list-item-admin:last-child {
        border-bottom: none;
    }

    .list-item-admin::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 0;
        background: var(--admin-accent);
        transition: width 0.2s ease;
    }

    .list-item-admin:hover::before {
        width: 3px;
    }

    .system-card {
        background: var(--bg-white);
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-light);
        text-align: center;
        transition: all 0.3s ease;
    }

    .system-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
    }

    .system-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        color: white;
        margin: 0 auto 1rem;
        background: var(--system-color, var(--admin-info));
    }

    .system-value {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 0.5rem;
    }

    .system-label {
        font-size: 0.9rem;
        color: var(--text-secondary);
        font-weight: 600;
    }

    .system-card.storage { --system-color: var(--admin-warning); }
    .system-card.database { --system-color: var(--admin-success); }
    .system-card.uptime { --system-color: var(--admin-info); }

    .storage-progress {
        margin-top: 1rem;
    }

    .progress-bar-custom {
        height: 8px;
        border-radius: 4px;
        background: var(--border-light);
        overflow: hidden;
        margin-top: 0.5rem;
    }

    .progress-fill {
        height: 100%;
        border-radius: 4px;
        transition: width 0.3s ease;
    }

    .progress-success { background: var(--admin-success); }
    .progress-warning { background: var(--admin-warning); }
    .progress-danger { background: var(--admin-danger); }

    .status-badge-admin {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.75rem;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .badge-online { 
        background: #d4edda; 
        color: #155724; 
    }
    .badge-offline { 
        background: #f8d7da; 
        color: #721c24; 
    }

    .file-badge-admin {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.6rem;
        background: #d4edda;
        color: #155724;
        border-radius: 10px;
        font-size: 0.7rem;
        font-weight: 500;
        margin-left: 0.5rem;
    }

    .user-info {
        font-size: 0.85rem;
        color: var(--text-light);
    }

    .project-stats {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.6rem;
        background: var(--bg-light);
        border-radius: 8px;
        font-size: 0.75rem;
        color: var(--text-secondary);
        margin-left: 0.5rem;
    }

    .fade-in-admin {
        animation: fadeInAdmin 0.8s ease-out;
    }

    @keyframes fadeInAdmin {
        from { 
            opacity: 0; 
            transform: translateY(30px); 
        }
        to { 
            opacity: 1; 
            transform: translateY(0); 
        }
    }

    .pulse-indicator {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { opacity: 1; }
        50% { opacity: 0.5; }
        100% { opacity: 1; }
    }

    .full-width-section {
        padding: 2.5rem;
    }

    .audit-card {
        background: var(--bg-white);
        border-radius: 16px;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-light);
        overflow: hidden;
    }

    @media (max-width: 768px) {
        .admin-container {
            margin: 1rem;
        }
        
        .admin-header {
            padding: 2rem 1.5rem;
        }
        
        .admin-title {
            font-size: 2.2rem;
        }
        
        .metrics-container,
        .content-grid,
        .system-grid,
        .full-width-section {
            padding: 1.5rem;
        }
        
        .content-grid {
            grid-template-columns: 1fr;
        }
        
        .system-grid {
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        }
    }
</style>

<div class="admin-container fade-in-admin">
    <!-- Super Admin Header -->
    <div class="admin-header">
        <i class="fas fa-crown admin-crown admin-accent"></i>
        <h1 class="admin-title">Super Admin Dashboard</h1>
        <p class="admin-subtitle">Complete System Overview & Control Center</p>
    </div>

    <!-- Key Metrics -->
    <div class="metrics-container">
        <div class="admin-metric-card primary">
            <div class="metric-header">
                <div class="metric-icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <div class="metric-value">{{ $userCount }}</div>
            <div class="metric-label">Total Users</div>
            <div class="metric-details">
                Active: {{ $activeUserCount }} | Inactive: {{ $inactiveUserCount }}
            </div>
        </div>

        <div class="admin-metric-card success">
            <div class="metric-header">
                <div class="metric-icon">
                    <i class="fas fa-project-diagram"></i>
                </div>
            </div>
            <div class="metric-value">{{ $projectCount }}</div>
            <div class="metric-label">Total Projects</div>
            <div class="metric-details">
                Active: {{ $activeProjectCount }} | Completed: {{ $completedProjectCount }}<br>
                On Hold: {{ $onHoldProjectCount }} | Upcoming: {{ $upcomingProjectCount }}
            </div>
        </div>

        <div class="admin-metric-card warning">
            <div class="metric-header">
                <div class="metric-icon">
                    <i class="fas fa-tasks"></i>
                </div>
            </div>
            <div class="metric-value">{{ $taskCount }}</div>
            <div class="metric-label">Total Tasks</div>
            <div class="metric-details">
                Completed: {{ $completedTaskCount }} | Pending: {{ $pendingTaskCount }}<br>
                Ongoing: {{ $ongoingTaskCount }} | Hold: {{ $onholdTaskCount }}
            </div>
        </div>

        <div class="admin-metric-card info">
            <div class="metric-header">
                <div class="metric-icon">
                    <i class="fas fa-user-shield"></i>
                </div>
            </div>
            <div class="metric-value">{{ $roleCount }}</div>
            <div class="metric-label">Total Roles</div>
        </div>
    </div>

    <!-- System Status -->
    <div class="system-grid">
        <div class="system-card storage">
            <div class="system-icon">
                <i class="fas fa-hdd"></i>
            </div>
            <div class="system-value">{{ $storageUsage }} MB</div>
            <div class="system-label">Storage Used</div>
            <div class="storage-progress">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <small>{{ $storagePercent }}% Used</small>
                    <small>{{ $storageTotal }} MB Total</small>
                </div>
                <div class="progress-bar-custom">
                    <div class="progress-fill progress-{{ $storagePercent < 80 ? 'success' : ($storagePercent < 90 ? 'warning' : 'danger') }}" 
                         style="width: {{ $storagePercent }}%"></div>
                </div>
            </div>
        </div>

        <div class="system-card database">
            <div class="system-icon">
                <i class="fas fa-database"></i>
            </div>
            <div class="system-label" style="margin-bottom: 1rem;">Database Status</div>
            <span class="status-badge-admin badge-{{ $dbStatus ? 'online' : 'offline' }}">
                <i class="fas fa-circle me-1 pulse-indicator"></i>
                {{ $dbStatus ? 'Online' : 'Offline' }}
            </span>
        </div>

        <div class="system-card uptime">
            <div class="system-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="system-label" style="margin-bottom: 1rem;">System Uptime</div>
            @if ($uptime)
                <div class="system-value" style="font-size: 1.2rem;">{{ $uptime }}</div>
            @else
                <div class="text-muted">Not Available</div>
            @endif
        </div>
    </div>

    <!-- Content Grid -->
    <div class="content-grid">
        <!-- Recent Users -->
        <div class="admin-card">
            <div class="card-header-admin">
                <i class="fas fa-user-plus"></i>
                Recent Users
            </div>
            <div class="card-list">
                @if($recentUsers->count() > 0)
                    @foreach ($recentUsers as $user)
                        <div class="list-item-admin">
                            <div class="fw-bold">{{ $user->name }}</div>
                            <div class="user-info">{{ $user->email }}</div>
                        </div>
                    @endforeach
                @else
                    <div class="list-item-admin text-muted text-center">
                        No recent users found
                    </div>
                @endif
            </div>
        </div>

        <!-- Recent Projects -->
        <div class="admin-card">
            <div class="card-header-admin">
                <i class="fas fa-folder-plus"></i>
                Recent Projects
            </div>
            <div class="card-list">
                @if($recentProjects->count() > 0)
                    @foreach ($recentProjects as $project)
                        <div class="list-item-admin">
                            <div class="fw-bold">{{ $project->title }}</div>
                        </div>
                    @endforeach
                @else
                    <div class="list-item-admin text-muted text-center">
                        No recent projects found
                    </div>
                @endif
            </div>
        </div>

        <!-- Most Active Users -->
        <div class="admin-card">
            <div class="card-header-admin">
                <i class="fas fa-user-star"></i>
                Most Active Users
            </div>
            <div class="card-list">
                @if($mostActiveUsers->count() > 0)
                    @foreach ($mostActiveUsers as $user)
                        <div class="list-item-admin">
                            <div class="fw-bold">{{ $user->name }}</div>
                        </div>
                    @endforeach
                @else
                    <div class="list-item-admin text-muted text-center">
                        No active users data
                    </div>
                @endif
            </div>
        </div>

        <!-- Most Active Projects -->
        <div class="admin-card">
            <div class="card-header-admin">
                <i class="fas fa-chart-line"></i>
                Most Active Projects
            </div>
            <div class="card-list">
                @if($mostActiveProjects->count() > 0)
                    @foreach ($mostActiveProjects as $project)
                        <div class="list-item-admin">
                            <div class="fw-bold">{{ $project->name ?? $project->title }}</div>
                            <span class="project-stats">
                                <i class="fas fa-tasks me-1"></i>
                                {{ $project->tasks_count }} Tasks
                            </span>
                        </div>
                    @endforeach
                @else
                    <div class="list-item-admin text-muted text-center">
                        No project activity data
                    </div>
                @endif
            </div>
        </div>

        <!-- System Notifications -->
        <div class="admin-card">
            <div class="card-header-admin">
                <i class="fas fa-bell"></i>
                System Notifications
            </div>
            <div class="card-list">
                @if($systemNotifications->count() > 0)
                    @foreach ($systemNotifications as $notification)
                        <div class="list-item-admin">
                            <div class="fw-bold">{{ $notification->event }}</div>
                            <div class="user-info">{{ $notification->created_at }}</div>
                        </div>
                    @endforeach
                @else
                    <div class="list-item-admin text-muted text-center">
                        No system notifications
                    </div>
                @endif
            </div>
        </div>

        <!-- Team Chat Messages -->
        <div class="admin-card">
            <div class="card-header-admin">
                <i class="fas fa-comments"></i>
                Recent Team Chat Messages
            </div>
            <div class="card-list">
                @if($receivedMessages->count() > 0)
                    @foreach($receivedMessages as $message)
                        <div class="list-item-admin">
                            <div class="mb-2">{{ $message->message }}</div>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <small class="text-muted">{{ $message->sender->name }}</small>
                                    @if($message->attachment)
                                        <span class="file-badge-admin">
                                            <i class="fas fa-paperclip me-1"></i>File
                                        </span>
                                    @endif
                                </div>
                                <small class="text-muted">{{ $message->created_at->format('M d, Y') }}</small>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="list-item-admin text-muted text-center">
                        No recent messages
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Audit Logs - Full Width -->
    <div class="full-width-section">
        <div class="audit-card">
            <div class="card-header-admin">
                <i class="fas fa-history"></i>
                Recent Audit Logs
            </div>
            <div class="card-list" style="max-height: 400px;">
                @if($recentAuditLogs->count() > 0)
                    @foreach ($recentAuditLogs as $log)
                        <div class="list-item-admin">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="fw-bold">{{ $log->event }}</div>
                                <div class="user-info">{{ $log->created_at }}</div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="list-item-admin text-muted text-center">
                        No audit logs available
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Font Awesome for icons -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Smooth animations
        const elements = document.querySelectorAll('.admin-metric-card, .admin-card, .system-card');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, index * 100);
                }
            });
        });

        elements.forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'all 0.6s ease';
            observer.observe(el);
        });

        // Enhanced hover effects
        document.querySelectorAll('.list-item-admin').forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.transform = 'translateX(4px)';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.transform = 'translateX(0)';
            });
        });

        // Storage progress animation
        const progressBars = document.querySelectorAll('.progress-fill');
        progressBars.forEach(bar => {
            const width = bar.style.width;
            bar.style.width = '0%';
            setTimeout(() => {
                bar.style.width = width;
            }, 500);
        });
    });
</script>

@endsection