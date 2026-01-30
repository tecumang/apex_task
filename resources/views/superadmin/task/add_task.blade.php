@extends('superadmin.layout.app')

@section('title', 'Apex Task - Create New Task')

@section('content')
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-10">
                <!-- Header Section -->
                <div class="mb-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary rounded-circle p-3 me-3">
                            <i class="fas fa-plus text-white"></i>
                        </div>
                        <div>
                            <h2 class="mb-0 text-dark fw-bold">Create New Task for Project - <span class="text-info">
                                    {{ $project->title }} </span> ID#<span class="text-info">{{ $project->id }}</span></h2>
                            <p class="text-muted mb-0">Fill in the details to create a new task</p>
                        </div>
                    </div>

                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb bg-light rounded px-3 py-2">
                            <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Projects</a></li>
                            <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Task</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Create Task</li>
                        </ol>
                    </nav>
                </div>

                <!-- Help Section -->
                <div class="card mt-4 border-0 bg-light mb-2">
                    <div class="card-body p-4">
                        <h6 class="text-dark fw-semibold mb-3">
                            <i class="fas fa-lightbulb text-warning me-2"></i>Quick Tips
                        </h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <small class="text-muted">
                                    <strong>Title:</strong> Use a clear, descriptive name
                                </small>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted">
                                    <strong>Priority:</strong> Set based on business impact
                                </small>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted">
                                    <strong>Dates:</strong> Plan realistic timelines
                                </small>
                            </div>
                        </div>
                    </div>
                </div>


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

                <!-- Main Form Card -->
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-header bg-gradient-primary text-white rounded-top-4 py-4">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-project-diagram me-2"></i>
                            <h4 class="mb-0">Task Information</h4>
                        </div>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        <form method="POST" action="{{ route('superadmin.tasks.store', $project->id) }}"
                            class="needs-validation" novalidate>
                            @csrf

                            <div class="row g-4">
                                <!-- Title Field -->
                                <div class="col-md-12">
                                    <div class="form-floating">
                                        <input type="text" name="title"
                                            class="form-control form-control-lg border-2 @error('title') is-invalid @enderror"
                                            id="projectTitle" placeholder="Enter project title" value="{{ old('title') }}"
                                            required>
                                        <label for="projectTitle" class="text-muted">
                                            <i class="fas fa-heading me-2"></i>Task Title *
                                        </label>
                                    </div>
                                </div>

                                <!-- Description Field -->
                                <div class="col-md-12">
                                    <label for="projectDescription" class="form-label text-dark fw-semibold mb-3">
                                        <i class="fas fa-align-left me-2"></i>Task Description *
                                    </label>
                                    <textarea name="description" class="form-control form-control-lg border-2 @error('description') is-invalid @enderror"
                                        id="projectDescription" rows="4" placeholder="Describe your Task in detail..." required>{{ old('description') }}</textarea>
                                    <div class="form-text text-muted mt-2">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Provide a comprehensive description of the task goals and requirements.
                                    </div>
                                </div>

                                <!-- Priority and Dates Row -->
                                <div class="col-md-4">
                                    <label for="projectPriority" class="form-label text-dark fw-semibold mb-3">
                                        <i class="fas fa-flag me-2"></i>Priority Level
                                    </label>
                                    <select name="priority"
                                        class="form-select form-select-lg border-2 @error('priority') is-invalid @enderror"
                                        id="projectPriority">
                                        <option value="Low" {{ old('priority') == 'Low' ? 'selected' : '' }}
                                            class="text-success">
                                            🟢 Low Priority
                                        </option>
                                        <option value="Medium"
                                            {{ old('priority', 'Medium') == 'Medium' ? 'selected' : '' }}
                                            class="text-warning">
                                            🟡 Medium Priority
                                        </option>
                                        <option value="High" {{ old('priority') == 'High' ? 'selected' : '' }}
                                            class="text-danger">
                                            🔴 High Priority
                                        </option>
                                    </select>
                                    @error('priority')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <input type="date" name="start_date"
                                            class="form-control form-control-lg border-2 @error('start_date') is-invalid @enderror"
                                            id="startDate" value="{{ old('start_date') }}">
                                        <label for="startDate" class="text-muted">
                                            <i class="fas fa-calendar-alt me-2"></i>Start Date *
                                        </label>
                                        @error('start_date')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <input type="date" name="due_date"
                                            class="form-control form-control-lg border-2 @error('due_date') is-invalid @enderror"
                                            id="targetDate" value="{{ old('due_date') }}">
                                        <label for="targetDate" class="text-muted">
                                            <i class="fas fa-calendar-check me-2"></i>Target Date *
                                        </label>
                                        @error('due_date')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-lg-4 col-md-4 col-sm-6">
                                    <label class="form-label fw-semibold text-dark">
                                        <i class="fas fa-user me-1"></i>Assigned to
                                    </label>
                                    <select name="assigned_to" class="form-select border-2">
                                        <option value="">Select Users</option>
                                        @foreach ($assignedUsers as $user)
                                            <option value="{{ $user->id }}"
                                                {{ request('created_by') == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }} - {{ $user->pivot->role }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="row mt-5">
                                <div class="col-12">
                                    <div class="d-flex gap-3 justify-content-end flex-wrap">
                                        <button type="button" class="btn btn-outline-secondary btn-lg px-4 py-2"
                                            onclick="history.back()">
                                            <i class="fas fa-times me-2"></i>Cancel
                                        </button>
                                        <button type="reset" class="btn btn-outline-warning btn-lg px-4 py-2">
                                            <i class="fas fa-undo me-2"></i>Reset Form
                                        </button>
                                        @if (in_array($project->status, ['Active', 'Upcoming']))
                                            <button type="submit" class="btn btn-primary btn-lg px-5 py-2 shadow">
                                                <i class="fas fa-plus-circle me-2"></i>Create Task
                                            </button>
                                        @else
                                            <div class="btn btn-secondary btn-lg px-5 py-2 shadow" disabled>
                                                <i class="fas fa-lock me-2"></i>No Allowed Project is Completed or on Hold
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Custom Alert Styles */
        .alert {
            border: none;
            font-size: 0.95rem;
        }

        .alert-success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
        }

        .alert-danger {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
        }

        .alert-warning {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            color: #856404;
        }

        .alert .btn-close {
            font-size: 0.8rem;
        }

        /* Custom Styles for Enhanced Design */
        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .card {
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .form-floating>label {
            font-weight: 500;
        }

        .breadcrumb-item+.breadcrumb-item::before {
            content: "›";
            font-size: 1.2em;
        }

        .invalid-feedback {
            display: block;
            width: 100%;
            margin-top: 0.25rem;
            font-size: 0.875em;
            color: #dc3545;
        }

        @media (max-width: 768px) {
            .container-fluid {
                padding-left: 15px;
                padding-right: 15px;
            }

            .card-body {
                padding: 2rem 1.5rem !important;
            }

            .d-flex.gap-3 {
                flex-direction: column;
            }

            .d-flex.gap-3>* {
                width: 100%;
            }
        }
    </style>

    <script>
        // Form validation and enhancements
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                var forms = document.getElementsByClassName('needs-validation');
                var validation = Array.prototype.filter.call(forms, function(form) {
                    form.addEventListener('submit', function(event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });

                // Auto-resize textarea
                const textarea = document.getElementById('projectDescription');
                textarea.addEventListener('input', function() {
                    this.style.height = 'auto';
                    this.style.height = (this.scrollHeight) + 'px';
                });

                // Set minimum date to today
                const startDate = document.getElementById('startDate');
                const targetDate = document.getElementById('targetDate');
                const today = new Date().toISOString().split('T')[0];

                startDate.min = today;
                targetDate.min = today;

                // Update target date minimum when start date changes
                startDate.addEventListener('change', function() {
                    targetDate.min = this.value || today;
                    if (targetDate.value && targetDate.value < this.value) {
                        targetDate.value = this.value;
                    }
                });
            }, false);
        })();
    </script>
@endsection
