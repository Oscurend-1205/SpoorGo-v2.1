@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Seat Management</h1>
            <p class="text-muted small">{{ $schedule->train_name ?? $schedule->Train_Number }} - {{ $schedule->Departure_Station }} to {{ $schedule->Arrival_Station }}</p>
        </div>
        <a href="{{ route('operator.dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form id="filterForm" method="GET" class="row align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-bold">Select Date</label>
                    <input type="date" name="date" class="form-control" value="{{ $date }}" onchange="this.form.submit()">
                </div>
            </form>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h5 class="mb-0">Train Layout</h5>
                </div>
                <div class="card-body bg-light">
                    
                    <div class="d-flex justify-content-center gap-4 mb-4">
                        <div class="d-flex align-items-center gap-2"><div class="seat-legend available"></div> Available</div>
                        <div class="d-flex align-items-center gap-2"><div class="seat-legend blocked"></div> Blocked (Operator)</div>
                        <div class="d-flex align-items-center gap-2"><div class="seat-legend booked"></div> Booked (User)</div>
                    </div>

                    <div class="train-container mx-auto" style="max-width: 300px;">
                        <div class="cabin-front">FRONT</div>
                        
                        <div class="seat-grid">
                            <div class="text-center fw-bold text-muted">A</div>
                            <div class="text-center fw-bold text-muted">B</div>
                            <div></div>
                            <div class="text-center fw-bold text-muted">C</div>
                            <div class="text-center fw-bold text-muted">D</div>

                            @for($row = 1; $row <= 14; $row++)
                                @foreach(['A', 'B', 'aisle', 'C', 'D'] as $col)
                                    @if($col == 'aisle')
                                        <div class="text-center fw-bold text-muted my-auto">{{ $row }}</div>
                                    @else
                                        @php 
                                            $seatNo = $row . $col; 
                                            $status = $seats[$seatNo] ?? 'available';
                                        @endphp
                                        <div class="seat {{ $status }}" 
                                             onclick="toggleSeat('{{ $seatNo }}', '{{ $status }}')"
                                             title="{{ $seatNo }}">
                                            {{ $seatNo }}
                                        </div>
                                    @endif
                                @endforeach
                            @endfor
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .seat-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr) 40px repeat(2, 1fr);
        gap: 10px;
    }
    .seat {
        aspect-ratio: 1;
        background: white;
        border: 2px solid #cbd5e1;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 12px;
    }
    .seat:hover {
        transform: scale(1.05);
        border-color: #3b82f6;
    }
    .seat.blocked {
        background: #ef4444;
        color: white;
        border-color: #ef4444;
    }
    .seat.booked {
        background: #64748b;
        color: white;
        border-color: #64748b;
        cursor: not-allowed;
    }
    .seat-legend { width: 16px; height: 16px; border-radius: 4px; border: 2px solid #cbd5e1; }
    .seat-legend.available { background: white; }
    .seat-legend.blocked { background: #ef4444; border-color: #ef4444; }
    .seat-legend.booked { background: #64748b; border-color: #64748b; }
    .cabin-front {
        background: #e2e8f0;
        text-align: center;
        padding: 5px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-weight: bold;
        color: #64748b;
        letter-spacing: 2px;
        font-size: 12px;
    }
</style>

<script>
function toggleSeat(seatNo, currentStatus) {
    if (currentStatus === 'booked') {
        alert('Cannot change status of a user-booked seat.');
        return;
    }

    if (!confirm(`Are you sure you want to ${currentStatus === 'blocked' ? 'unblock' : 'block'} seat ${seatNo}?`)) {
        return;
    }

    fetch("{{ route('operator.toggleSeat') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            schedule_id: {{ $schedule->Schedule_ID }},
            date: '{{ $date }}',
            seat_number: seatNo
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Failed to update seat status: ' + data.message);
        }
    })
    .catch(error => console.error('Error:', error));
}
</script>
@endsection
