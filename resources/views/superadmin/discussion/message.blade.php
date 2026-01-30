@extends('superadmin.layout.app')

@section('title', 'Apex Task - Discussion Messages')

@push('styles')
<style>
    .chat-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 1rem;
        height: calc(100vh - 120px);
        display: flex;
        flex-direction: column;
    }

    .chat-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px 20px 0 0;
        padding: 1.5rem 2rem;
        color: white;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 4px 20px rgba(102, 126, 234, 0.3);
        position: relative;
        overflow: hidden;
    }

    .chat-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="white" opacity="0.1"><path d="M0,0v46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1547,8.23,1500,25V0Z"/></svg>') repeat-x;
        background-size: 1000px 100px;
        animation: wave 20s linear infinite;
    }

    @keyframes wave {
        0% { transform: translateX(0); }
        100% { transform: translateX(-1000px); }
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 1rem;
        position: relative;
        z-index: 1;
    }

    .user-avatar {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.5rem;
        border: 3px solid rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(10px);
    }

    .user-details h5 {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 600;
    }

    .user-status {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        opacity: 0.9;
        font-size: 0.9rem;
    }

    .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #10b981;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }


    .messages-container {
        flex: 1;
        background: #f8fafc;
        padding: 2rem;
        overflow-y: auto;
        border-left: 1px solid #e2e8f0;
        border-right: 1px solid #e2e8f0;
        position: relative;
        scroll-behavior: smooth;
    }

    .messages-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: 
            radial-gradient(circle at 20% 20%, rgba(102, 126, 234, 0.05) 0%, transparent 50%),
            radial-gradient(circle at 80% 80%, rgba(118, 75, 162, 0.05) 0%, transparent 50%);
        pointer-events: none;
    }

    .message-bubble {
        max-width: 70%;
        margin-bottom: 1.5rem;
        animation: slideIn 0.3s ease;
        position: relative;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .message-own {
        margin-left: auto;
    }

    .message-other {
        margin-right: auto;
    }

    .message-content {
        padding: 1.2rem 1.5rem;
        border-radius: 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        position: relative;
        backdrop-filter: blur(10px);
    }

    .message-own .message-content {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border-bottom-right-radius: 8px;
    }

    .message-other .message-content {
        background: white;
        color: #1e293b;
        border-bottom-left-radius: 8px;
        border: 1px solid #e2e8f0;
    }

    .message-sender {
        font-weight: 600;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
    }

    .message-own .message-sender {
        color: rgba(255, 255, 255, 0.9);
    }

    .message-other .message-sender {
        color: #667eea;
    }

    .message-text {
        line-height: 1.5;
        word-wrap: break-word;
        margin-bottom: 0.5rem;
    }

    .message-attachment {
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid rgba(255, 255, 255, 0.2);
    }

    .message-other .message-attachment {
        border-top-color: #e2e8f0;
    }

    .attachment-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 15px;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .message-own .attachment-btn {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .message-own .attachment-btn:hover {
        background: rgba(255, 255, 255, 0.3);
        color: white;
        transform: translateY(-2px);
    }

    .message-other .attachment-btn {
        background: #f1f5f9;
        color: #667eea;
        border: 1px solid #e2e8f0;
    }

    .message-other .attachment-btn:hover {
        background: #667eea;
        color: white;
        transform: translateY(-2px);
    }

    .message-time {
        font-size: 0.75rem;
        margin-top: 0.5rem;
        text-align: right;
    }

    .message-own .message-time {
        color: rgba(255, 255, 255, 0.7);
    }

    .message-other .message-time {
        color: #64748b;
    }

    .chat-input-container {
        background: white;
        padding: 1.5rem 2rem;
        border-radius: 0 0 20px 20px;
        border: 1px solid #e2e8f0;
        border-top: none;
        box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.1);
    }

    .chat-input-form {
        display: flex;
        gap: 1rem;
        align-items: flex-end;
    }

    .message-input {
        flex: 1;
        border: 2px solid #e2e8f0;
        border-radius: 25px;
        padding: 1rem 1.5rem;
        font-size: 1rem;
        transition: all 0.3s ease;
        resize: none;
        min-height: 50px;
        max-height: 120px;
    }

    .message-input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .file-input-wrapper {
        position: relative;
        overflow: hidden;
        display: inline-block;
    }

    .file-input {
        position: absolute;
        left: -9999px;
    }

    .file-input-label {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 50px;
        height: 50px;
        background: #f1f5f9;
        border: 2px solid #e2e8f0;
        border-radius: 50%;
        cursor: pointer;
        transition: all 0.3s ease;
        color: #667eea;
    }

    .file-input-label:hover {
        background: #667eea;
        color: white;
        transform: scale(1.1);
    }

    .send-btn {
        background: linear-gradient(135deg, #667eea, #764ba2);
        border: none;
        color: white;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        font-size: 1.2rem;
    }

    .send-btn:hover {
        transform: scale(1.1);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
    }

    .send-btn:active {
        transform: scale(0.95);
    }

    .file-preview {
        margin-top: 0.5rem;
        padding: 0.5rem;
        background: #f1f5f9;
        border-radius: 10px;
        font-size: 0.85rem;
        color: #64748b;
        display: none;
    }

    .typing-indicator {
        display: none;
        padding: 1rem;
        color: #64748b;
        font-style: italic;
        font-size: 0.9rem;
    }

    .typing-dots {
        display: inline-block;
        animation: typing 1.5s infinite;
    }

    @keyframes typing {
        0%, 60%, 100% { opacity: 0; }
        30% { opacity: 1; }
    }

    /* Scrollbar Styling */
    .messages-container::-webkit-scrollbar {
        width: 6px;
    }

    .messages-container::-webkit-scrollbar-track {
        background: #f1f5f9;
    }

    .messages-container::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 3px;
    }

    .messages-container::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .chat-container {
            padding: 0.5rem;
            height: calc(100vh - 80px);
        }
        
        .chat-header {
            padding: 1rem;
            border-radius: 15px 15px 0 0;
        }
        
        .user-avatar {
            width: 50px;
            height: 50px;
            font-size: 1.2rem;
        }
        
        .user-details h5 {
            font-size: 1.2rem;
        }
        
        .messages-container {
            padding: 1rem;
        }
        
        .message-bubble {
            max-width: 85%;
        }
        
        .chat-input-container {
            padding: 1rem;
        }
        
        .chat-input-form {
            gap: 0.5rem;
        }
    }

    /* Dark mode support */
    @media (prefers-color-scheme: dark) {
        .messages-container {
            background: #1e293b;
        }
        
        .message-other .message-content {
            background: #334155;
            color: #f1f5f9;
            border-color: #475569;
        }
        
        .chat-input-container {
            background: #334155;
            border-color: #475569;
        }
        
        .message-input {
            background: #1e293b;
            color: #f1f5f9;
            border-color: #475569;
        }
    }
</style>
@endpush

@section('content')
<div class="chat-container">
    <!-- Chat Header -->
    <div class="chat-header">
        <div class="user-info">
            <div class="user-avatar">
                {{ strtoupper(substr($chatUser->name, 0, 2)) }}
            </div>
            <div class="user-details">
                <h5>{{ $chatUser->name }}</h5>
                <div class="user-status">
                    <span class="status-dot"></span>
                    <span>{{ $chatUser->role->role_name}}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Messages Container -->
    <div class="messages-container" id="messagesContainer">
        @foreach ($messages as $msg)
            <div class="message-bubble {{ $msg->sender_id == Auth::id() ? 'message-own' : 'message-other' }}">
                <div class="message-content">
                    <div class="message-sender">{{ $msg->sender->name }}</div>
                    <div class="message-text">{{ $msg->message }}</div>
                    
                    @if ($msg->file_path)
                        <div class="message-attachment">
                            <a href="{{ asset('storage/' . $msg->file_path) }}" target="_blank" class="attachment-btn">
                                <i class="fas fa-paperclip"></i>
                                <span>View Attachment</span>
                            </a>
                        </div>
                    @endif
                    
                    <div class="message-time">{{ $msg->created_at->diffforHumans() }}</div>
                </div>
            </div>
        @endforeach
        
        <div class="typing-indicator" id="typingIndicator">
            <span class="typing-dots">{{ $chatUser->name }} is typing...</span>
        </div>
    </div>

    <!-- Chat Input -->
    <div class="chat-input-container">
        <form method="POST" action="{{ route('superadmin.discussion.sendMessage', $chatUser->id) }}" 
              enctype="multipart/form-data" class="chat-input-form" id="chatForm">
            @csrf
            <textarea name="message" class="message-input" placeholder="💬 Type your message..." 
                     rows="1" id="messageInput" required></textarea>
            
            <div class="file-input-wrapper">
                <input type="file" name="file_path" class="file-input" id="fileInput" accept="*/*">
                <label for="fileInput" class="file-input-label" title="Attach File">
                    <i class="fas fa-paperclip"></i>
                </label>
            </div>
            
            <button type="submit" class="send-btn" title="Send Message">
                <i class="fas fa-paper-plane"></i>
            </button>
        </form>
        
        <div class="file-preview" id="filePreview"></div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const messagesContainer = document.getElementById('messagesContainer');
    const messageInput = document.getElementById('messageInput');
    const fileInput = document.getElementById('fileInput');
    const filePreview = document.getElementById('filePreview');
    const chatForm = document.getElementById('chatForm');
    
    // Auto-scroll to bottom
    function scrollToBottom() {
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }
    
    // Initial scroll to bottom
    scrollToBottom();
    
    // Auto-resize textarea
    messageInput.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = Math.min(this.scrollHeight, 120) + 'px';
    });
    
    // Handle Enter key (send on Enter, new line on Shift+Enter)
    messageInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            if (this.value.trim()) {
                chatForm.submit();
            }
        }
    });
    
    // File input preview
    fileInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            filePreview.innerHTML = `
                <i class="fas fa-file"></i>
                <span>${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)</span>
                <button type="button" onclick="clearFile()" style="margin-left: 10px; background: none; border: none; color: #ef4444;">
                    <i class="fas fa-times"></i>
                </button>
            `;
            filePreview.style.display = 'block';
        } else {
            filePreview.style.display = 'none';
        }
    });
    
    // Smooth scrolling for new messages
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.type === 'childList' && mutation.addedNodes.length > 0) {
                scrollToBottom();
            }
        });
    });
    
    observer.observe(messagesContainer, {
        childList: true,
        subtree: true
    });
});

function clearFile() {
    document.getElementById('fileInput').value = '';
    document.getElementById('filePreview').style.display = 'none';
}

// Typing indicator simulation (you can integrate with real-time features)
let typingTimer;
document.getElementById('messageInput').addEventListener('input', function() {
    // Show typing indicator logic here
    clearTimeout(typingTimer);
    typingTimer = setTimeout(function() {
        // Hide typing indicator
    }, 1000);
});
</script>
@endsection