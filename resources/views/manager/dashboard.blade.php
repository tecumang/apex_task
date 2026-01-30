@extends('manager.layout.app')

@section('title', 'Apex Task - Manager Dashboard')

@section('content')
<style>
    :root {
        --executive-primary: #1a1d29;
        --executive-secondary: #2d3748;
        --executive-accent: #3182ce;
        --executive-success: #38a169;
        --executive-warning: #ed8936;
        --executive-danger: #e53e3e;
        --executive-gold: #d4af37;
        --text-primary: #2d3748;
        --text-secondary: #718096;
        --border-light: #e2e8f0;
        --bg-light: #f7fafc;
        --shadow-sm: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .executive-container {
        background: white;
        border-radius: 20px;
        box-shadow: var(--shadow-xl);
        margin: 2rem auto;
        overflow: hidden;
        position: relative;
    }

    .executive-header {
        background: linear-gradient(135deg, var(--executive-primary) 0%, var(--executive-secondary) 100%);
        color: white;
        padding: 2.5rem;
        position: relative;
        overflow: hidden;
    }

    .executive-header::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        border-radius: 50%;
        transform: translate(50%, -50%);
    }

    .executive-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        position: relative;
        z-index: 2;
    }

    .executive-subtitle {
        font-size: 1.1rem;
        opacity: 0.8;
        position: relative;
        z-index: 2;
    }

    .metrics-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
        padding: 2.5rem;
        background: var(--bg-light);
    }

    .metric-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: var(--shadow-md);
        border: 1px solid var(--border-light);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .metric-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--metric-color, var(--executive-accent));
        transition: height 0.3s ease;
    }

    .metric-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }

    .metric-card:hover::before {
        height: 8px;
    }

    .metric-card.primary { --metric-color: var(--executive-accent); }
    .metric-card.success { --metric-color: var(--executive-success); }
    .metric-card.warning { --metric-color: var(--executive-warning); }

    .metric-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.5rem;
    }

    .metric-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        color: white;
        background: var(--metric-color, var(--executive-accent));
    }

    .metric-value {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--text-primary);
        line-height: 1;
        margin-bottom: 0.5rem;
    }

    .metric-label {
        font-size: 0.9rem;
        color: var(--text-secondary);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .metric-breakdown {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.8rem;
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid var(--border-light);
    }

    .breakdown-item {
        text-align: center;
        padding: 0.8rem;
        background: var(--bg-light);
        border-radius: 8px;
    }

    .breakdown-value {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-primary);
        display: block;
    }

    .breakdown-label {
        font-size: 0.75rem;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-top: 0.25rem;
    }

    .content-section {
        padding: 2.5rem;
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
    }

    .section-title i {
        margin-right: 0.75rem;
        color: var(--executive-accent);
    }

    .data-table {
        background: white;
        border-radius: 12px;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-light);
        overflow: hidden;
        margin-bottom: 2rem;
    }

    .table-header {
        background: var(--bg-light);
        padding: 1.5rem;
        border-bottom: 1px solid var(--border-light);
        font-weight: 600;
        color: var(--text-primary);
        display: flex;
        align-items: center;
    }

    .table-header i {
        margin-right: 0.5rem;
        color: var(--executive-accent);
    }

    .table-row {
        padding: 1.5rem;
        border-bottom: 1px solid var(--border-light);
        transition: background-color 0.2s ease;
        position: relative;
    }

    .table-row:hover {
        background: rgba(49, 130, 206, 0.02);
    }

    .table-row:last-child {
        border-bottom: none;
    }

    .row-content {
        margin-bottom: 1rem;
    }

    .row-title {
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 0.5rem;
        font-size: 1rem;
    }

    .row-meta {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .status-badge {
        padding: 0.375rem 0.875rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
    }

    .badge-completed { background: #d4edda; color: #155724; }
    .badge-pending { background: #fff3cd; color: #856404; }
    .badge-ongoing { background: #d1ecf1; color: #0c5460; }
    .badge-on-hold { background: #f8d7da; color: #721c24; }
    .badge-secondary { background: #e2e3e5; color: #6c757d; }

    .date-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.75rem;
        background: var(--bg-light);
        color: var(--text-secondary);
        border-radius: 15px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .file-indicator {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.75rem;
        background: #d4edda;
        color: #155724;
        border-radius: 15px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .message-content {
        background: var(--bg-light);
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 0.75rem;
        border-left: 4px solid var(--executive-accent);
        font-size: 0.9rem;
        line-height: 1.5;
    }

    .sender-info {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.75rem;
        background: rgba(49, 130, 206, 0.1);
        color: var(--executive-accent);
        border-radius: 15px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .empty-state {
        text-align: center;
        padding: 3rem;
        color: var(--text-secondary);
    }

    .empty-state i {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    .fade-in {
        animation: fadeIn 0.6s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 768px) {
        .executive-container {
            margin: 1rem;
        }
        
        .executive-title {
            font-size: 2rem;
        }
        
        .metrics-grid {
            grid-template-columns: 1fr;
            padding: 1.5rem;
        }
        
        .content-section {
            padding: 1.5rem;
        }
        
        .metric-breakdown {
            grid-template-columns: repeat(4, 1fr);
        }
        
        .breakdown-value {
            font-size: 1rem;
        }
    }
</style>

<div class="executive-container fade-in">
    <!-- Executive Header -->
    <div class="executive-header">
        <h1 class="executive-title">Manager Dashboard</h1>
        <p class="executive-subtitle">Executive Overview & Team Performance</p>
    </div>

    <!-- Key Metrics -->
    <div class="metrics-grid">
        <div class="metric-card primary">
            <div class="metric-header">
                <div class="metric-icon">
                    <i class="fas fa-project-diagram"></i>
                </div>
            </div>
            <div class="metric-value">{{ $projectCount }}</div>
            <div class="metric-label">Projects Managed</div>
        </div>

        <div class="metric-card success">
            <div class="metric-header">
                <div class="metric-icon">
                    <i class="fas fa-tasks"></i>
                </div>
            </div>
            <div class="metric-value">{{ $taskCount }}</div>
            <div class="metric-label">Tasks Assigned</div>
            <div class="metric-breakdown">
                <div class="breakdown-item">
                    <span class="breakdown-value">{{ $completedTaskCount }}</span>
                    <span class="breakdown-label">Completed</span>
                </div>
                <div class="breakdown-item">
                    <span class="breakdown-value">{{ $pendingTaskCount }}</span>
                    <span class="breakdown-label">Pending</span>
                </div>
                <div class="breakdown-item">
                    <span class="breakdown-value">{{ $ongoingTaskCount }}</span>
                    <span class="breakdown-label">Ongoing</span>
                </div>
                <div class="breakdown-item">
                    <span class="breakdown-value">{{ $onHoldTaskCount }}</span>
                    <span class="breakdown-label">On Hold</span>
                </div>
            </div>
        </div>

        <div class="metric-card warning">
            <div class="metric-header">
                <div class="metric-icon">
                    <i class="fas fa-comments"></i>
                </div>
            </div>
            <div class="metric-value">{{ $discussionCount }}</div>
            <div class="metric-label">Discussions</div>
            <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--border-light);">
                <div class="file-indicator">
                    <i class="fas fa-file-upload me-1"></i>
                    {{ $filesUploadedCount }} Files Uploaded
                </div>
            </div>
        </div>
    </div>

    <!-- Content Section -->
    <div class="content-section">
        <!-- Recent Tasks -->
        <h2 class="section-title">
            <i class="fas fa-clock"></i>
            Recent Tasks
        </h2>
        <div class="data-table">
            <div class="table-header">
                <i class="fas fa-list"></i>
                Task Overview
            </div>
            @if($recentTasks->count() > 0)
                @foreach($recentTasks as $task)
                    <div class="table-row">
                        <div class="row-content">
                            <div class="row-title">{{ $task->title }}</div>
                        </div>
                        <div class="row-meta">
                            <span class="status-badge badge-{{ strtolower(str_replace(' ', '-', $task->status)) }}">
                                {{ $task->status }}
                            </span>
                            <span class="date-badge">
                                <i class="fas fa-calendar-alt me-1"></i>
                                {{ $task->created_at->format('M d, Y') }}
                            </span>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>No recent tasks found</p>
                </div>
            @endif
        </div>

        <!-- Recent Discussions -->
        <h2 class="section-title">
            <i class="fas fa-comments"></i>
            Recent Task Discussions
        </h2>
        <div class="data-table">
            <div class="table-header">
                <i class="fas fa-comment-dots"></i>
                Discussion Activity
            </div>
            @if($recentDiscussions->count() > 0)
                @foreach($recentDiscussions as $discussion)
                    <div class="table-row">
                        <div class="message-content">
                            {{ $discussion->comment }}
                        </div>
                        <div class="row-meta">
                            @if($discussion->file_path)
                                <span class="file-indicator">
                                    <i class="fas fa-paperclip me-1"></i>File Attached
                                </span>
                            @endif
                            <span class="date-badge">
                                <i class="fas fa-calendar-alt me-1"></i>
                                {{ $discussion->created_at->format('M d, Y') }}
                            </span>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="empty-state">
                    <i class="fas fa-comment-slash"></i>
                    <p>No recent discussions found</p>
                </div>
            @endif
        </div>

        <!-- Team Chat Messages -->
        <h2 class="section-title">
            <i class="fas fa-users"></i>
            Recent Team Chat Messages
        </h2>
        <div class="data-table">
            <div class="table-header">
                <i class="fas fa-comments"></i>
                Team Communication
            </div>
            @if($receivedMessages->count() > 0)
                @foreach($receivedMessages as $message)
                    <div class="table-row">
                        <div class="message-content">
                            {{ $message->message }}
                        </div>
                        <div class="row-meta">
                            @if($message->attachment)
                                <span class="file-indicator">
                                    <i class="fas fa-paperclip me-1"></i>Attachment
                                </span>
                            @endif
                            <span class="sender-info">
                                <i class="fas fa-user me-1"></i>
                                {{ $message->sender->name }}
                            </span>
                            <span class="date-badge">
                                <i class="fas fa-calendar-alt me-1"></i>
                                {{ $message->created_at->format('M d, Y') }}
                            </span>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="empty-state">
                    <i class="fas fa-comment-slash"></i>
                    <p>No recent messages found</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Font Awesome for icons -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Smooth animations
        const elements = document.querySelectorAll('.metric-card, .data-table');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        });

        elements.forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'all 0.6s ease';
            observer.observe(el);
        });

        // Add hover effects
        document.querySelectorAll('.table-row').forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.transform = 'translateX(5px)';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.transform = 'translateX(0)';
            });
        });
    });
</script>

@endsection