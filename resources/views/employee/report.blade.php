@extends('employee.layout.app')

@section('title', 'Apex Task - Employee Dashboard')

@push('styles')
    <style>
        .performance-dashboard {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        .user-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 24px;
            padding: 2.5rem;
            margin-bottom: 2rem;
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.3);
        }

        .user-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="white" opacity="0.1"><path d="M0,0v46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1547,8.23,1500,25V0Z"/></svg>') repeat-x;
            background-size: 2000px 100px;
            animation: wave 25s linear infinite;
        }

        @keyframes wave {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-2000px);
            }
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 2rem;
            position: relative;
            z-index: 1;
        }

        .user-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            font-weight: 700;
            border: 4px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .user-details h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .user-subtitle {
            opacity: 0.9;
            font-size: 1.2rem;
            margin-top: 0.5rem;
        }

        .performance-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.8);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--gradient);
        }

        .stat-card.projects::before {
            --gradient: linear-gradient(90deg, #667eea, #764ba2);
        }

        .stat-card.tasks::before {
            --gradient: linear-gradient(90deg, #f093fb, #f5576c);
        }

        .stat-card.completed::before {
            --gradient: linear-gradient(90deg, #4facfe, #00f2fe);
        }

        .stat-card.pending::before {
            --gradient: linear-gradient(90deg, #43e97b, #38f9d7);
        }

        .stat-card.discussions::before {
            --gradient: linear-gradient(90deg, #fa709a, #fee140);
        }

        .stat-card.files::before {
            --gradient: linear-gradient(90deg, #a8edea, #fed6e3);
        }

        .stat-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: white;
            background: var(--gradient);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
        }

        .stat-label {
            color: #64748b;
            font-size: 1.1rem;
            font-weight: 600;
            margin-top: 0.5rem;
        }

        .stat-change {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            font-weight: 600;
            margin-top: 1rem;
        }

        .change-positive {
            color: #10b981;
        }

        .change-negative {
            color: #ef4444;
        }

        .change-neutral {
            color: #64748b;
        }

        .performance-overview {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .progress-section {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .section-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .progress-item {
            margin-bottom: 2rem;
        }

        .progress-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.8rem;
        }

        .progress-label {
            font-weight: 600;
            color: #374151;
        }

        .progress-value {
            font-weight: 700;
            color: #667eea;
        }

        .progress-bar-container {
            background: #f1f5f9;
            border-radius: 12px;
            height: 12px;
            overflow: hidden;
            position: relative;
        }

        .progress-bar {
            height: 100%;
            border-radius: 12px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            transition: width 1s ease;
            position: relative;
        }

        .progress-bar::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            animation: shimmer 2s infinite;
        }

        @keyframes shimmer {
            0% {
                transform: translateX(-100%);
            }

            100% {
                transform: translateX(100%);
            }
        }

        .achievement-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .badge {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 4px 8px rgba(102, 126, 234, 0.3);
        }

        .activity-timeline {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .timeline-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .timeline-item:last-child {
            border-bottom: none;
        }

        .timeline-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            flex-shrink: 0;
        }

        .timeline-content {
            flex: 1;
        }

        .timeline-title {
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.25rem;
        }

        .timeline-subtitle {
            font-size: 0.85rem;
            color: #64748b;
        }

        .performance-score {
            text-align: center;
            margin-bottom: 2rem;
        }

        .score-circle {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: conic-gradient(from 0deg, #667eea 0deg, #764ba2 var(--percentage), #f1f5f9 var(--percentage));
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            position: relative;
        }

        .score-circle::before {
            content: '';
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: white;
            position: absolute;
        }

        .score-text {
            font-size: 2rem;
            font-weight: 800;
            color: #667eea;
            position: relative;
            z-index: 1;
        }

        .score-label {
            color: #64748b;
            font-weight: 600;
        }

        @media (max-width: 1024px) {
            .performance-overview {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .performance-dashboard {
                padding: 1rem;
            }

            .user-header {
                padding: 1.5rem;
            }

            .user-profile {
                flex-direction: column;
                text-align: center;
                gap: 1rem;
            }

            .user-avatar {
                width: 100px;
                height: 100px;
                font-size: 2.5rem;
            }

            .user-details h1 {
                font-size: 2rem;
            }

            .performance-stats {
                grid-template-columns: 1fr;
            }

            .stat-card {
                padding: 1.5rem;
            }
        }

        .floating-action {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            text-decoration: none;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .floating-action:hover {
            transform: scale(1.1);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.5);
            color: white;
        }
    </style>
@endpush

@section('content')
    <div class="performance-dashboard">
        <!-- User Header -->
        <div class="user-header">
            <div class="user-profile">
                <div class="user-avatar">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <div class="user-details">
                    <h1>{{ $user->name }}</h1>
                    <div class="user-subtitle">📊 Performance Overview & Analytics</div>
                </div>
                <div class="user-actions">
                    <a href="{{ route('admin.users.show') }}" class="btn btn-secondary">Back</a>
                </div>
            </div>
        </div>

        <!-- Performance Statistics -->
        <div class="performance-stats">
            <div class="stat-card projects">
                <div class="stat-header">
                    <div class="stat-icon" style="--gradient: linear-gradient(135deg, #667eea, #764ba2);">
                        <i class="fas fa-project-diagram"></i>
                    </div>
                </div>
                <div class="stat-number" style="--gradient: linear-gradient(135deg, #667eea, #764ba2);">
                    {{ $user->projects->count() }}
                </div>
                <div class="stat-label">Projects Involved</div>
                <div class="stat-change change-positive">
                    <i class="fas fa-arrow-up"></i>
                    <span>Active participation</span>
                </div>
            </div>

            <div class="stat-card tasks">
                <div class="stat-header">
                    <div class="stat-icon" style="--gradient: linear-gradient(135deg, #f093fb, #f5576c);">
                        <i class="fas fa-tasks"></i>
                    </div>
                </div>
                <div class="stat-number" style="--gradient: linear-gradient(135deg, #f093fb, #f5576c);">
                    {{ $totalTasks }}
                </div>
                <div class="stat-label">Tasks Assigned</div>
                <div class="stat-change change-neutral">
                    <i class="fas fa-minus"></i>
                    <span>Total workload</span>
                </div>
            </div>

            <div class="stat-card completed">
                <div class="stat-header">
                    <div class="stat-icon" style="--gradient: linear-gradient(135deg, #4facfe, #00f2fe);">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                <div class="stat-number" style="--gradient: linear-gradient(135deg, #4facfe, #00f2fe);">
                    {{ $completedTasks }}
                </div>
                <div class="stat-label">Tasks Completed</div>
                <div class="stat-change change-positive">
                    <i class="fas fa-arrow-up"></i>
                    <span>{{ $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0 }}% completion rate</span>
                </div>
            </div>

            <div class="stat-card pending">
                <div class="stat-header">
                    <div class="stat-icon" style="--gradient: linear-gradient(135deg, #43e97b, #38f9d7);">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
                <div class="stat-number" style="--gradient: linear-gradient(135deg, #43e97b, #38f9d7);">
                    {{ $pendingTasks }}
                </div>
                <div class="stat-label">Tasks Pending</div>
                <div class="stat-change {{ $pendingTasks > 0 ? 'change-negative' : 'change-positive' }}">
                    <i class="fas fa-{{ $pendingTasks > 0 ? 'exclamation-triangle' : 'check' }}"></i>
                    <span>{{ $pendingTasks > 0 ? 'Needs attention' : 'All caught up!' }}</span>
                </div>
            </div>

            <div class="stat-card discussions">
                <div class="stat-header">
                    <div class="stat-icon" style="--gradient: linear-gradient(135deg, #fa709a, #fee140);">
                        <i class="fas fa-comments"></i>
                    </div>
                </div>
                <div class="stat-number" style="--gradient: linear-gradient(135deg, #fa709a, #fee140);">
                    {{ $discussions }}
                </div>
                <div class="stat-label">Comments Made</div>
                <div class="stat-change change-positive">
                    <i class="fas fa-arrow-up"></i>
                    <span>Active communicator</span>
                </div>
            </div>

            <div class="stat-card files">
                <div class="stat-header">
                    <div class="stat-icon" style="--gradient: linear-gradient(135deg, #a8edea, #fed6e3);">
                        <i class="fas fa-file-upload"></i>
                    </div>
                </div>
                <div class="stat-number" style="--gradient: linear-gradient(135deg, #a8edea, #fed6e3);">
                    {{ $filesUploaded }}
                </div>
                <div class="stat-label">Files Uploaded</div>
                <div class="stat-change change-positive">
                    <i class="fas fa-arrow-up"></i>
                    <span>Resource contributor</span>
                </div>
            </div>
        </div>

        <!-- Performance Overview -->
        <div class="performance-overview">
            <div class="progress-section">
                <div class="section-title">
                    <div class="section-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <span>Performance Metrics</span>
                </div>

                <div class="progress-item">
                    <div class="progress-header">
                        <span class="progress-label">Task Completion Rate</span>
                        <span
                            class="progress-value">{{ $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0 }}%</span>
                    </div>
                    <div class="progress-bar-container">
                        <div class="progress-bar"
                            style="width: {{ $totalTasks > 0 ? ($completedTasks / $totalTasks) * 100 : 0 }}%"></div>
                    </div>
                </div>

                <div class="progress-item">
                    <div class="progress-header">
                        <span class="progress-label">Project Involvement</span>
                        <span class="progress-value">{{ $user->projects->count() > 0 ? 'High' : 'Low' }}</span>
                    </div>
                    <div class="progress-bar-container">
                        <div class="progress-bar" style="width: {{ min($user->projects->count() * 20, 100) }}%"></div>
                    </div>
                </div>

                <div class="progress-item">
                    <div class="progress-header">
                        <span class="progress-label">Communication Activity</span>
                        <span
                            class="progress-value">{{ $discussions > 10 ? 'Excellent' : ($discussions > 5 ? 'Good' : 'Moderate') }}</span>
                    </div>
                    <div class="progress-bar-container">
                        <div class="progress-bar" style="width: {{ min($discussions * 5, 100) }}%"></div>
                    </div>
                </div>

                <div class="achievement-badges">
                    @if ($completedTasks > 0)
                        <div class="badge">
                            <i class="fas fa-trophy"></i>
                            <span>Task Completer</span>
                        </div>
                    @endif
                    @if ($discussions > 5)
                        <div class="badge">
                            <i class="fas fa-comments"></i>
                            <span>Active Communicator</span>
                        </div>
                    @endif
                    @if ($filesUploaded > 0)
                        <div class="badge">
                            <i class="fas fa-upload"></i>
                            <span>Resource Contributor</span>
                        </div>
                    @endif
                    @if ($user->projects->count() > 1)
                        <div class="badge">
                            <i class="fas fa-users"></i>
                            <span>Team Player</span>
                        </div>
                    @endif
                </div>
            </div>

            <div class="activity-timeline">
                <div class="section-title">
                    <div class="section-icon">
                        <i class="fas fa-history"></i>
                    </div>
                    <span>Performance Score</span>
                </div>

                <div class="performance-score">
                    <div class="score-circle"
                        style="--percentage: {{ $totalTasks > 0 ? ($completedTasks / $totalTasks) * 360 : 0 }}deg">
                        <div class="score-text">{{ $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0 }}%
                        </div>
                    </div>
                    <div class="score-label">Overall Performance</div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <div class="timeline-title">Projects</div>
                        <div class="timeline-subtitle">Involved in {{ $user->projects->count() }}
                            project{{ $user->projects->count() != 1 ? 's' : '' }}</div>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <div class="timeline-title">Tasks</div>
                        <div class="timeline-subtitle">{{ $completedTasks }}/{{ $totalTasks }} completed</div>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <div class="timeline-title">Engagement</div>
                        <div class="timeline-subtitle">{{ $discussions }} comments, {{ $filesUploaded }} files</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animate progress bars on page load
            const progressBars = document.querySelectorAll('.progress-bar');
            progressBars.forEach((bar, index) => {
                setTimeout(() => {
                    bar.style.width = bar.style.width;
                }, index * 200);
            });

            // Animate stat numbers
            const statNumbers = document.querySelectorAll('.stat-number');
            statNumbers.forEach(stat => {
                const target = parseInt(stat.textContent);
                let current = 0;
                const increment = target / 50;
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }
                    stat.textContent = Math.floor(current);
                }, 30);
            });

            // Add hover effects to stat cards
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-8px) scale(1.02)';
                });

                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });
        });
    </script>
@endsection