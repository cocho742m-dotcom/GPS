<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Reporte de Operaciones - {{ $buque->nombre }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #5d55fa;
            /* Indigo-600 */
            padding-bottom: 10px;
        }

        .header h1 {
            color: #5d55fa;
            margin: 0;
            text-transform: uppercase;
        }

        .header p {
            margin: 5px 0 0;
            color: #666;
        }

        .summary {
            margin-bottom: 20px;
            padding: 10px;
            background-color: #f3f4f6;
            border-radius: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #5d55fa;
            color: white;
            text-transform: uppercase;
            font-size: 9px;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .alert-row {
            background-color: #fee2e2 !important;
            /* Red-100 */
        }

        .alert-text {
            color: #dc2626;
            /* Red-600 */
            font-weight: bold;
        }

        .photo-cell img {
            max-width: 80px;
            max-height: 80px;
            border-radius: 4px;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 5px;
        }
    </style>
</head>

<body>
    <div class="header">
        <img src="{{ public_path('images/wss_logo.png') }}" style="width: 250px; height: auto;" alt="WSS Logo">
        <h1>WSS - REPORTE DE SEGUIMIENTO GPS</h1>
        <p>Buque: <strong>{{ $buque->nombre }}</strong> | Fecha de Emisión: {{ date('d/m/Y H:i') }}</p>
    </div>

    <div class="summary">
        <strong>Resumen:</strong> {{ $movimientos->count() }} Movimientos registrados.
    </div>

    <table>
        <thead>
            <tr>
                <th width="10%">Foto</th>
                <th width="15%">Vehículo / Placa</th>
                <th width="15%">Operación</th>
                <th width="20%">Tiempos</th>
                <th width="15%">Duración / Vel.</th>
                <th width="25%">Observaciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($movimientos as $mov)
            @php
            $start = \Carbon\Carbon::parse($mov->fecha_ingreso);
            $end = $mov->fecha_salida ? \Carbon\Carbon::parse($mov->fecha_salida) : null;
            $durationMinutes = $end ? $start->diffInMinutes($end) : 0;
            $isLongDuration = $durationMinutes > 45;
            $isSpeeding = $mov->velocidad > 20;

            $rowClass = ($isLongDuration || $isSpeeding) ? 'alert-row' : '';
            @endphp
            <tr class="{{ $rowClass }}">
                <td class="photo-cell">
                    @if($mov->foto_base64)
                    <img src="{{ $mov->foto_base64 }}" alt="Foto">
                    @else
                    <span style="color:#ccc;">Sin foto</span>
                    @endif
                </td>
                <td>
                    <strong>{{ $mov->vehiculo->placa ?? 'N/A' }}</strong><br>
                    <small>Bodega: {{ $mov->bodega }}</small>
                </td>
                <td>
                    {{ $mov->tipo_movimiento }}
                </td>
                <td>
                    Ingreso: {{ $start->format('d/m/Y H:i') }}<br>
                    Salida: {{ $end ? $end->format('d/m/Y H:i') : 'En curso' }}
                </td>
                <td>
                    Duration:
                    <span class="{{ $isLongDuration ? 'alert-text' : '' }}">
                        {{ $end ? $start->diff($end)->format('%H:%I') . ' hrs' : '-' }}
                    </span>
                    <br>
                    Vel:
                    <span class="{{ $isSpeeding ? 'alert-text' : '' }}">
                        {{ $mov->velocidad ?? 0 }} km/h
                    </span>
                </td>
                <td>
                    {{ $mov->observaciones }}
                    @if($isLongDuration)
                    <br><span class="alert-text">[!] Excede 45 min</span>
                    @endif
                    @if($isSpeeding)
                    <br><span class="alert-text">[!] Exceso velocidad</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Generado por Sistema WSS GPS &copy; {{ date('Y') }}
    </div>
</body>

</html>