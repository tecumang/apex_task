@extends('employee.layout.app')

@section('title', 'Apex Task - Employee Dashboard')

@section('content')
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        --warning-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        --info-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        --dark-gradient: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
        --glass-bg: rgba(255, 255, 255, 0.25);
        --glass-border: rgba(255, 255, 255, 0.18);
        --shadow-light: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
        --shadow-hover: 0 12px 40px 0 rgba(31, 38, 135, 0.5);
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    .glass-card {
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-radius: 20px;
        border: 1px solid var(--glass-border);
        box-shadow: var(--shadow-light);
        transition: all 0.4s cubic-bezier(0.23, 1, 0.320, 1);
        overflow: hidden;
        position: relative;
    }

    .glass-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
    }

    .glass-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: var(--shadow-hover);
    }

    .gradient-card {
        border-radius: 20px;
        border: none;
        overflow: hidden;
        position: relative;
        color: white;
        transition: all 0.4s ease;
    }

    .gradient-card::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, rgba(255,255,255,0.1) 0%, transparent 50%, rgba(255,255,255,0.1) 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .gradient-card:hover::after {
        opacity: 1;
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        font-size: 1.5rem;
        margin-bottom: 1rem;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .stat-number {
        font-size: 2.8rem;
        font-weight: 800;
        line-height: 1;
        margin-bottom: 0.5rem;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .stat-label {
        font-size: 0.9rem;
        opacity: 0.9;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .dashboard-title {
        font-size: 2.5rem;
        font-weight: 800;
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 3rem;
        position: relative;
    }

    .dashboard-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 0;
        width: 80px;
        height: 4px;
        background: var(--primary-gradient);
        border-radius: 2px;
    }

    .content-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .card-header-modern {
        background: linear-gradient(135deg, rgba(255,255,255,0.8) 0%, rgba(255,255,255,0.4) 100%);
        backdrop-filter: blur(10px);
        border: none;
        padding: 1.5rem;
        font-weight: 700;
        font-size: 1.1rem;
        color: #2c3e50;
        position: relative;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }

    .card-header-modern i {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: var(--primary-gradient);
        color: white;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 0.8rem;
        font-size: 1rem;
    }

    .list-item-modern {
        padding: 1.5rem;
        border: none;
        border-bottom: 1px solid rgba(0, 0, 0, 0.03);
        transition: all 0.3s ease;
        position: relative;
    }

    .list-item-modern::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 0;
        background: var(--primary-gradient);
        transition: width 0.3s ease;
    }

    .list-item-modern:hover {
        background: rgba(102, 126, 234, 0.02);
        transform: translateX(5px);
    }

    .list-item-modern:hover::before {
        width: 4px;
    }

    .status-badge-modern {
        font-size: 0.7rem;
        padding: 0.4rem 1rem;
        border-radius: 20px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
        position: relative;
        overflow: hidden;
    }

    .badge-completed { 
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        color: white;
    }
    .badge-pending { 
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
    }
    .badge-ongoing { 
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
    }
    .badge-on-hold { 
        background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
        color: #721c24;
    }

    .progress-ring {
        width: 120px;
        height: 120px;
        position: relative;
        margin: 0 auto 2rem;
    }

    .progress-ring-bg {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: conic-gradient(from 0deg, #11998e 0deg, #38ef7d var(--progress, 0deg), rgba(255,255,255,0.2) var(--progress, 0deg));
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .progress-ring-inner {
        width: 85%;
        height: 85%;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.9);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        font-weight: 800;
        color: #2c3e50;
    }

    .floating-elements {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: -1;
    }

    .floating-element {
        position: absolute;
        width: 20px;
        height: 20px;
        background: var(--primary-gradient);
        border-radius: 50%;
        opacity: 0.1;
        animation: float 6s ease-in-out infinite;
    }

    .floating-element:nth-child(2) { 
        left: 20%; 
        animation-delay: -2s; 
        background: var(--success-gradient);
    }
    .floating-element:nth-child(3) { 
        left: 40%; 
        animation-delay: -4s; 
        background: var(--info-gradient);
    }
    .floating-element:nth-child(4) { 
        left: 60%; 
        animation-delay: -1s; 
        background: var(--warning-gradient);
    }
    .floating-element:nth-child(5) { 
        left: 80%; 
        animation-delay: -3s; 
        background: var(--success-gradient);
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-100vh) rotate(360deg); }
    }

    .slide-in {
        animation: slideInUp 0.8s cubic-bezier(0.23, 1, 0.320, 1);
    }

    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(50px) scale(0.9);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .task-breakdown {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
        margin-top: 1rem;
    }

    .task-breakdown-item {
        text-align: center;
        padding: 0.8rem;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        backdrop-filter: blur(10px);
    }

    .task-breakdown-number {
        font-size: 1.4rem;
        font-weight: 700;
        display: block;
    }

    .task-breakdown-label {
        font-size: 0.7rem;
        opacity: 0.8;
        margin-top: 0.2rem;
    }

    .file-attachment {
        display: inline-flex;
        align-items: center;
        padding: 0.3rem 0.8rem;
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        color: white;
        border-radius: 15px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .message-bubble {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        border-radius: 15px;
        padding: 1rem;
        margin-bottom: 0.5rem;
        border-left: 4px solid;
        border-image: var(--primary-gradient) 1;
    }

    .sender-tag {
        display: inline-flex;
        align-items: center;
        padding: 0.2rem 0.6rem;
        background: rgba(102, 126, 234, 0.1);
        color: #667eea;
        border-radius: 10px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .dashboard-title {
            font-size: 2rem;
        }
        
        .stat-number {
            font-size: 2.2rem;
        }
        
        .task-breakdown {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

<!-- Floating Background Elements -->
<div class="floating-elements">
    <div class="floating-element"></div>
    <div class="floating-element"></div>
    <div class="floating-element"></div>
    <div class="floating-element"></div>
    <div class="floating-element"></div>
</div>

<div class="container py-5">
    <h1 class="dashboard-title slide-in">Employee Dashboard</h1>
    
    <!-- Statistics Cards -->
    <div class="row mb-5">
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="glass-card slide-in" style="animation-delay: 0.1s;">
                <div class="gradient-card" style="background: var(--primary-gradient);">
                    <div class="card-body text-center p-4">
                        <div class="stat-icon mx-auto">
                            <i class="fas fa-project-diagram"></i>
                        </div>
                        <div class="stat-number">{{ $projectCount }}</div>
                        <div class="stat-label">Projects Assigned</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="glass-card slide-in" style="animation-delay: 0.2s;">
                <div class="gradient-card" style="background: var(--success-gradient);">
                    <div class="card-body text-center p-4">
                        <div class="stat-icon mx-auto">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <div class="stat-number">{{ $taskCount }}</div>
                        <div class="stat-label">Tasks Assigned</div>
                        <div class="task-breakdown">
                            <div class="task-breakdown-item">
                                <span class="task-breakdown-number">{{ $completedTaskCount }}</span>
                                <span class="task-breakdown-label">Complete</span>
                            </div>
                            <div class="task-breakdown-item">
                                <span class="task-breakdown-number">{{ $pendingTaskCount }}</span>
                                <span class="task-breakdown-label">Pending</span>
                            </div>
                            <div class="task-breakdown-item">
                                <span class="task-breakdown-number">{{ $ongoingTaskCount }}</span>
                                <span class="task-breakdown-label">Ongoing</span>
                            </div>
                            <div class="task-breakdown-item">
                                <span class="task-breakdown-number">{{ $onHoldTaskCount }}</span>
                                <span class="task-breakdown-label">On Hold</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="glass-card slide-in" style="animation-delay: 0.3s;">
                <div class="gradient-card" style="background: var(--info-gradient);">
                    <div class="card-body text-center p-4">
                        <div class="stat-icon mx-auto">
                            <i class="fas fa-comments"></i>
                        </div>
                        <div class="stat-number">{{ $discussionCount }}</div>
                        <div class="stat-label">Discussions</div>
                        <div class="mt-3">
                            <div class="file-attachment">
                                <i class="fas fa-file-upload me-2"></i>
                                {{ $filesUploadedCount }} Files Uploaded
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Cards Row -->
    <div class="row mb-5">
        <div class="col-lg-6 mb-4">
            <div class="content-card slide-in" style="animation-delay: 0.4s;">
                <div class="card-header-modern">
                    <i class="fas fa-clock"></i>
                    Recent Tasks
                </div>
                <div class="card-body p-0">
                    @if($recentTasks->count() > 0)
                        @foreach($recentTasks as $task)
                            <div class="list-item-modern">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-2 fw-bold text-dark">{{ $task->title }}</h6>
                                        <p class="mb-2 text-muted small">Project: {{ $task->project->title }}</p>
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="status-badge-modern badge-{{ strtolower(str_replace(' ', '-', $task->status)) }}">
                                                {{ $task->status }}
                                            </span>
                                            <span class="text-muted small">
                                                <i class="fas fa-calendar-alt me-1"></i>
                                                {{ $task->created_at->format('M d, Y') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center p-5 text-muted">
                            <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                            <p class="mb-0">No recent tasks found</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-lg-6 mb-4">
            <div class="content-card slide-in" style="animation-delay: 0.5s;">
                <div class="card-header-modern">
                    <i class="fas fa-comments"></i>
                    Recent Discussions
                </div>
                <div class="card-body p-0">
                    @if($recentDiscussions->count() > 0)
                        @foreach($recentDiscussions as $discussion)
                            <div class="list-item-modern">
                                <div class="mb-2">
                                    <small class="text-muted">Project: {{ $discussion->task->project->title }}</small><br>
                                    <small class="text-muted">Task: {{ $discussion->task->title }}</small>
                                </div>
                                <div class="message-bubble">
                                    {{ $discussion->comment }}
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        @if($discussion->file_path)
                                            <span class="file-attachment">
                                                <i class="fas fa-paperclip me-1"></i>File Attached
                                            </span>
                                        @endif
                                    </div>
                                    <span class="text-muted small">
                                        <i class="fas fa-calendar-alt me-1"></i>
                                        {{ $discussion->created_at->format('M d, Y') }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center p-5 text-muted">
                            <i class="fas fa-comment-slash fa-3x mb-3 opacity-50"></i>
                            <p class="mb-0">No recent discussions found</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Team Chat Messages -->
    <div class="row mb-5">
        <div class="col-lg-8 mb-4">
            <div class="content-card slide-in" style="animation-delay: 0.6s;">
                <div class="card-header-modern">
                    <i class="fas fa-users"></i>
                    Recent Team Chat Messages
                </div>
                <div class="card-body p-0">
                    @if($receivedMessages->count() > 0)
                        @foreach($receivedMessages as $message)
                            <div class="list-item-modern">
                                <div class="message-bubble mb-3">
                                    {{ $message->message }}
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center gap-2">
                                        @if($message->attachment)
                                            <span class="file-attachment">
                                                <i class="fas fa-paperclip me-1"></i>Attachment
                                            </span>
                                        @endif
                                        <span class="sender-tag">
                                            <i class="fas fa-user me-1"></i>
                                            {{ $message->sender->name }}
                                        </span>
                                    </div>
                                    <span class="text-muted small">
                                        <i class="fas fa-calendar-alt me-1"></i>
                                        {{ $message->created_at->format('M d, Y') }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center p-5 text-muted">
                            <i class="fas fa-comment-slash fa-3x mb-3 opacity-50"></i>
                            <p class="mb-0">No recent messages found</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Task Summary with Progress Circle -->
        <div class="col-lg-4 mb-4">
            <div class="glass-card slide-in" style="animation-delay: 0.7s;">
                <div class="gradient-card" style="background: var(--dark-gradient);">
                    <div class="card-body text-center p-4">
                        @php
                            $percentage = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
                        @endphp
                        <div class="progress-ring">
                            <div class="progress-ring-bg" style="--progress: {{ $percentage * 3.6 }}deg;">
                                <div class="progress-ring-inner">
                                    {{ $percentage }}%
                                </div>
                            </div>
                        </div>
                        <h5 class="card-title mb-4 fw-bold">Task Completion</h5>
                        <div class="row text-center">
                            <div class="col-6">
                                <div class="stat-number" style="font-size: 2rem;">{{ $totalTasks }}</div>
                                <small class="stat-label" style="font-size: 0.8rem;">Total Tasks</small>
                            </div>
                            <div class="col-6">
                                <div class="stat-number" style="font-size: 2rem;">{{ $completedTasks }}</div>
                                <small class="stat-label" style="font-size: 0.8rem;">Completed</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Font Awesome for icons -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>

<script>
    // Enhanced animations
    document.addEventListener('DOMContentLoaded', function() {
        // Staggered animation for cards
        const cards = document.querySelectorAll('.slide-in');
        cards.forEach((card, index) => {
            const delay = parseFloat(card.style.animationDelay) || (index * 0.1);
            card.style.animationDelay = `${delay}s`;
        });

        // Smooth hover effects for glass cards
        const glassCards = document.querySelectorAll('.glass-card');
        glassCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-8px) scale(1.02)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });

        // Add floating animation restart
        setInterval(() => {
            const elements = document.querySelectorAll('.floating-element');
            elements.forEach(el => {
                el.style.animation = 'none';
                el.offsetHeight; // Trigger reflow
                el.style.animation = null;
            });
        }, 30000);
    });
</script>

@endsection