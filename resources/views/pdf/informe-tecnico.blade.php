@php
    // Colores base del diseño
    $cAzul = '#1c4774'; // títulos, bordes fuertes
    $cAzulClaro = '#bcd0e6'; // líneas delgadas
    $cFila = '#d6e4f5'; // fondo de fila par
    $cFilaAlt = '#e8f1fb'; // fondo de fila impar

    // Helper para “checkbox” visual en PDF
    $box = function ($value, $expect = 'SI') {
        return $value === $expect ? '☒' : '☐';
    };
@endphp
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Informe Técnico</title>
    <style>
        @page {
            margin: 24mm 16mm 20mm 16mm;
        }

        body {
            font-family: "DejaVu Sans", sans-serif;
            color: #0f1f33;
            font-size: 13.5px;
        }

        .header {
            position: relative;
            height: 80px;
            margin-bottom: 10px;
        }

        .logo {
            position: absolute;
            left: 0;
            top: 0;
            height: 46px;
        }

        .corner {
            position: absolute;
            right: -6px;
            top: -12px;
            height: 80px;
        }

        /* cinta/triángulo */

        .title {
            text-align: center;
            font-weight: 800;
            font-size: 28px;
            color: {{ $cAzul }};
            letter-spacing: .5px;
        }

        .hr-strong {
            height: 3px;
            background: {{ $cAzul }};
            margin: 8px 0 6px;
        }

        .hr-thin {
            height: 1px;
            background: {{ $cAzulClaro }};
            margin: 0 0 12px;
        }

        .nro-wrap {
            text-align: right;
            font-weight: 800;
            color: {{ $cAzul }};
            margin-bottom: 8px;
        }

        .nro-chip {
            display: inline-block;
            padding: 4px 10px;
            border: 1px solid {{ $cAzulClaro }};
            border-radius: 8px;
            background: #edf4fd;
        }

        .sec {
            font-weight: 800;
            color: {{ $cAzul }};
            font-size: 16px;
            margin: 10px 0 8px;
        }

        table.meta {
            width: 100%;
            border-collapse: collapse;
        }

        table.meta td {
            border: 1px solid {{ $cAzulClaro }};
            padding: 7px 10px;
        }

        table.meta td.key {
            width: 280px;
            font-weight: 800;
            color: {{ $cAzul }};
            background: #d4e3f7;
        }

        table.meta tr:nth-child(odd) td.val {
            background: {{ $cFilaAlt }};
        }

        table.meta tr:nth-child(even) td.val {
            background: {{ $cFila }};
        }

        .img-frame {
            margin: 14px auto 4px;
            width: 86%;
            padding: 8px;
            border: 3px solid {{ $cAzul }};
            border-radius: 4px;
            text-align: center;
            box-shadow: inset 0 0 0 3px #0f2745;
            /* doble borde */
        }

        .img-frame img {
            max-width: 100%;
            max-height: 620px;
        }

        .fig {
            text-align: center;
            font-size: 12px;
            color: #394f6a;
            margin-top: 6px;
        }
    </style>
</head>

<body>

    {{-- Cabecera --}}
    <div class="header">
        @if (!empty($logo))
            <img class="logo" src="{{ $logo }}" alt="Logo">
        @endif
        @if (!empty($corner))
            <img class="corner" src="{{ $corner }}" alt="Marca">
        @endif
    </div>

    <div class="title">INFORME TÉCNICO</div>
    <div class="hr-strong"></div>

    <div class="nro-wrap"><span class="nro-chip">N° DE INFORME: {{ $numero }}</span></div>

    {{-- 1. DATOS GENERALES --}}
    <div class="sec">1. DATOS GENERALES</div>
    <table class="meta">
        <tr>
            <td class="key">Cliente:</td>
            <td class="val">{{ $cliente }}</td>
        </tr>
        <tr>
            <td class="key">Agencia:</td>
            <td class="val">{{ $agencia }}</td>
        </tr>
        <tr>
            <td class="key">Fecha de Ingreso:</td>
            <td class="val">{{ $fecha_ingreso }}</td>
        </tr>
        <tr>
            <td class="key">Fecha de Revisión:</td>
            <td class="val">{{ $fecha_revision }}</td>
        </tr>
        <tr>
            <td class="key">Técnico Responsable de derivación:</td>
            <td class="val">{{ $tecnico }}</td>
        </tr>
        <tr>
            <td class="key">Informe de la derivación:</td>
            <td class="val">{{ $derivacion }}</td>
        </tr>
    </table>

    @if (!empty($imagen))
        <div class="img-frame"><img src="{{ $imagen }}" alt="Informe de derivación"></div>
        <div class="fig">FIGURA N° 01</div>
    @endif

    {{-- 2. DATOS DEL EQUIPO --}}
    <div class="sec">2. DATOS DEL EQUIPO</div>
    <table class="meta">
        <tr>
            <td class="key">Número Inventario:</td>
            <td class="val">{{ $n_inventario }}</td>
        </tr>
        <tr>
            <td class="key">Marca / Modelo:</td>
            <td class="val">{{ $marca_modelo }}</td>
        </tr>
        <tr>
            <td class="key">Número de Serie:</td>
            <td class="val">{{ $n_serie }}</td>
        </tr>
        <tr>
            <td class="key">Contador:</td>
            <td class="val">{{ $contador }}</td>
        </tr>
        <tr>
            <td class="key">Versión de Software:</td>
            <td class="val">{{ $version_sw }}</td>
        </tr>
        <tr>
            <td class="key">Accesorios Incluidos:</td>
            <td class="val">{{ $accesorios }}</td>
        </tr>
    </table>

    {{-- 3. ESTADO INICIAL DEL EQUIPO --}}
    <div class="sec">3. ESTADO INICIAL DEL EQUIPO</div>
    <table style="width:100%; border-collapse:collapse; margin-bottom:8px">
        <tr>
            <td style="padding:6px 0; font-weight:800;">OBSERVACIONES INICIALES:</td>
        </tr>
        <tr>
            <td
                style="border-top:1px solid {{ $cAzulClaro }}; border-bottom:1px solid {{ $cAzulClaro }}; padding:8px 4px;">
                <span style="font-weight:800; color:{{ $cAzul }}">Equipo inicializa (Power On):</span>
                &nbsp; {{ $box($power_on, 'SI') }} SI &nbsp;&nbsp; {{ $box($power_on, 'NO') }} NO
            </td>
        </tr>
        @if (!empty($obs_iniciales))
            <tr>
                <td style="padding:8px 4px;">{{ $obs_iniciales }}</td>
            </tr>
        @endif
    </table>

    <div style="font-weight:800; color:#5c79b9; font-size:18px; margin:8px 0 6px">WORKSHOP</div>
    <table class="meta">
        <tr>
            <td class="key">Evidencia de caída y/o golpe:</td>
            <td class="val">{{ $box($evidencia_caida, 'SI') }} SI &nbsp;&nbsp; {{ $box($evidencia_caida, 'NO') }}
                NO
            </td>
        </tr>
        <tr>
            <td class="key">Cambio de repuestos Frustrado:</td>
            <td class="val">{{ $box($repuesto_frustrado, 'SI') }} SI &nbsp;&nbsp;
                {{ $box($repuesto_frustrado, 'NO') }} NO</td>
        </tr>
        <tr>
            <td class="key">Detallar Observaciones:</td>
            <td class="val">{{ $obs_detalle }}</td>
        </tr>
    </table>

    {{-- Evidencia fotográfica --}}
    <div class="sec" style="margin-top:12px">EVIDENCIA FOTOGRÁFICA:</div>
    <table style="width:100%; border-collapse:collapse;">
        <tr>
            <td style="width:50%; vertical-align:top; padding-right:10px;">
                @if (!empty($foto_1))
                    <div class="img-frame"><img src="{{ $foto_1 }}" alt="Evidencia 1"></div>
                    <div class="fig">FIGURA N° 02</div>
                @endif
            </td>
            <td style="width:50%; vertical-align:top; padding-left:10px;">
                @if (!empty($foto_2))
                    <div class="img-frame"><img src="{{ $foto_2 }}" alt="Evidencia 2"></div>
                    <div class="fig">FIGURA N° 03</div>
                @endif
            </td>
        </tr>
    </table>

    {{-- === 4. EVALUACIÓN TÉCNICA === --}}
    <div class="sec">4. EVALUACIÓN TÉCNICA</div>

    <table class="meta">
        <tr>
            <td class="key">Calibración de sensores:</td>
            <td class="val" style="text-align:right; font-weight:800;">{{ $calibracion_status }}</td>
        </tr>
        <tr>
            <td class="key">Detallar Observaciones:</td>
            <td class="val">
                @if (!empty($obs_eval_list))
                    <table style="width:100%; border-collapse:collapse;">
                        @foreach ($obs_eval_list as $li)
                            <tr>
                                <td style="width:18px; color:#233f63;">➤</td>
                                <td>{{ $li }}</td>
                            </tr>
                        @endforeach
                    </table>
                @endif
            </td>
        </tr>
    </table>

    <div style="font-weight:800; color:#3d66a8; margin:10px 0 4px;">FALLAS ENCONTRADAS:</div>
    @if (!empty($fallas_list))
        <table style="width:100%; border-collapse:collapse; margin-bottom:6px;">
            @foreach ($fallas_list as $li)
                <tr>
                    <td style="width:18px; color:#233f63;">➤</td>
                    <td>{{ $li }}</td>
                </tr>
            @endforeach
        </table>
    @endif

    <div style="font-weight:800; color:#3d66a8; margin:8px 0 4px;">PROCEDIMIENTOS REALIZADOS:</div>
    @if (!empty($proced_list))
        <table style="width:100%; border-collapse:collapse; margin-bottom:6px;">
            @foreach ($proced_list as $li)
                <tr>
                    <td style="width:18px; color:#233f63;">➤</td>
                    <td>{{ $li }}</td>
                </tr>
            @endforeach
        </table>
    @endif

    <div style="font-weight:800; color:#5c79b9; font-size:18px; margin:10px 0 2px;">WORKSHOP</div>
    <div style="font-weight:800; color:#4170c3; margin:0 0 8px;">CAPTURAS DE VALORES, SENSORES DE PRESENCIA Y
        VALIDACIÓN:</div>

    @if (!empty($capturas))
        <table style="width:100%; border-collapse:collapse;">
            @php $start = 4; @endphp
            @foreach (array_chunk($capturas, 2) as $fila)
                <tr>
                    @foreach ($fila as $i => $src)
                        <td style="width:50%; vertical-align:top; padding:8px;">
                            <div class="img-frame"><img src="{{ $src }}" alt="Captura"></div>
                            <div class="fig">FIGURA N° {{ str_pad($start, 2, '0', STR_PAD_LEFT) }}</div>
                        </td>
                        @php $start++; @endphp
                    @endforeach
                    @if (count($fila) === 1)
                        <td style="width:50%;"></td> {{-- celda vacía si impar --}}
                    @endif
                </tr>
            @endforeach
        </table>
    @endif
    {{-- === 5. ACCIONES FINALES SUGERIDAS === --}}
    <div class="sec">5. ACCIONES FINALES SUGERIDAS</div>

    <table style="width:100%; border-collapse:collapse; margin-bottom:8px;">
        <tr>
            <td style="padding:6px 8px;">{{ $box($acciones['despacho'], 'SI') }} DESPACHO DE EQUIPO</td>
            <td style="padding:6px 8px;">{{ $box($acciones['cambio'], 'SI') }} CAMBIO DE REPUESTOS</td>
            <td style="padding:6px 8px;">{{ $box($acciones['no_rep'], 'SI') }} EQUIPO NO REPARABLE</td>
        </tr>
    </table>

    {{-- Indispensables --}}
    <div style="font-weight:800; color:#3d66a8; margin:6px 0 4px;">RELACIÓN DE REPUESTOS (INDISPENSABLE):</div>
    @if (!empty($req_parts))
        <table style="width:100%; border-collapse:collapse; margin-bottom:8px;">
            <tr style="font-weight:800; color:#1c4774;">
                <td style="width:65%; padding:6px 8px;">NOMBRE DEL REPUESTO</td>
                <td style="width:35%; padding:6px 8px;">CANTIDAD DEL REPUESTO</td>
            </tr>
            @foreach ($req_parts as $p)
                <tr>
                    <td style="padding:6px 8px; border-bottom:1px solid {{ $cAzulClaro }};">➤ {{ $p['nombre'] }}
                    </td>
                    <td style="padding:6px 8px; border-bottom:1px solid {{ $cAzulClaro }}; text-align:left;">➤
                        {{ str_pad($p['cantidad'], 2, '0', STR_PAD_LEFT) }}</td>
                </tr>
            @endforeach
        </table>
    @endif

    {{-- Recomendados --}}
    <div style="font-weight:800; color:#3d66a8; margin:6px 0 4px;">RELACIÓN DE REPUESTOS (RECOMENDADOS ADICIONALES):
    </div>
    @if (!empty($add_parts))
        <table style="width:100%; border-collapse:collapse; margin-bottom:8px;">
            <tr style="font-weight:800; color:#1c4774;">
                <td style="width:65%; padding:6px 8px;">NOMBRE DEL REPUESTO</td>
                <td style="width:35%; padding:6px 8px;">CANTIDAD DEL REPUESTO</td>
            </tr>
            @foreach ($add_parts as $p)
                <tr>
                    <td style="padding:6px 8px; border-bottom:1px solid {{ $cAzulClaro }};">➤ {{ $p['nombre'] }}
                    </td>
                    <td style="padding:6px 8px; border-bottom:1px solid {{ $cAzulClaro }};">➤
                        {{ str_pad($p['cantidad'], 2, '0', STR_PAD_LEFT) }}</td>
                </tr>
            @endforeach
        </table>
    @endif

    {{-- === 6. ESTADO DE APROBACIÓN === --}}
    <div class="sec">6. ESTADO DE APROBACIÓN</div>
    <table style="width:100%; border-collapse:collapse; margin-bottom:8px;">
        <tr>
            <td style="padding:6px 8px;">
                {{ $box($estado_aprob === 'APROBADOS' ? 'SI' : 'NO', 'SI') }} CAMBIO DE REPUESTOS APROBADOS
            </td>
        </tr>
        <tr>
            <td style="padding:6px 8px;">
                {{ $box($estado_aprob === 'DENEGADOS' ? 'SI' : 'NO', 'SI') }} CAMBIO DE REPUESTOS DENEGADOS
            </td>
        </tr>
    </table>

    {{-- === 7. CONCLUSIONES === --}}
    <div class="sec">7. CONCLUSIONES</div>
    <div style="padding:6px 8px;">
        {{-- DomPDF soporta <p>, <ul>, <ol>, <li>, <b>, <i>, <u>, <br>. Ya viene sanitizado. --}}
        {!! $conclusiones_html !!}
    </div>

    {{-- === 8. VALIDACIÓN Y FIRMAS === --}}
    <div class="sec" style="margin-top:10px;">8. VALIDACIÓN Y FIRMAS</div>
    <table style="width:100%; border-collapse:collapse; margin-top:6px; font-size:12px;">
        <tr style="font-weight:800; color:#1c4774;">
            <td style="border:1px solid {{ $cAzulClaro }}; padding:6px 8px;">ELABORADO POR:</td>
            <td style="border:1px solid {{ $cAzulClaro }}; padding:6px 8px;">REVISADO POR:</td>
            <td style="border:1px solid {{ $cAzulClaro }}; padding:6px 8px;">APROBADO POR:</td>
        </tr>
        <tr style="height:70px;">
            <td style="border:1px solid {{ $cAzulClaro }}; padding:6px 8px;">Firma:</td>
            <td style="border:1px solid {{ $cAzulClaro }}; padding:6px 8px;">Firma:</td>
            <td style="border:1px solid {{ $cAzulClaro }}; padding:6px 8px;">Firma:</td>
        </tr>
        <tr>
            <td style="border:1px solid {{ $cAzulClaro }}; padding:8px; text-align:center;">
                <div style="font-weight:800;">{{ $tecnico ?: '____________________' }}</div>
                <div style="font-size:11px;">TÉCNICO RESPONSABLE</div>
            </td>
            <td style="border:1px solid {{ $cAzulClaro }}; padding:8px; text-align:center;">
                <div style="font-weight:800;">{{ $revisado_nombre ?: '____________________' }}</div>
                <div style="font-size:11px;">{{ $revisado_cargo }}</div>
            </td>
            <td style="border:1px solid {{ $cAzulClaro }}; padding:8px; text-align:center;">
                <div style="font-weight:800;">{{ $aprobado_nombre ?: '____________________' }}</div>
                <div style="font-size:11px;">{{ $aprobado_cargo }}</div>
            </td>
        </tr>
    </table>



</body>

</html>
