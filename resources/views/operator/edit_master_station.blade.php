<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Master Stasiun - SpoorGo</title>
    <link rel="icon" href="{{ asset('images/SpoorGo.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">Edit Master Stasiun</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('operator.updateMasterStation', $station->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label class="form-label">Kode Stasiun (ID)</label>
                            <input type="text" name="station_id" class="form-control" value="{{ $station->station_id }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Stasiun</label>
                            <input type="text" name="station_name" class="form-control" value="{{ $station->station_name }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kota</label>
                            <input type="text" name="city" class="form-control" value="{{ $station->city }}" required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('operator.dashboard') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
