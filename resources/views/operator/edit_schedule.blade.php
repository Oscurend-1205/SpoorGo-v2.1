<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jadwal Kereta - SpoorGo</title>
    <link rel="icon" href="{{ asset('images/SpoorGo.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">Edit Jadwal Kereta</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('operator.updateSchedule', $schedule->Schedule_ID) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Train Type</label>
                                <select name="train_type" class="form-select" required>
                                    <option value="Local" {{ ($schedule->train_type ?? 'Local') == 'Local' ? 'selected' : '' }}>Local</option>
                                    <option value="Intercity" {{ ($schedule->train_type ?? '') == 'Intercity' ? 'selected' : '' }}>Intercity</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Train Name</label>
                                <input type="text" name="train_name" class="form-control" value="{{ $schedule->train_name ?? '' }}" placeholder="e.g. CL Dhoho" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">No. Kereta</label>
                            <input type="text" name="Train_Number" class="form-control" value="{{ $schedule->Train_Number }}" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stasiun Asal</label>
                                <select name="Departure_Station" class="form-select" required>
                                    <option value="">Select Origin...</option>
                                    @foreach($masterStations as $station)
                                        <option value="{{ $station->station_name }}" {{ $schedule->Departure_Station == $station->station_name ? 'selected' : '' }}>
                                            {{ $station->station_name }} ({{ $station->city }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stasiun Tujuan</label>
                                <select name="Arrival_Station" class="form-select" required>
                                    <option value="">Select Destination...</option>
                                    @foreach($masterStations as $station)
                                        <option value="{{ $station->station_name }}" {{ $schedule->Arrival_Station == $station->station_name ? 'selected' : '' }}>
                                            {{ $station->station_name }} ({{ $station->city }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jam Berangkat</label>
                                <input type="time" name="Departure_Time" class="form-control" value="{{ $schedule->Departure_Time }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jam Tiba</label>
                                <input type="time" name="Arrival_Time" class="form-control" value="{{ $schedule->Arrival_Time }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Harga (Rp)</label>
                            <input type="number" name="Price_Per_Seat" class="form-control" value="{{ $schedule->Price_Per_Seat }}" required>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('operator.dashboard') }}" class="btn btn-secondary">Batal</a>
                            
                            <div>
                                <button type="button" class="btn btn-danger me-2" onclick="if(confirm('Are you sure you want to delete this schedule?')) document.getElementById('delete-form').submit();">
                                    Hapus Jadwal
                                </button>
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            </div>
                        </div>
                    </form>

                    <form id="delete-form" action="{{ route('operator.deleteSchedule', $schedule->Schedule_ID) }}" method="POST" class="d-none">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
