@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
    <div style="max-width: 600px; margin: 0 auto;">
        <!-- Back Link -->
        <div style="margin-bottom: 1.5rem;">
            <a href="{{ route('todos.index') }}" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 0.5rem;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="16" height="16">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Back to Dashboard
            </a>
        </div>

        <!-- Edit Form Card -->
        <div class="glass-panel">
            <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 1.5rem;">Edit Task</h2>

            <form action="{{ route('todos.update', $todo) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Title Input -->
                <div class="form-group">
                    <label for="title" class="form-label">Task Title</label>
                    <input type="text" name="title" id="title" class="form-input @error('title') has-error @enderror" value="{{ old('title', $todo->title) }}" placeholder="What needs to be done?" required autofocus>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <!-- Priority Input -->
                    <div class="form-group">
                        <label for="priority" class="form-label">Priority</label>
                        <select name="priority" id="priority" class="form-input @error('priority') has-error @enderror">
                            <option value="Normal" {{ old('priority', $todo->priority) === 'Normal' ? 'selected' : '' }}>Normal</option>
                            <option value="Medium" {{ old('priority', $todo->priority) === 'Medium' ? 'selected' : '' }}>Medium</option>
                            <option value="High" {{ old('priority', $todo->priority) === 'High' ? 'selected' : '' }}>High</option>
                        </select>
                        @error('priority')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status Input -->
                    <div class="form-group">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-input @error('status') has-error @enderror">
                            <option value="Pending" {{ old('status', $todo->status) === 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Completed" {{ old('status', $todo->status) === 'Completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Due Date Input -->
                <div class="form-group">
                    <label for="due_date" class="form-label">Due Date</label>
                    <input type="datetime-local" name="due_date" id="due_date" class="form-input @error('due_date') has-error @enderror" value="{{ old('due_date', $todo->due_date ? $todo->due_date->format('Y-m-d\TH:i') : '') }}">
                    @error('due_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Form Submissions -->
                <div class="form-actions">
                    <a href="{{ route('todos.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="16" height="16">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
