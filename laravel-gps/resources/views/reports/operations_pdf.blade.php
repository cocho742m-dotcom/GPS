<!DOCTYPE html>
<html>

<head>
    <title>Reporte de Operaciones</title>
    <style>
        body {
            font-family: 'Helvetica', sans-serif;
            color: #333;
            line-height: 1.6;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #eee;
            padding-bottom: 20px;
        }

        .logo {
            max-width: 150px;
            margin-bottom: 10px;
        }

        .title {
            font-size: 24px;
            font-weight: bold;
            color: #2c3e50;
            margin: 0;
        }

        .subtitle {
            font-size: 14px;
            color: #7f8c8d;
            margin-top: 5px;
        }

        .stats-container {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }

        .stat-box {
            display: table-cell;
            text-align: center;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            width: 33%;
        }

        .stat-value {
            font-size: 20px;
            font-weight: bold;
            color: #2980b9;
        }

        .stat-label {
            font-size: 12px;
            text-transform: uppercase;
            color: #95a5a6;
        }

        .chart-container {
            text-align: center;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            margin-bottom: 20px;
        }

        th {
            background-color: #34495e;
            color: white;
            padding: 10px;
            text-align: left;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }

        .vehicle-photo {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #ddd;
        }

        .badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
        }

        .badge-entry {
            background-color: #e8f5e9;
            color: #2e7d32;
        }

        .badge-exit {
            background-color: #ffebee;
            color: #c62828;
        }

        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 10px;
            color: #95a5a6;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
    </style>
</head>

<body>
    <div class="header">
        <!-- Assuming logo is in public/images/logo_principal.png. DomPDF needs absolute path or base64 -->
        <img src="{{ public_path('images/logo_principal.png') }}" class="logo" alt="WSS Logo">
        <h1 class="title">Informe Operativo de Vehículos</h1>
        <p class="subtitle">Generado el: {{ $date }}</p>
    </div>

    <div class="stats-container">
        <div class="stat-box">
            <div class="stat-value">{{ $totalMovimientos }}</div>
            <div class="stat-label">Total Operaciones</div>
        </div>
        <div class="stat-box" style="width: 33%;"> <!-- Spacer --> </div>
        <div class="stat-box">
            <div class="stat-value">{{ $vehiculosActivos }}</div>
            <div class="stat-label">Vehículos Activos</div>
        </div>
    </div>

    <div class="chart-container">
        <h3>Distribución por Tipo de Vehículo</h3>
        <img src="{{ $chartUrl }}" style="max-width: 400px;" />
    </div>

    <table>
        <thead>
            <tr>
                <th>Vehículo</th>
                <th>Tipo</th>
                <th>Operación</th>
                <th>Motonave</th>
                <th>Tiempos</th>
                <th>Foto</th>
            </tr>
        </thead>
        <tbody>
            @foreach($movimientos as $mov)
            <tr>
                <td>
                    <strong>{{ $mov->vehiculo->placa }}</strong>
                </td>
                <td>{{ ucfirst($mov->vehiculo->tipo) }}</td>
                <td>
                    <span class="badge {{ $mov->tipo_movimiento == 'ingreso' ? 'badge-entry' : 'badge-exit' }}">
                        {{ ucfirst($mov->tipo_movimiento) }}
                    </span>
                </td>
                <td>{{ optional($mov->buque)->nombre ?? 'N/A' }}</td>
                <td>
                    <div>In: {{ $mov->fecha_ingreso ? \Carbon\Carbon::parse($mov->fecha_ingreso)->format('H:i') : '-' }}</div>
                    <div>Out: {{ $mov->fecha_salida ? \Carbon\Carbon::parse($mov->fecha_salida)->format('H:i') : '-' }}</div>
                </td>
                <td>
                    @if($mov->foto_base64)
                    <img src="{{ $mov->foto_base64 }}" class="vehicle-photo" />
                    @else
                    <span style="color: #ccc;">No foto</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        WSS GPS - Reporte Generado Automáticamente
    </div>
</body>

</html>