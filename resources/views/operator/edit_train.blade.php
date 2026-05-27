<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Train - Operator</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { font-family: sans-serif; background: #f1f5f9; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .card { background: white; padding: 2rem; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        .form-label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1e293b; }
        .form-control { width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 1rem; box-sizing: border-box; }
        .btn { width: 100%; padding: 0.75rem; border: none; border-radius: 8px; font-weight: 700; cursor: pointer; color: white; background: #2563eb; }
        .btn:hover { background: #1d4ed8; }
        .btn-cancel { background: #fee2e2; color: #991b1b; margin-top: 10px; display: block; text-align: center; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <h2 style="margin-top:0; color:#154689;">Edit Train</h2>
        <form action="{{ route('operator.updateTrain', $train->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <label class="form-label">Train Name</label>
            <input type="text" name="name" class="form-control" value="{{ $train->name }}" required>

            <label class="form-label">Type</label>
            <select name="type" class="form-control" required>
                <option value="Local" {{ $train->type == 'Local' ? 'selected' : '' }}>Local</option>
                <option value="Intercity" {{ $train->type == 'Intercity' ? 'selected' : '' }}>Intercity</option>
                <option value="Commuter" {{ $train->type == 'Commuter' ? 'selected' : '' }}>Commuter</option>
            </select>

            <button type="submit" class="btn">Update Train</button>
            <a href="{{ route('operator.dashboard') }}" class="btn btn-cancel">Cancel</a>
        </form>
    </div>
</body>
</html>
