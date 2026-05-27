<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Balances | SpoorGo Operator</title>
    <link rel="icon" href="{{ asset('images/SpoorGo.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { background-color: #f1f5f9; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; }
        .card { border: none; border-radius: 16px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .table th { background: #1e3a8a; color: white; font-weight: 600; }
        .balance-badge { 
            background: linear-gradient(135deg, #10b981, #059669); 
            color: white; 
            padding: 6px 12px; 
            border-radius: 20px; 
            font-weight: 600; 
        }
    </style>
</head>
<body>

<div class="container py-5">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold text-dark mb-1"><i class="fas fa-wallet text-primary me-2"></i>User Balances</h1>
            <p class="text-muted mb-0">View all users' SpoorGo Pay balance (read-only)</p>
        </div>
        <a href="{{ route('operator.dashboard') }}" class="btn btn-outline-secondary px-4 rounded-pill">
            <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
        </a>
    </div>

    <!-- Table Card -->
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="px-4 py-3">#</th>
                            <th class="py-3">Name</th>
                            <th class="py-3">Email</th>
                            <th class="py-3 text-end pe-4">SpoorGo Pay Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $index => $user)
                        <tr>
                            <td class="px-4 py-3 text-muted">{{ $index + 1 }}</td>
                            <td class="py-3 fw-semibold">{{ $user->Full_Name ?? '-' }}</td>
                            <td class="py-3 text-muted">{{ $user->Email ?? '-' }}</td>
                            <td class="py-3 text-end pe-4">
                                <span class="balance-badge">
                                    Rp {{ number_format($user->balance ?? 0, 0, ',', '.') }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                <i class="fas fa-users fa-2x mb-3 opacity-50"></i>
                                <p class="mb-0">No users found.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Summary -->
    <div class="mt-4 text-muted text-center">
        <small>Total Users: <strong>{{ count($users) }}</strong> | Total Balance: <strong>Rp {{ number_format($users->sum('balance'), 0, ',', '.') }}</strong></small>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
