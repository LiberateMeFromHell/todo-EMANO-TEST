 @extends('layouts.app')

@section('title', 'Create Task')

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

        <!-- Create Form Card -->
        <div class="glass-panel">
            <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 1.5rem;">Create New Task</h2>

            <form action="{{ route('todos.store') }}" method="POST">
                @csrf

                <!-- Title Input -->
                <div class="form-group">
                    <label for="title" class="form-label">Task Title</label>
                    <input type="text" name="title" id="title" class="form-input @error('title') has-error @enderror" value="{{ old('title') }}" placeholder="What needs to be done?" required autofocus>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Priority Input -->
                <div class="form-group">
                    <label for="priority" class="form-label">Priority</label>
                    <select name="priority" id="priority" class="form-input @error('priority') has-error @enderror">
                        <option value="Normal" {{ old('priority', 'Normal') === 'Normal' ? 'selected' : '' }}>Normal</option>
                        <option value="Medium" {{ old('priority') === 'Medium' ? 'selected' : '' }}>Medium</option>
                        <option value="High" {{ old('priority') === 'High' ? 'selected' : '' }}>High</option>
                    </select>
                    @error('priority')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Due Date Input -->
                <div class="form-group">
                    <label for="due_date" class="form-label">Due Date (Optional)</label>
                    <input type="datetime-local" name="due_date" id="due_date" class="form-input @error('due_date') has-error @enderror" value="{{ old('due_date') }}">
                    @error('due_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Form Submissions -->
                <div class="form-actions">
                    <a href="{{ route('todos.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="16" height="16">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Create Task
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
