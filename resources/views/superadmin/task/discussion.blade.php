@extends('superadmin.layout.app')

@section('title', 'Apex Task - Task Discussion')

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">

                <!-- Header Section -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary rounded-circle p-3 me-3">
                            <i class="fas fa-project-diagram text-white"></i>
                        </div>
                        <div>
                            <h2 class="mb-0 text-dark fw-bold">Task #{{ $task->id }} - {{ $task->title }}</h2>
                            <h3 class="text-gradient-primary mb-0"> Project -
                                {{ $task->project->title ?? 'No Project' }} #{{ $task->project->id }} </h3>
                            <p class="text-muted mb-0">Discussion for the project Task</p>
                        </div>
                    </div>
                    <div>
                        <a href="{{ route('admin.tasks.index', encrypt($task->project_id)) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Back to Task List
                        </a>
                    </div>
                </div>

                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb bg-light rounded px-3 py-2">
                        <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Project</a></li>
                        <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Task</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Task Dicussion</li>
                    </ol>
                </nav>

                <!-- Alert Messages -->
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-4 mb-4"
                        role="alert">
                        <div class="d-flex align-items-center">
                            <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3">
                                <i class="fas fa-check-circle text-success"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="alert-heading mb-1 fw-semibold">Success!</h6>
                                <p class="mb-0">{{ session('success') }}</p>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-4 mb-4"
                        role="alert">
                        <div class="d-flex align-items-center">
                            <div class="bg-danger bg-opacity-10 rounded-circle p-2 me-3">
                                <i class="fas fa-exclamation-triangle text-danger"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="alert-heading mb-1 fw-semibold">Error!</h6>
                                <p class="mb-0">{{ session('error') }}</p>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-warning alert-dismissible fade show shadow-sm border-0 rounded-4 mb-4"
                        role="alert">
                        <div class="d-flex align-items-start">
                            <div class="bg-warning bg-opacity-10 rounded-circle p-2 me-3 mt-1">
                                <i class="fas fa-exclamation-circle text-warning"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="alert-heading mb-2 fw-semibold">Please fix the following errors:</h6>
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li class="mb-1">{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                @endif

                <div class="card shadow-lg rounded-4 overflow-hidden">
                    <div class="card-header bg-white p-4 d-flex justify-content-between align-items-center border-bottom">
                        <div>
                            <h5 class="fw-bold mb-1 text-dark">Task Details</h5>
                            <p class="mb-0 text-muted">Start Date: <span
                                    class="fw-semibold">{{ $task->start_date ?? '-' }}</span> | Created: <span
                                    class="fw-semibold">{{ $task->created_at->format('d M Y') }}</span></p>
                        </div>
                        <div class="d-flex gap-2">
                            @php
                                $priorityColors = ['High' => 'danger', 'Medium' => 'warning', 'Low' => 'info'];
                                $priorityText = ucfirst($task->priority);
                                $priorityBadgeClass = 'bg-' . ($priorityColors[$task->priority] ?? 'secondary');
                            @endphp
                            <span class="badge rounded-pill py-2 px-3 {{ $priorityBadgeClass }}">{{ $priorityText }}
                                Priority</span>

                            @php
                                $statusColors = [
                                    'Ongoing' => 'info',
                                    'Pending' => 'warning',
                                    'Done' => 'success',
                                    'Hold' => 'secondary',
                                ];
                                $statusText = ucwords(str_replace('_', ' ', $task->status));
                                $statusBadgeClass = 'bg-' . ($statusColors[$task->status] ?? 'dark');
                            @endphp
                            <span class="badge rounded-pill py-2 px-3 {{ $statusBadgeClass }}">{{ $statusText }}</span>
                        </div>
                    </div>

                   <div class="card-body p-4 bg-light" style="max-height: 500px; overflow-y: auto;"
                        id="chatBox">
                        @forelse($discussions as $reply)
                            <div
                                class="d-flex {{ $reply->user_id == Auth::id() ? 'justify-content-end' : 'justify-content-start' }} mb-3">
                                   <div class="p-3 rounded-3 shadow-sm {{ $reply->user_id == Auth::id() ? 'bg-success text-white' : 'bg-info text-light' }}"
                                    style="max-width: 70%;">
                                    <strong class="d-block mb-1">{{ $reply->user->name }}</strong>
                                    <div>{{ $reply->comment }}</div>
                                    @if ($reply->file_path)
                                        <div class="mt-2">
                                            <a href="{{ asset('storage/' . $reply->file_path) }}" target="_blank"
                                                class="btn btn-sm {{ $reply->user_id == Auth::id() ? 'btn-outline-light' : 'btn-outline-primary' }} rounded-pill">
                                                <i class="fas fa-paperclip me-1"></i> View Attachment
                                            </a>
                                        </div>
                                    @endif
                                    <small
                                        class="d-block mt-1 {{ $reply->user_id == Auth::id() ? 'text-white-50' : 'text-muted' }} text-end">{{ $reply->created_at->format('d M Y, h:i A') }}</small>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted my-4">
                                <i class="fas fa-info-circle fa-2x d-block mb-2"></i>
                                <h6 class="mb-0 fw-bold">No Discussion yet.</h6>
                            </div>
                        @endforelse
                    </div>

                    <div class="card-footer bg-white p-4">
                        <form action="{{ route('superadmin.tasks.storeDiscussion', $task->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="row g-3 align-items-end">
                                <div class="col-md-9">
                                    <label for="message" class="form-label fw-bold text-muted">Your Message</label>
                                    <textarea name="comment" id="message" rows="2" class="form-control rounded-3 shadow-sm"
                                        placeholder="Type your message..." required></textarea>
                                </div>
                                <div class="col-md-2">
                                    <label for="attachment" class="form-label fw-bold text-muted">Attachment</label>
                                    <input type="file" name="file_path" id="attachment"
                                        class="form-control rounded-pill shadow-sm form-control-sm">
                                </div>
                                <div class="col-md-1 d-grid">
                                    <button class="btn btn-primary btn-lg rounded-pill" type="submit">
                                        <i class="fas fa-paper-plane"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <style>
        .text-gradient-primary {
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        #chatBox::-webkit-scrollbar {
            width: 6px;
        }

        #chatBox::-webkit-scrollbar-thumb {
            background-color: #ccc;
            border-radius: 10px;
        }

        .form-control.rounded-3,
        .form-select.rounded-3 {
            border-radius: .75rem !important;
        }

        .form-control.rounded-pill,
        .form-select.rounded-pill {
            border-radius: 50rem !important;
            padding-left: 1.25rem;
            padding-right: 1.25rem;
        }
    </style>
@endsection
