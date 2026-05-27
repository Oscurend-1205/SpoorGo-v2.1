<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Stasiun - SpoorGo</title>
    <link rel="icon" href="{{ asset('images/SpoorGo.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">Edit Data Jadwal Stasiun</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('operator.updateStation', $station->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label class="form-label">Nama Kereta</label>
                            <input type="text" name="nama_kereta" class="form-control" value="{{ $station->nama_kereta }}" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stasiun Keberangkatan</label>
                                <input type="text" name="stasiun_keberangkatan" class="form-control" value="{{ $station->stasiun_keberangkatan }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stasiun Tujuan</label>
                                <input type="text" name="stasiun_tujuan" class="form-control" value="{{ $station->stasiun_tujuan }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jam Keberangkatan</label>
                                <input type="time" name="jam_keberangkatan" class="form-control" value="{{ substr($station->jam_keberangkatan, 0, 5) }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jam Tiba</label>
                                <input type="time" name="jam_tiba" class="form-control" value="{{ substr($station->jam_tiba, 0, 5) }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Stasiun Disinggahi</label>
                            <input type="text" name="stasiun_disinggahi" class="form-control" value="{{ $station->stasiun_disinggahi }}">
                            <div class="form-text">Pisahkan dengan koma, contoh: Cirebon, Semarang</div>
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
