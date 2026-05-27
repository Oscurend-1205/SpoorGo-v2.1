<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan Logs | SpoorGo</title>
    <link rel="icon" href="{{ asset('images/SpoorGo.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { background-color: #f1f5f9; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; }
        .card-log {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
            height: 100%;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .card-log:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .img-container {
            height: 180px;
            width: 100%;
            background: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-bottom: 1px solid #f1f5f9;
            position: relative;
        }
        .img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.3s;
        }
        .img-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: 0.2s;
        }
        .img-container:hover .img-overlay { opacity: 1; }
        .card-body { padding: 1.25rem; }
        .user-info { display: flex; align-items: center; gap: 10px; margin-bottom: 12px; }
        .avatar {
            width: 32px; height: 32px;
            background: #e0f2fe; color: #0284c7;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; font-weight: bold;
        }
        .meta-text { font-size: 0.8rem; color: #64748b; }
        .qr-badge {
            font-size: 0.75rem;
            padding: 4px 8px;
            border-radius: 6px;
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            color: #334155;
            display: inline-block;
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="h3 fw-bold text-dark mb-1">Scan Evidence Log</h1>
            <p class="text-muted mb-0">Monitoring verification photos and scan results.</p>
        </div>
        <div>
            <form action="{{ route('operator.scan-logs.destroyAll') }}" method="POST" class="d-inline" onsubmit="return confirm('WARNING: Are you sure you want to delete ALL logs and photos? This cannot be undone.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger px-4 rounded-pill me-2">
                    <i class="fas fa-trash me-2"></i> Delete All
                </button>
            </form>
            <a href="{{ route('operator.dashboard') }}" class="btn btn-outline-secondary px-4 rounded-pill">
                <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Grid -->
    <div class="row g-4">
        @forelse($logs as $log)
        <div class="col-md-6 col-lg-3">
            <div class="card-log">
                <div class="img-container">
                    @if(($log->type ?? 'SCAN') == 'FACE')
                        <span class="badge bg-primary position-absolute top-0 end-0 m-2 shadow-sm" style="z-index: 5;">Face Verification</span>
                    @endif
                    <img src="{{ asset(str_starts_with($log->image_path, 'scan-upload/') || str_starts_with($log->image_path, 'face/') ? $log->image_path : 'storage/' . $log->image_path) }}" alt="Scan Evidence">
                    <a href="{{ asset(str_starts_with($log->image_path, 'scan-upload/') || str_starts_with($log->image_path, 'face/') ? $log->image_path : 'storage/' . $log->image_path) }}" target="_blank" class="img-overlay text-decoration-none">
                        <span class="badge bg-dark rounded-pill px-3 py-2"><i class="fas fa-search-plus"></i> Enlarge</span>
                    </a>
                </div>
                <div class="card-body">
                    <!-- User -->
                    <div class="user-info">
                        <div class="avatar">
                            {{ substr($log->Full_Name ?? 'G', 0, 1) }}
                        </div>
                        <div style="line-height: 1.2; overflow: hidden;">
                            <div class="fw-bold text-dark text-truncate" style="max-width: 150px;">
                                {{ $log->Full_Name ?? 'Guest / Deleted' }}
                            </div>
                            <div class="meta-text text-truncate">{{ $log->Email ?? '-' }}</div>
                        </div>
                    </div>

                    <!-- Time -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-light text-secondary border">
                            <i class="far fa-clock me-1"></i> {{ date('d M H:i', strtotime($log->created_at)) }}
                        </span>
                        <small class="text-muted">#{{ $log->id }}</small>
                    </div>
                    
                    <!-- Result -->
                    @if($log->qr_result)
                        <div class="qr-badge w-100 text-center" title="{{ $log->qr_result }}">
                            <i class="fas fa-qrcode me-1 text-primary"></i> {{ $log->qr_result }}
                        </div>
                    @else
                        @if(($log->type ?? 'SCAN') == 'FACE')
                             @if($log->qr_result == 'PENDING')
                                <div class="d-flex gap-2 justify-content-center w-100">
                                    <form action="{{ route('operator.scan-logs.approve', $log->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success"><i class="fas fa-check"></i> Approve</button>
                                    </form>
                                    <form action="{{ route('operator.scan-logs.reject', $log->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-times"></i> Reject</button>
                                    </form>
                                </div>
                             @elseif($log->qr_result == 'APPROVED')
                                <div class="text-center w-100">
                                     <span class="badge bg-success"><i class="fas fa-check-circle"></i> APPROVED</span>
                                </div>
                             @elseif($log->qr_result == 'REJECTED')
                                <div class="text-center w-100">
                                     <span class="badge bg-danger"><i class="fas fa-times-circle"></i> REJECTED</span>
                                </div>
                             @else
                                <div class="text-center w-100">
                                     <span class="badge bg-warning text-dark"><i class="fas fa-image"></i> Face (No Status)</span>
                                </div>
                             @endif
                        @else
                            <div class="text-center w-100">
                                 <span class="badge bg-warning text-dark"><i class="fas fa-image"></i> Photo Only (Non-QR)</span>
                            </div>
                        @endif
                    @endif

                    <div class="mt-3 pt-3 border-top text-end">
                        <form action="{{ route('operator.scan-logs.destroy', $log->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this photo log?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">
                                <i class="fas fa-trash-alt me-1"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <div class="bg-white rounded-4 p-5 shadow-sm d-inline-block">
                <img src="https://cdn-icons-png.flaticon.com/512/4076/4076432.png" width="80" class="mb-3 opacity-50" alt="Empty">
                <h5 class="text-muted">No scan data available.</h5>
            </div>
        </div>
        @endforelse
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@vite(['resources/js/app.js'])
<script type="module">
    // Listen for new scan logs using Laravel Echo
    // Ensure Echo is available (loaded via app.js)
    setTimeout(() => {
        if (typeof Echo !== 'undefined') {
            console.log('Listening for NewScanLog...');
            Echo.channel('scan-logs')
                .listen('NewScanLog', (e) => {
                    console.log('New Log received:', e.log);
                    
                    const log = e.log;
                    const container = document.querySelector('.row.g-4');
                    
                    // Create Card HTML
                    const html = `
                    <div class="col-md-6 col-lg-3 new-log-item" style="opacity:0; transition: opacity 1s;">
                        <div class="card-log">
                            <div class="img-container">
                                ${log.qr_result === 'Facial/Ticket Verification' ? '<span class="badge bg-primary position-absolute top-0 end-0 m-2 shadow-sm" style="z-index: 5;">Face Verification</span>' : ''}
                                <img src="/${log.image_path}" alt="Scan Evidence">
                                <a href="/${log.image_path}" target="_blank" class="img-overlay text-decoration-none">
                                    <span class="badge bg-dark rounded-pill px-3 py-2"><i class="fas fa-search-plus"></i> Enlarge</span>
                                </a>
                            </div>
                            <div class="card-body">
                                <div class="user-info">
                                    <div class="avatar">
                                        ${(log.Full_Name || 'G').charAt(0)}
                                    </div>
                                    <div style="line-height: 1.2; overflow: hidden;">
                                        <div class="fw-bold text-dark text-truncate" style="max-width: 150px;">
                                            ${log.Full_Name || 'Guest'}
                                        </div>
                                        <div class="meta-text text-truncate">${log.Email}</div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="badge bg-light text-secondary border">
                                        <i class="far fa-clock me-1"></i> Just Now
                                    </span>
                                    <small class="text-muted">#${log.id}</small>
                                </div>
                                <div class="qr-badge w-100 text-center" title="${log.qr_result}">
                                    <i class="fas fa-qrcode me-1 text-primary"></i> ${log.qr_result}
                                </div>
                                <div class="mt-3 pt-3 border-top text-end">
                                     <button class="btn btn-sm btn-outline-secondary rounded-pill" disabled>
                                        <i class="fas fa-sync fa-spin me-1"></i> Refresh to manage
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    `;

                    // Prepend to grid
                    container.insertAdjacentHTML('afterbegin', html);
                    
                    // Fade in effect
                    setTimeout(() => {
                        const newItem = document.querySelector('.new-log-item');
                        if(newItem) newItem.style.opacity = '1';
                    }, 100);
                });
        } else {
            console.error('Laravel Echo is not defined.');
        }
    }, 1000);
</script>
</body>
</html>
