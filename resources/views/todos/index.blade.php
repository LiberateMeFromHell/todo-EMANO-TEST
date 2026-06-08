@extends('layouts.app')

@section('title', 'Tasks Dashboard')

@section('content')
    <!-- Statistics Grid -->
    <section class="stats-grid">
        <div class="stat-card">
            <div class="stat-title">Total Tasks</div>
            <div class="stat-value">{{ $stats['total'] }}</div>
        </div>
        <div class="stat-card stat-completed">
            <div class="stat-title">Completed</div>
            <div class="stat-value">{{ $stats['completed'] }}</div>
        </div>
        <div class="stat-card stat-pending">
            <div class="stat-title">Pending</div>
            <div class="stat-value">{{ $stats['pending'] }}</div>
        </div>
        <div class="stat-card stat-high">
            <div class="stat-title">High Priority</div>
            <div class="stat-value">{{ $stats['high_priority'] }}</div>
        </div>
    </section>

    <!-- Filters & Actions Panel -->
    <div class="glass-panel" style="margin-bottom: 2.5rem; padding: 1.5rem;">
        <form action="{{ route('todos.index') }}" method="GET" class="filter-bar">
            <!-- Search field -->
            <div class="search-input-wrapper">
                <span class="search-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="16" height="16">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.602 10.602Z" />
                    </svg>
                </span>
                <input type="text" name="search" placeholder="Search tasks..." value="{{ request('search') }}">
            </div>

            <!-- Status filter -->
            <select name="status" class="select-dropdown" onchange="this.form.submit();">
                <option value="">All Statuses</option>
                <option value="Pending" {{ request('status') === 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Completed" {{ request('status') === 'Completed' ? 'selected' : '' }}>Completed</option>
            </select>

            <!-- Priority filter -->
            <select name="priority" class="select-dropdown" onchange="this.form.submit();">
                <option value="">All Priorities</option>
                <option value="Normal" {{ request('priority') === 'Normal' ? 'selected' : '' }}>Normal</option>
                <option value="Medium" {{ request('priority') === 'Medium' ? 'selected' : '' }}>Medium</option>
                <option value="High" {{ request('priority') === 'High' ? 'selected' : '' }}>High</option>
            </select>

            <!-- Sort option -->
            <select name="sort_by" class="select-dropdown" onchange="this.form.submit();">
                <option value="created_date" {{ request('sort_by') === 'created_date' ? 'selected' : '' }}>Sort by Date Added</option>
                <option value="due_date" {{ request('sort_by') === 'due_date' ? 'selected' : '' }}>Sort by Due Date</option>
                <option value="title" {{ request('sort_by') === 'title' ? 'selected' : '' }}>Sort by Title</option>
                <option value="priority" {{ request('sort_by') === 'priority' ? 'selected' : '' }}>Sort by Priority</option>
            </select>

            <!-- Sort order -->
            <select name="sort_order" class="select-dropdown" onchange="this.form.submit();">
                <option value="desc" {{ request('sort_order') === 'desc' ? 'selected' : '' }}>Descending</option>
                <option value="asc" {{ request('sort_order') === 'asc' ? 'selected' : '' }}>Ascending</option>
            </select>

            <!-- Action buttons -->
            <div style="display: flex; gap: 0.5rem; margin-left: auto;">
                @if (request()->anyFilled(['search', 'status', 'priority', 'sort_by', 'sort_order']))
                    <a href="{{ route('todos.index') }}" class="btn btn-secondary" title="Clear Filters" style="padding: 0.75rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="16" height="16">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </a>
                @endif
                <button type="submit" class="btn btn-secondary">Apply</button>
                <a href="{{ route('todos.create') }}" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" width="16" height="16">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    New Task
                </a>
            </div>
        </form>
    </div>

    <!-- Todos List Container -->
    <div class="glass-panel">
        @if ($todos->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">📂</div>
                <h3>No tasks found</h3>
                <p style="color: var(--text-secondary); margin-top: 0.5rem;">
                    Try adjusting your filters, or create a new task to get started.
                </p>
                <div style="margin-top: 1.5rem;">
                    <a href="{{ route('todos.create') }}" class="btn btn-primary">Create Task</a>
                </div>
            </div>
        @else
            <div class="todo-list">
                @foreach ($todos as $todo)
                    <div class="todo-item" style="{{ $todo->status === 'Completed' ? 'opacity: 0.65;' : '' }}">
                        <div class="todo-item-left">
                            <!-- Checkbox for completion -->
                            <form action="{{ route('todos.update', $todo) }}" method="POST" id="toggle-form-{{ $todo->id }}" style="margin: 0; display: inline-flex;">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="{{ $todo->status === 'Completed' ? 'Pending' : 'Completed' }}">
                                <label class="todo-checkbox-wrapper" title="Mark as {{ $todo->status === 'Completed' ? 'Pending' : 'Completed' }}">
                                    <input type="checkbox" onchange="document.getElementById('toggle-form-{{ $todo->id }}').submit();" {{ $todo->status === 'Completed' ? 'checked' : '' }}>
                                    <span class="checkbox-custom"></span>
                                </label>
                            </form>

                            <!-- Title & Priority -->
                            <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
                                    <span style="font-weight: 600; font-size: 1.05rem; {{ $todo->status === 'Completed' ? 'text-decoration: line-through; color: var(--text-muted);' : '' }}">
                                        {{ $todo->title }}
                                    </span>
                                    
                                    <!-- Priority Badge -->
                                    <span class="badge badge-priority-{{ strtolower($todo->priority) }}">
                                        {{ $todo->priority }}
                                    </span>
                                    
                                    <!-- Status Badge -->
                                    <span class="badge badge-status-{{ strtolower($todo->status) }}">
                                        {{ $todo->status }}
                                    </span>
                                </div>

                                <!-- Due Date info -->
                                <form action="{{ route('todos.update', $todo) }}" method="POST" id="due-date-form-{{ $todo->id }}" style="margin: 0; display: inline-flex; align-items: center;">
                                    @csrf
                                    @method('PUT')
                                    @php
                                        $isOverdue = $todo->due_date && $todo->due_date->isPast() && $todo->status !== 'Completed';
                                    @endphp
                                    <div class="date-display {{ $isOverdue ? 'overdue' : '' }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="14" height="14">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                        </svg>
                                        <input type="datetime-local" name="due_date" 
                                               value="{{ $todo->due_date ? $todo->due_date->format('Y-m-d\TH:i') : '' }}"
                                               onchange="document.getElementById('due-date-form-{{ $todo->id }}').submit();"
                                               class="date-input-inline"
                                               title="Set due date">
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div style="display: flex; align-items: center; gap: 0.5rem; shrink-0;">
                            <!-- View Detail -->
                            <a href="{{ route('todos.show', $todo) }}" class="btn btn-secondary" style="padding: 0.5rem; border-radius: var(--border-radius-sm);" title="View Details">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="16" height="16">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                            </a>
                            
                            <!-- Edit -->
                            <a href="{{ route('todos.edit', $todo) }}" class="btn btn-secondary" style="padding: 0.5rem; border-radius: var(--border-radius-sm);" title="Edit Task">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="16" height="16">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                </svg>
                            </a>
                            
                            <!-- Delete -->
                            <form action="{{ route('todos.destroy', $todo) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this task?');" style="margin: 0; display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="padding: 0.5rem; border-radius: var(--border-radius-sm);" title="Delete Task">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="16" height="16">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination Links -->
            <div class="pagination-wrapper">
                {{ $todos->links() }}
            </div>
        @endif
    </div>
@endsection
