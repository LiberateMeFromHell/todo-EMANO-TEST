@extends('layouts.app')

@section('title', 'Task Details')

@section('content')
    <div style="max-width: 750px; margin: 0 auto;">
        <!-- Back Link -->
        <div style="margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: center;">
            <a href="{{ route('todos.index') }}" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 0.5rem;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="16" height="16">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Back to Dashboard
            </a>
            
            <div style="display: flex; gap: 0.5rem;">
                <!-- Edit Button -->
                <a href="{{ route('todos.edit', $todo) }}" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 0.5rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="16" height="16">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                    Edit Task
                </a>

                <!-- Delete Button -->
                <form action="{{ route('todos.destroy', $todo) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this task?');" style="margin: 0; display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" style="display: inline-flex; align-items: center; gap: 0.5rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="16" height="16">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                        </svg>
                        Delete Task
                    </button>
                </form>
            </div>
        </div>

        <!-- Detail Card -->
        <div class="glass-panel">
            <div style="border-bottom: 1px solid var(--card-border); padding-bottom: 1.5rem; margin-bottom: 2rem;">
                <h2 style="font-size: 1.8rem; font-weight: 700; margin-bottom: 0.75rem; {{ $todo->status === 'Completed' ? 'text-decoration: line-through; opacity: 0.75;' : '' }}">
                    {{ $todo->title }}
                </h2>
                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                    <span class="badge badge-priority-{{ strtolower($todo->priority) }}">
                        {{ $todo->priority }} Priority
                    </span>
                    <span class="badge badge-status-{{ strtolower($todo->status) }}">
                        {{ $todo->status }}
                    </span>
                </div>
            </div>

            <!-- Detail Grid Info -->
            <div class="detail-grid">
                <div>
                    <div class="detail-label">Status</div>
                    <div class="detail-value">
                        <span style="color: {{ $todo->status === 'Completed' ? 'var(--success)' : 'var(--warning)' }}; font-weight: 700;">
                            ● {{ $todo->status }}
                        </span>
                    </div>
                </div>

                <div>
                    <div class="detail-label">Priority Level</div>
                    <div class="detail-value">{{ $todo->priority }}</div>
                </div>

                <div>
                    <div class="detail-label">Due Date</div>
                    <div class="detail-value">
                        @if ($todo->due_date)
                            @php
                                $isOverdue = $todo->due_date->isPast() && $todo->status !== 'Completed';
                            @endphp
                            <span style="color: {{ $isOverdue ? 'var(--danger)' : 'var(--text-primary)' }};">
                                {{ $todo->due_date->format('M d, Y H:i') }}
                                @if ($isOverdue)
                                    <span style="font-size: 0.8rem; font-weight: bold; margin-left: 0.25rem;">(Overdue)</span>
                                @endif
                            </span>
                        @else
                            <span style="color: var(--text-muted);">None set</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="detail-grid" style="border-top: 1px solid var(--card-border); padding-top: 2rem; margin-top: 2rem;">
                <div>
                    <div class="detail-label">Created At</div>
                    <div class="detail-value" style="font-size: 0.95rem; font-weight: normal; color: var(--text-secondary);">
                        {{ $todo->created_date ? $todo->created_date->format('M d, Y H:i:s') : 'N/A' }}
                    </div>
                </div>

                <div>
                    <div class="detail-label">Last Modified</div>
                    <div class="detail-value" style="font-size: 0.95rem; font-weight: normal; color: var(--text-secondary);">
                        {{ $todo->modified_date ? $todo->modified_date->format('M d, Y H:i:s') : 'N/A' }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
