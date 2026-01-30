@extends('superadmin.layout.app')

@section('title', 'Apex Task - Discussion')

@push('styles')
<style>
    .discussion-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 2rem;
    }

    .header-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: 0 20px 40px rgba(102, 126, 234, 0.3);
    }

    .header-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin: 0;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .header-subtitle {
        opacity: 0.9;
        margin-top: 0.5rem;
        font-size: 1.1rem;
    }

    .search-container {
        position: relative;
        margin-bottom: 2rem;
    }

    .search-input {
        width: 100%;
        padding: 1rem 1rem 1rem 3rem;
        border: 2px solid #e2e8f0;
        border-radius: 15px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: white;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    }

    .search-input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1), 0 8px 16px rgba(0,0,0,0.1);
        transform: translateY(-2px);
    }

    .search-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #64748b;
        font-size: 1.2rem;
    }

    .users-grid {
        display: grid;
        gap: 1rem;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    }

    .user-card {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        border: 1px solid #f1f5f9;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .user-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #667eea, #764ba2);
    }

    .user-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.15);
        border-color: #667eea;
    }

    .user-info {
        display: flex;
        align-items: center;
        margin-bottom: 1rem;
    }

    .user-avatar {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea, #764ba2);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1.5rem;
        margin-right: 1rem;
        box-shadow: 0 4px 8px rgba(102, 126, 234, 0.3);
    }

    .user-details h5 {
        margin: 0;
        font-size: 1.2rem;
        font-weight: 600;
        color: #1e293b;
    }

    .user-role {
        display: inline-block;
        background: #f1f5f9;
        color: #475569;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
        margin-top: 0.25rem;
    }

    .user-role.admin {
        background: #fee2e2;
        color: #dc2626;
    }

    .user-role.manager {
        background: #fef3c7;
        color: #d97706;
    }

    .user-role.user {
        background: #dbeafe;
        color: #2563eb;
    }

    .user-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid #f1f5f9;
    }

    .user-email {
        color: #64748b;
        font-size: 0.9rem;
    }

    .user-id {
        background: #f8fafc;
        color: #475569;
        padding: 0.25rem 0.5rem;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .chat-button {
        width: 100%;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border: none;
        padding: 0.75rem 1rem;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        text-align: center;
        margin-top: 1rem;
    }

    .chat-button:hover {
        background: linear-gradient(135deg, #5a67d8, #6b46c1);
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(102, 126, 234, 0.4);
        color: white;
        text-decoration: none;
    }

    .no-results {
        text-align: center;
        padding: 3rem;
        color: #64748b;
    }

    .no-results-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        padding: 1.5rem;
        border-radius: 16px;
        text-align: center;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        border: 1px solid #f1f5f9;
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        color: #667eea;
    }

    .stat-label {
        color: #64748b;
        font-size: 0.9rem;
        margin-top: 0.5rem;
    }

    .loading-spinner {
        display: none;
        text-align: center;
        padding: 2rem;
    }

    .spinner {
        width: 40px;
        height: 40px;
        border: 4px solid #f3f4f6;
        border-top: 4px solid #667eea;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin: 0 auto;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    @media (max-width: 768px) {
        .discussion-container {
            padding: 1rem;
        }
        
        .header-title {
            font-size: 2rem;
        }
        
        .users-grid {
            grid-template-columns: 1fr;
        }
        
        .stats-container {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>
@endpush

@section('content')
<div class="discussion-container">
    <!-- Header Section -->
    <div class="header-section">
        <h1 class="header-title">💬 Discussion Center</h1>
        <p class="header-subtitle">Connect and chat with users across your organization</p>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-number">{{ $users->count() }}</div>
            <div class="stat-label">Total Users</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $users->where('role.role_name', 'admin')->count() }}</div>
            <div class="stat-label">Admins</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $users->where('role.role_name', 'manager')->count() }}</div>
            <div class="stat-label">Managers</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $users->where('role.role_name', 'employee')->count() }}</div>
            <div class="stat-label">Employee</div>
        </div>
    </div>

    <!-- Search Section -->
    <div class="search-container">
        <i class="fas fa-search search-icon"></i>
        <input 
            type="text" 
            class="search-input" 
            placeholder="🔍 Search users by name, email, role, or ID..." 
            onkeyup="searchUser(this.value)"
            autocomplete="off"
        >
    </div>

    <!-- Users Grid -->
    <div class="users-grid" id="userList">
        @foreach ($users as $user)
            <div class="user-card" data-search="{{ strtolower($user->name . ' ' . $user->email . ' ' . $user->role->role_name . ' ' . $user->id) }}">
                <div class="user-info">
                    <div class="user-avatar">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                    <div class="user-details">
                        <h5>{{ $user->name }}</h5>
                        <span class="user-role {{ strtolower($user->role->role_name) }}">
                            {{ $user->role->role_name }}
                        </span>
                    </div>
                </div>
                
                <div class="user-meta">
                    <div class="user-email">{{ $user->email }}</div>
                    <div class="user-id">ID: {{ $user->id }}</div>
                </div>
                
                <a href="{{ route('superadmin.discussion.message', encrypt($user->id)) }}" class="chat-button">
                    💬 Start Chat
                </a>
            </div>
        @endforeach
    </div>

    <!-- No Results Message -->
    <div class="no-results" id="noResults" style="display: none;">
        <div class="no-results-icon">🔍</div>
        <h3>No users found</h3>
        <p>Try adjusting your search criteria</p>
    </div>

    <!-- Loading Spinner -->
    <div class="loading-spinner" id="loadingSpinner">
        <div class="spinner"></div>
        <p>Searching users...</p>
    </div>
</div>

<script>
    let searchTimeout;
    
    function searchUser(value) {
        // Clear previous timeout
        clearTimeout(searchTimeout);
        
        // Show loading spinner for longer searches
        if (value.length > 0) {
            document.getElementById('loadingSpinner').style.display = 'block';
        }
        
        // Debounce search
        searchTimeout = setTimeout(() => {
            performSearch(value);
            document.getElementById('loadingSpinner').style.display = 'none';
        }, 300);
    }
    
    function performSearch(value) {
        const input = value.toLowerCase().trim();
        const userCards = document.querySelectorAll('.user-card');
        const noResults = document.getElementById('noResults');
        let visibleCount = 0;
        
        userCards.forEach(card => {
            const searchData = card.getAttribute('data-search');
            const isVisible = searchData.includes(input);
            
            if (isVisible) {
                card.style.display = 'block';
                card.style.animation = 'fadeIn 0.3s ease';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });
        
        // Show/hide no results message
        if (visibleCount === 0 && input.length > 0) {
            noResults.style.display = 'block';
        } else {
            noResults.style.display = 'none';
        }
        
        // Update stats
        updateSearchStats(visibleCount, userCards.length);
    }
    
    function updateSearchStats(visible, total) {
        // You can add dynamic stats updating here if needed
        console.log(`Showing ${visible} of ${total} users`);
    }
    
    // Add fade-in animation
    document.addEventListener('DOMContentLoaded', function() {
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }
        `;
        document.head.appendChild(style);
    });
</script>
@endsection