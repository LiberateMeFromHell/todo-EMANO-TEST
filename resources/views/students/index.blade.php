<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Directory - LiberateMe</title>
    <!-- Bootstrap 5.3.8 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts: Outfit & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --font-outfit: 'Outfit', sans-serif;
            --font-jakarta: 'Plus Jakarta Sans', sans-serif;
            
            /* Modern premium dark background and cards */
            --bg-gradient: linear-gradient(135deg, #060b13 0%, #0f0c1b 100%);
            --card-bg: rgba(17, 25, 40, 0.75);
            --card-border: rgba(255, 255, 255, 0.08);
            
            --accent-primary: #8b5cf6;
            --accent-secondary: #3b82f6;
            --accent-gradient: linear-gradient(135deg, #8b5cf6 0%, #3b82f6 100%);
            --accent-glow: rgba(139, 92, 246, 0.25);
            
            --transition-smooth: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            background: var(--bg-gradient);
            font-family: var(--font-jakarta);
            min-height: 100vh;
            color: #f8fafc;
            background-attachment: fixed;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: var(--font-outfit);
            font-weight: 700;
        }

        .glass-panel {
            background: var(--card-bg);
            backdrop-filter: blur(16px) saturate(120%);
            border: 1px solid var(--card-border);
            border-radius: 1.25rem;
            box-shadow: 0 12px 40px 0 rgba(0, 0, 0, 0.4);
            transition: var(--transition-smooth);
        }

        .glass-panel:hover {
            border-color: rgba(255, 255, 255, 0.12);
            box-shadow: 0 16px 48px 0 rgba(0, 0, 0, 0.5);
        }

        .avatar-badge {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-family: var(--font-outfit);
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.15) 0%, rgba(59, 130, 246, 0.15) 100%);
            border: 1px solid rgba(139, 92, 246, 0.3);
            color: #a78bfa;
            text-shadow: 0 0 10px rgba(139, 92, 246, 0.2);
        }

        .custom-table {
            border-collapse: separate;
            border-spacing: 0 0.5rem;
        }

        .custom-table th {
            font-family: var(--font-outfit);
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.05em;
            color: #94a3b8;
            font-weight: 600;
            border: none;
            padding: 1rem 1.25rem;
        }

        .custom-table tbody tr {
            transition: var(--transition-smooth);
            background-color: rgba(255, 255, 255, 0.015);
            border-radius: 0.75rem;
        }

        .custom-table tbody tr:hover {
            transform: scale(1.008) translateX(4px);
            background-color: rgba(255, 255, 255, 0.035);
        }

        .custom-table td {
            border-top: 1px solid var(--card-border);
            border-bottom: 1px solid var(--card-border);
            padding: 1.1rem 1.25rem;
            vertical-align: middle;
        }

        .custom-table td:first-child {
            border-left: 1px solid var(--card-border);
            border-top-left-radius: 0.75rem;
            border-bottom-left-radius: 0.75rem;
        }

        .custom-table td:last-child {
            border-right: 1px solid var(--card-border);
            border-top-right-radius: 0.75rem;
            border-bottom-right-radius: 0.75rem;
        }

        .badge-course {
            font-size: 0.75rem;
            font-weight: 700;
            padding: 0.45em 0.85em;
            border-radius: 50rem;
            letter-spacing: 0.025em;
        }

        .btn-outline-premium {
            background: transparent;
            color: #f8fafc;
            border: 1px solid rgba(255, 255, 255, 0.15);
            font-family: var(--font-outfit);
            font-weight: 500;
            border-radius: 0.5rem;
            transition: var(--transition-smooth);
        }

        .btn-outline-premium:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: #8b5cf6;
            color: #a78bfa;
            transform: translateY(-1px);
        }
        
        .stat-badge {
            background: rgba(139, 92, 246, 0.1);
            color: #8b5cf6;
            border: 1px solid rgba(139, 92, 246, 0.2);
            font-weight: 700;
            border-radius: 0.5rem;
        }

        .fade-in-up {
            animation: fadeInUp 0.5s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="container py-5 fade-in-up">
        <!-- Dashboard Header -->
        <header class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-5">
            <div>
                <div class="d-flex align-items-center gap-2">
                    <span class="fs-2">✨</span>
                    <h1 class="h2 mb-0 text-white font-outfit">LiberateMe</h1>
                </div>
                <p class="text-secondary mb-0 mt-1">
                    Premium Student Directory & Academic Overview
                </p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ url('todos') }}" class="btn btn-outline-premium px-3 py-2 d-inline-flex align-items-center gap-2">
                    <i class="bi bi-grid-fill"></i>
                    <span>Tasks Dashboard</span>
                </a>
            </div>
        </header>

        <!-- Main Card Container -->
        <div class="glass-panel p-4 p-md-5">
            <!-- Table Header Stats & Title -->
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
                <div>
                    <h3 class="h4 mb-1 text-white font-outfit">
                        🎓 Student Directory
                    </h3>
                    <p class="text-secondary small mb-0">
                        Viewing registered students in the active registry.
                    </p>
                </div>
                <div class="px-3 py-2 stat-badge d-flex align-items-center gap-2">
                    <i class="bi bi-people-fill"></i>
                    <span>{{ count($students) }} Registered</span>
                </div>
            </div>

            <!-- Table or Empty State -->
            @if($students->isEmpty())
                <div class="text-center py-5">
                    <div class="display-3 mb-3 text-secondary" style="opacity: 0.3;">
                        <i class="bi bi-folder2-open"></i>
                    </div>
                    <h5 class="text-white">No students registered</h5>
                    <p class="text-secondary small">The database does not contain any student records. Use seeds to add mock data.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table custom-table table-borderless text-white align-middle">
                        <thead>
                            <tr>
                                <th style="width: 80px;">ID</th>
                                <th>Student Details</th>
                                <th>Course</th>
                                <th>Status</th>
                                <th>Year Level</th>
                                <th>Address</th>
                                <th style="width: 180px;" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $student)
                                <tr>
                                    <!-- ID -->
                                    <td class="text-secondary font-monospace fw-semibold">
                                        #{{ sprintf('%04d', $student->id) }}
                                    </td>
                                    
                                    <!-- Student Details with initials avatar -->
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="avatar-badge">
                                                {{ strtoupper(substr($student->lastname, 0, 1)) }}{{ strtoupper(substr($student->firstname, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="fw-bold text-white-50">
                                                    {{ $student->lastname }}, {{ $student->firstname }}
                                                    @if(isset($student->middlename) && $student->middlename)
                                                        <span class="text-secondary fw-normal small">{{ substr($student->middlename, 0, 1) }}.</span>
                                                    @endif
                                                </div>
                                                <div class="text-muted small mt-0.5">
                                                    Registered on {{ $student->created_at ? $student->created_at->format('M d, Y') : 'N/A' }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <!-- Course Badge -->
                                    <td>
                                        @if($student->course === 'BSIT')
                                            <span class="badge badge-course text-bg-primary-subtle border border-primary text-primary">BSIT</span>
                                        @elseif($student->course === 'BSCS')
                                            <span class="badge badge-course text-bg-info-subtle border border-info text-info">BSCS</span>
                                        @elseif($student->course === 'BSIS')
                                            <span class="badge badge-course text-bg-warning-subtle border border-warning text-warning">BSIS</span>
                                        @else
                                            <span class="badge badge-course text-bg-secondary-subtle border border-secondary text-secondary">{{ $student->course }}</span>
                                        @endif
                                    </td>
                                    
                                    <!-- Status Badge -->
                                    <td>
                                        @if(isset($student->status) && $student->status)
                                            <span class="badge text-bg-success-subtle border border-success text-success px-2.5 py-1.5 rounded-pill" style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.03em;">Active</span>
                                        @else
                                            <span class="badge text-bg-danger-subtle border border-danger text-danger px-2.5 py-1.5 rounded-pill" style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.03em;">Inactive</span>
                                        @endif
                                    </td>
                                    
                                    <!-- Year Level -->
                                    <td>
                                        <span class="font-monospace fw-semibold" style="color: #cbd5e1;">
                                            {{ $student->year_level }} Year
                                        </span>
                                    </td>
                                    
                                    <!-- Address -->
                                    <td>
                                        <span class="text-secondary small d-inline-flex align-items-center gap-1.5" style="max-width: 250px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $student->address }}">
                                            <i class="bi bi-geo-alt text-secondary-50"></i>
                                            {{ $student->address }}
                                        </span>
                                    </td>
                                    
                                    <!-- Actions -->
                                    <td class="text-end">
                                        <div class="d-flex gap-2 justify-content-end">
                                            <a href="{{ url('students/'.$student->id) }}" class="btn btn-outline-premium py-1.5 px-3 btn-sm" title="View Details">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-secondary py-1.5 px-3 btn-sm" title="Edit Student (Cosmetic)">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-danger py-1.5 px-3 btn-sm" title="Delete Student (Cosmetic)">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <!-- Bootstrap 5.3.8 Bundle JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>