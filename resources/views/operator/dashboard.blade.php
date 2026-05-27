<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operator Dashboard | SpoorGo</title>
    <link rel="icon" href="{{ asset('images/SpoorGo.png') }}" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        
        :root {
            --primary-blue: #154689;
            --primary-light: #eef2f7;
            --secondary-blue: #2563eb;
            --orange-accent: #ef845d;
            --text-dark: #1e293b;
            --text-gray: #64748b;
            --bg-body: #f1f5f9;
            --card-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-dark);
            margin: 0;
            padding: 0;
        }

        .navbar {
            background: white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--primary-blue);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .main-content {
            padding: 1rem 1.5rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        .dashboard-card {
            background: white;
            border-radius: 16px;
            padding: 1rem;
            box-shadow: var(--card-shadow);
            transition: transform 0.2s;
            height: 100%;
            border: 1px solid rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column; 
        }
        
        /* Make card content take available height for scrolling */
        .dashboard-card .card-content-scroll {
            flex: 1;
            overflow-y: auto;
            max-height: 350px; /* Fixed height for scroll */
            padding-right: 5px; /* Space for scrollbar */
        }

        .dashboard-card:hover {
            transform: translateY(-2px);
        }

        .stat-card {
            padding: 1rem;
            text-align: center;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary-blue);
            line-height: 1.1;
        }

        .stat-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-gray);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 1.5rem;
        }

        .card-header-custom {
            background: var(--primary-blue);
            color: white;
            padding: 0.75rem 1rem;
            border-radius: 12px 12px 0 0; /* Adjusted radius */
            font-weight: 600;
            font-size: 0.9rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        /* Fixed Header Table */
        .table-container {
            max-height: 300px;
            overflow-y: auto;
            position: relative;
        }

        .table-custom {
            width: 100%;
            border-collapse: collapse;
        }

        .table-custom th {
            background: #f8fafc;
            color: var(--text-gray);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.7rem;
            padding: 0.75rem;
            text-align: left;
            border-bottom: 2px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 10;
            cursor: pointer;
            transition: background 0.2s;
            user-select: none;
        }

        .table-custom th:hover {
            background: #e2e8f0;
            color: var(--primary-blue);
        }

        .table-custom th .sort-icon {
            margin-left: 5px;
            font-size: 0.6rem;
            opacity: 0.5;
        }

        .table-custom th.sort-asc .sort-icon,
        .table-custom th.sort-desc .sort-icon {
            opacity: 1;
            color: var(--secondary-blue);
        }

        .table-custom td {
            padding: 0.75rem;
            border-bottom: 1px solid #f1f5f9;
            color: var(--text-dark);
            font-size: 0.85rem;
            vertical-align: middle;
        }

        .btn-custom {
            padding: 0.4rem 0.8rem;
            border-radius: 8px;
            font-size: 0.8rem;
        }

        /* Compact Grid */
        .grid-4 { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; }
        .grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(450px, 1fr)); gap: 1rem; }
        
        @media (max-width: 768px) {
            .grid-2 { grid-template-columns: 1fr; }
            .navbar { flex-direction: column; gap: 1rem; }
        }

    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <a href="#" class="navbar-brand">
            <i class="fas fa-subway"></i> SpoorGo Operator
        </a>
        <div style="display: flex; gap: 1rem; align-items: center;">
            <div style="text-align: right; margin-right: 1rem;">
                <div style="font-weight: 700; font-size: 0.9rem;">{{ Auth::user()->Full_Name ?? 'Operator' }}</div>
                <div style="font-size: 0.8rem; color: var(--text-gray);">{{ Auth::user()->Email }}</div>
            </div>
            
             <!-- Face Verification Toggle -->
             <form action="{{ route('operator.toggleFaceVerification') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="btn-custom {{ $faceVerificationActive ? 'btn-success-custom' : 'btn-outline' }}" title="Toggle Feature">
                    <i class="fas {{ $faceVerificationActive ? 'fa-user-check' : 'fa-user-slash' }}"></i>
                    {{ $faceVerificationActive ? 'Face Verif: ON' : 'OFF' }}
                </button>
            </form>

            <a href="{{ route('operator.scanLogs') }}" class="btn-custom btn-primary-custom">
            pay attention to ethics
            </a>

            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="btn-custom btn-danger-custom">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </form>
        </div>
    </nav>

    <div class="main-content">
        
        @if(session('success'))
            <div style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 12px; margin-bottom: 2rem; border: 1px solid #a7f3d0;">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 12px; margin-bottom: 2rem; border: 1px solid #fca5a5;">
                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
            </div>
        @endif

        <!-- Summary Stats -->
        <h2 class="section-title"><i class="fas fa-chart-pie text-secondary"></i> Overview</h2>
        <div class="grid-4 mb-5" style="margin-bottom: 1.5rem;">
            <div class="dashboard-card stat-card">
                <div class="stat-label">Total Users</div>
                <div class="stat-value">{{ number_format($totalUsers) }}</div>
            </div>
            <div class="dashboard-card stat-card">
                <div class="stat-label">Train Schedules</div>
                <div class="stat-value">{{ number_format($totalSchedules) }}</div>
            </div>
            <div class="dashboard-card stat-card">
                <div class="stat-label">Total Orders</div>
                <div class="stat-value">{{ number_format($totalOrders) }}</div>
            </div>
            <div class="dashboard-card stat-card">
                <div class="stat-label">Total Payments</div>
                <div class="stat-value">{{ number_format($totalPayments) }}</div>
            </div>
        </div>

        <!-- Map Visual -->
        <div style="background: white; border-radius: 16px; box-shadow: var(--card-shadow); padding: 0; margin-bottom: 2rem; overflow: hidden; position: relative;">
            <div style="background: #e0f2fe; height: 300px; width: 100%; display: flex; align-items: center; justify-content: center; position: relative;">
                <!-- Placeholder Map Art -->
                <div style="position: absolute; inset: 0; opacity: 0.1; background-image: radial-gradient(#154689 1px, transparent 1px); background-size: 20px 20px;"></div>
                <div style="text-align: center; color: var(--primary-blue); z-index: 10;">
                    <i class="fas fa-map-marked-alt" style="font-size: 4rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                    <h3 style="font-weight: 800; font-size: 1.5rem;">Live Train Map</h3>
                    <p style="font-weight: 500;">Real-time train positioning visualization</p>
                </div>
                 <!-- Example 'Train' dots -->
                <div style="position: absolute; top: 30%; left: 20%; width: 12px; height: 12px; background: #ef845d; border-radius: 50%; box-shadow: 0 0 10px #ef845d;"></div>
                <div style="position: absolute; top: 60%; left: 50%; width: 12px; height: 12px; background: #2563eb; border-radius: 50%; box-shadow: 0 0 10px #2563eb;"></div>
                <div style="position: absolute; top: 40%; left: 80%; width: 12px; height: 12px; background: #154689; border-radius: 50%; box-shadow: 0 0 10px #154689;"></div>
            </div>
            <div style="padding: 1rem; display: flex; justify-content: space-between; align-items: center; background: white;">
                <div>
                    <span style="font-weight: 700; color: var(--text-dark);">Active Trains:</span>
                    <span style="background: #dbeafe; color: #1e40af; padding: 2px 8px; border-radius: 6px; font-weight: 600; font-size: 0.9rem;">12</span>
                </div>
                <div>
                     <span style="font-weight: 700; color: var(--text-dark);">Routes:</span>
                     <span class="text-gray-500">Normal Operation</span>
                </div>
            </div>
        </div>

        <!-- Recent Data Section -->
        <div class="grid-2 mb-5" style="margin-bottom: 2rem;">
            <!-- Station Schedule -->
            <div class="dashboard-card" style="padding:0; overflow:hidden;">
                <div class="card-header-custom">
                    <span><i class="fas fa-clock me-2"></i> Latest Station Schedules</span>
                </div>
                <!-- Scrollable Container -->
                <div class="table-container">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>Train</th>
                                <th>Route</th>
                                <th>Time</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($jadwalStasiun as $js)
                            <tr>
                                <td style="font-weight:600;">{{ $js->nama_kereta }}</td>
                                <td>{{ $js->stasiun_keberangkatan }} <i class="fas fa-arrow-right mx-1 text-muted" style="font-size:0.7rem;"></i> {{ $js->stasiun_tujuan }}</td>
                                <td>{{ substr($js->jam_keberangkatan, 0, 5) }} - {{ substr($js->jam_tiba, 0, 5) }}</td>
                                <td>
                                    <a href="{{ route('operator.editStation', $js->id) }}" class="btn-custom btn-orange" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">Edit</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Train Routes -->
            <div class="dashboard-card" style="padding:0; overflow:hidden;">
                <div class="card-header-custom" style="background: var(--text-dark);">
                    <span><i class="fas fa-route me-2"></i> Latest Routes</span>
                </div>
                <div class="table-container">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Train</th>
                                <th>Route</th>
                                <th>Price</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($schedules as $sch)
                            <tr>
                                <td>
                                    <span class="badge-custom {{ $sch->train_type == 'Intercity' ? 'bg-intercity' : 'bg-local' }}">
                                        {{ $sch->train_type ?? 'Local' }}
                                    </span>
                                </td>
                                <td style="font-weight:600;">{{ $sch->train_name ?? $sch->Train_Number }}</td>
                                <td>{{ $sch->Departure_Station }} - {{ $sch->Arrival_Station }}</td>
                                <td>Rp{{ number_format($sch->Price_Per_Seat) }}</td>
                                <td>
                                    <div style="display:flex; gap:5px;">
                                        <a href="{{ route('operator.editSchedule', $sch->Schedule_ID) }}" class="btn-custom btn-orange" style="padding: 0.4rem 0.6rem; font-size: 0.75rem;"><i class="fas fa-pen"></i></a>
                                        <a href="{{ route('operator.manageSeats', $sch->Schedule_ID) }}" class="btn-custom btn-primary-custom" style="padding: 0.4rem 0.6rem; font-size: 0.75rem;"><i class="fas fa-couch"></i></a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="grid-2 mb-5" style="margin-bottom: 2rem;">
             <!-- New Registrants -->
             <div class="dashboard-card" style="padding:0; overflow:hidden;">
                <div class="card-header-custom" style="background: var(--text-dark);">
                    <span><i class="fas fa-users me-2"></i> Users List</span>
                </div>
                <div class="table-container">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Balance</th>
                                <th>Registered</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr>
                                <td>
                                    <div style="font-weight:600;display: flex; flex-direction: column;">
                                        <span>{{ $user->Username }}</span>
                                        <span style="font-size:0.8rem; color:var(--text-gray); font-weight: normal;">{{ $user->Email }}</span>
                                    </div>
                                </td>
                                <td>Rp {{ number_format($user->balance ?? 0, 0, ',', '.') }}</td>
                                <td>{{ date('d M y', strtotime($user->Created_At)) }}</td>
                                <td>
                                    <form action="{{ route('operator.deleteUser', $user->User_ID) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-custom btn-danger-custom" style="padding: 0.4rem 0.6rem; font-size: 0.75rem;"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="dashboard-card" style="padding:0; overflow:hidden;">
                <div class="card-header-custom" style="background: var(--text-dark);">
                    <span><i class="fas fa-shopping-cart me-2"></i> Recent Orders</span>
                </div>
                 <div class="table-container">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>User ID</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                            <tr>
                                <td style="font-weight:600;">#{{ $order->id ?? 'N/A' }}</td>
                                <td>{{ $order->user_id ?? 'N/A' }}</td>
                                <td>{{ date('d M y H:i', strtotime($order->created_at ?? '')) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Master Stations Mgmt -->
        <h2 class="section-title"><i class="fas fa-database text-secondary"></i> Master Data Management</h2>
        <div class="grid-2" style="margin-bottom: 2rem;">
            
             <!-- List Master Stations -->
             <div class="dashboard-card" style="padding:0; overflow:hidden;">
                <div class="card-header-custom">
                    <span><i class="fas fa-building me-2"></i> Stations List</span>
                </div>
                <div class="table-container">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Name</th>
                                <th>City</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($masterStations as $ms)
                            <tr>
                                <td><span style="font-family:monospace; font-weight:700; background:#e0e7ff; color:#3730a3; padding:2px 6px; border-radius:4px;">{{ $ms->station_id }}</span></td>
                                <td style="font-weight:600;">{{ $ms->station_name }}</td>
                                <td>{{ $ms->city }}</td>
                                <td>
                                    <div style="display:flex; gap:5px;">
                                        <a href="{{ route('operator.editMasterStation', $ms->id) }}" class="btn-custom btn-orange" style="padding: 0.4rem 0.6rem; font-size: 0.75rem;"><i class="fas fa-pen"></i></a>
                                        <form action="{{ route('operator.deleteMasterStation', $ms->id) }}" method="POST" onsubmit="return confirm('Delete?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-custom btn-danger-custom" style="padding: 0.4rem 0.6rem; font-size: 0.75rem;"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Add Master Station -->
            <div class="dashboard-card">
                 <h3 style="font-size:1.1rem; font-weight:700; color:var(--primary-blue); margin-bottom:1.5rem;">Add New Station</h3>
                 <form action="{{ route('operator.storeMasterStation') }}" method="POST">
                    @csrf
                    <div style="margin-bottom:1rem;">
                        <label class="form-label">Station Code</label>
                        <input type="text" name="station_id" class="form-control-custom" placeholder="e.g. GMR" required>
                    </div>
                    <div style="margin-bottom:1rem;">
                        <label class="form-label">Station Name</label>
                        <input type="text" name="station_name" class="form-control-custom" placeholder="e.g. Gambir" required>
                    </div>
                    <div style="margin-bottom:1.5rem;">
                        <label class="form-label">City / Area</label>
                        <input type="text" name="city" class="form-control-custom" placeholder="e.g. Jakarta Pusat" required>
                    </div>
                    <button type="submit" class="btn-custom btn-primary-custom" style="width:100%; justify-content:center;">
                        <i class="fas fa-plus"></i> Save Station
                    </button>
                </form>
            </div>
        </div>

        <!-- Master Train Mgmt -->
        <h2 class="section-title"><i class="fas fa-train text-secondary"></i> Train Data Management</h2>
        <div class="grid-2" style="margin-bottom: 2rem;">
            
             <!-- List Master Trains -->
             <div class="dashboard-card" style="padding:0; overflow:hidden;">
                <div class="card-header-custom" style="background: var(--text-dark);">
                    <span><i class="fas fa-list me-2"></i> Trains List</span>
                </div>
                <div class="table-container">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($trains as $train)
                            <tr>
                                <td style="font-weight:600;">{{ $train->name }}</td>
                                <td>
                                    <span class="badge-custom {{ $train->type == 'Intercity' ? 'bg-intercity' : 'bg-local' }}" style="font-size: 0.75rem; padding: 2px 6px; border-radius: 4px; background: #eee;">
                                        {{ $train->type }}
                                    </span>
                                </td>
                                <td>
                                    <div style="display:flex; gap:5px;">
                                        <a href="{{ route('operator.editTrain', $train->id) }}" class="btn-custom btn-orange" style="padding: 0.4rem 0.6rem; font-size: 0.75rem;"><i class="fas fa-pen"></i></a>
                                        <form action="{{ route('operator.deleteTrain', $train->id) }}" method="POST" onsubmit="return confirm('Delete Train?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-custom btn-danger-custom" style="padding: 0.4rem 0.6rem; font-size: 0.75rem;"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Add Master Train -->
            <div class="dashboard-card">
                 <h3 style="font-size:1.1rem; font-weight:700; color:var(--primary-blue); margin-bottom:1.5rem;">Add New Train</h3>
                 <form action="{{ route('operator.storeTrain') }}" method="POST">
                    @csrf
                    <div style="margin-bottom:1rem;">
                        <label class="form-label">Train Name</label>
                        <input type="text" name="name" class="form-control-custom" placeholder="e.g. Argo Wilis" required>
                    </div>
                    <div style="margin-bottom:1.5rem;">
                        <label class="form-label">Train Type</label>
                        <select name="type" class="form-control-custom" required>
                            <option value="Local">Local</option>
                            <option value="Intercity">Intercity</option>
                            <option value="Commuter">Commuter</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-custom btn-primary-custom" style="width:100%; justify-content:center;">
                        <i class="fas fa-plus"></i> Save Train
                    </button>
                </form>
            </div>
        </div>

        <!-- Add Data Forms -->
        <h2 class="section-title"><i class="fas fa-plus-circle text-secondary"></i> Add Schedules</h2>
        
        <!-- Station Schedule Form -->
        <div class="dashboard-card mb-4" style="margin-bottom: 2rem;">
            <div style="display:flex; align-items:center; gap:10px; margin-bottom:1.5rem; color:var(--primary-blue);">
                <i class="fas fa-train fa-lg"></i>
                <h3 style="font-size:1.1rem; font-weight:700; margin:0;">Add Station Schedule</h3>
            </div>
             <form action="{{ route('operator.storeStation') }}" method="POST">
                @csrf
                <div class="grid-4" style="margin-bottom:1.5rem;">
                    <div>
                        <label class="form-label">Train Name</label>
                        <input type="text" name="nama_kereta" class="form-control-custom" placeholder="e.g. Argo Bromo" required>
                    </div>
                    <div>
                        <label class="form-label">Departure Station</label>
                        <input type="text" name="stasiun_keberangkatan" class="form-control-custom" placeholder="e.g. Gambir" required>
                    </div>
                    <div>
                        <label class="form-label">Arrival Station</label>
                        <input type="text" name="stasiun_tujuan" class="form-control-custom" placeholder="e.g. Surabaya" required>
                    </div>
                    <div>
                         <label class="form-label">Stopover Stations</label>
                         <input type="text" name="stasiun_disinggahi" class="form-control-custom" placeholder="e.g. Cirebon, Semarang">
                    </div>
                </div>
                <div class="grid-4" style="margin-bottom:1.5rem; grid-template-columns: 1fr 1fr;">
                    <div>
                        <label class="form-label">Departure Time</label>
                        <input type="time" name="jam_keberangkatan" class="form-control-custom" required>
                    </div>
                    <div>
                        <label class="form-label">Arrival Time</label>
                        <input type="time" name="jam_tiba" class="form-control-custom" required>
                    </div>
                </div>
                <button type="submit" class="btn-custom btn-primary-custom">
                    <i class="fas fa-plus"></i> Add Station Data
                </button>
            </form>
        </div>

        <!-- Train Schedule Form -->
        <div class="dashboard-card" style="margin-bottom: 4rem;">
            <div style="display:flex; align-items:center; gap:10px; margin-bottom:1.5rem; color: #059669;">
                <i class="fas fa-calendar-alt fa-lg"></i>
                <h3 style="font-size:1.1rem; font-weight:700; margin:0;">Add Main Schedule</h3>
            </div>
            <form action="{{ route('operator.storeSchedule') }}" method="POST">
                @csrf
                <div class="grid-4" style="margin-bottom:1.5rem;">
                    <div>
                        <label class="form-label">Train Type</label>
                        <select name="train_type" class="form-control-custom" required>
                            <option value="Local">Local</option>
                            <option value="Intercity">Intercity</option>
                        </select>
                    </div>
                    <div>
                    <div>
                        <label class="form-label">Train Name</label>
                        <select name="train_name" class="form-control-custom" required>
                            <option value="">Select Train...</option>
                            @foreach($trains as $t)
                                <option value="{{ $t->name }}">{{ $t->name }} ({{ $t->type }})</option>
                            @endforeach
                        </select>
                    </div>
                     <div>
                        <label class="form-label">Train No.</label>
                        <input type="text" class="form-control-custom" value="Auto-generated" disabled style="background: #f1f5f9; color: #64748b;">
                        <small style="font-size: 10px; color: #64748b;">Will be generated automatically (e.g. KA-xxxx)</small>
                    </div>
                     <div>
                        <label class="form-label">Price</label>
                        <input type="number" name="Price_Per_Seat" class="form-control-custom" placeholder="e.g. 150000" required>
                    </div>
                </div>

                 <div class="grid-4" style="margin-bottom:1.5rem;">
                    <div>
                        <label class="form-label">Origin</label>
                        <select name="Departure_Station" class="form-control-custom" required>
                            <option value="">Select Origin...</option>
                            @foreach($masterStations as $station)
                                <option value="{{ $station->station_name }}">{{ $station->station_name }} ({{ $station->city }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Destination</label>
                        <select name="Arrival_Station" class="form-control-custom" required>
                            <option value="">Select Destination...</option>
                            @foreach($masterStations as $station)
                                <option value="{{ $station->station_name }}">{{ $station->station_name }} ({{ $station->city }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Departure Time</label>
                        <input type="time" name="Departure_Time" class="form-control-custom" required>
                    </div>
                    <div>
                         <label class="form-label">Arrival Time</label>
                         <input type="time" name="Arrival_Time" class="form-control-custom" required>
                    </div>
                </div>

                <button type="submit" class="btn-custom btn-success-custom">
                    <i class="fas fa-plus"></i> Add Schedule
                </button>
            </form>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tables = document.querySelectorAll('.table-custom');
            
            tables.forEach(table => {
                const headers = table.querySelectorAll('th');
                
                headers.forEach((header, index) => {
                    // Skip action column (usually last)
                    if (header.innerText.toLowerCase().includes('action')) return;
                    
                    // Add sort icon placeholder
                    const icon = document.createElement('i');
                    icon.className = 'fas fa-sort sort-icon';
                    header.appendChild(icon);
                    
                    header.addEventListener('click', () => {
                        const isAscending = header.classList.contains('sort-asc');
                        
                        // Reset all headers in this table
                        headers.forEach(h => {
                            h.classList.remove('sort-asc', 'sort-desc');
                            const i = h.querySelector('.sort-icon');
                            if (i) i.className = 'fas fa-sort sort-icon';
                        });
                        
                        // Toggle sort direction
                        if (isAscending) {
                            header.classList.add('sort-desc');
                            header.querySelector('.sort-icon').className = 'fas fa-sort-down sort-icon';
                            sortTable(table, index, false);
                        } else {
                            header.classList.add('sort-asc');
                            header.querySelector('.sort-icon').className = 'fas fa-sort-up sort-icon';
                            sortTable(table, index, true);
                        }
                    });
                });
            });

            function sortTable(table, colIndex, ascending) {
                const tbody = table.querySelector('tbody');
                const rows = Array.from(tbody.querySelectorAll('tr'));
                
                const sortedRows = rows.sort((a, b) => {
                    let aVal = a.cells[colIndex].innerText.trim();
                    let bVal = b.cells[colIndex].innerText.trim();
                    
                    // Handle numbers (remove currency/RP if present)
                    const aNum = parseFloat(aVal.replace(/Rp|[^\d.-]/g, ''));
                    const bNum = parseFloat(bVal.replace(/Rp|[^\d.-]/g, ''));
                    
                    if (!isNaN(aNum) && !isNaN(bNum)) {
                        return ascending ? aNum - bNum : bNum - aNum;
                    }
                    
                    // Default string sort
                    return ascending 
                        ? aVal.localeCompare(bVal, undefined, {numeric: true, sensitivity: 'base'})
                        : bVal.localeCompare(aVal, undefined, {numeric: true, sensitivity: 'base'});
                });
                
                // Re-append sorted rows
                while (tbody.firstChild) {
                    tbody.removeChild(tbody.firstChild);
                }
                tbody.append(...sortedRows);
            }
        });
    </script>

</body>
</html>