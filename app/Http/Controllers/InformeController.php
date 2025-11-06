<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Normalizer;

class InformeController extends Controller
{
    /** Limpia y normaliza texto a UTF-8 seguro para DomPDF */
    private function normalizeUtf8(?string $s): string
    {
        if ($s === null) return '';
        $enc = mb_detect_encoding($s, ['UTF-8', 'ISO-8859-1', 'Windows-1252'], true);
        if ($enc && $enc !== 'UTF-8') $s = mb_convert_encoding($s, 'UTF-8', $enc);
        if (class_exists(Normalizer::class)) $s = Normalizer::normalize($s, Normalizer::NFC);
        $s = preg_replace('/[\p{C}&&[^\r\n\t]]/u', '', $s); // quita controles
        return trim($s);
    }

    /** Convierte un UploadedFile a data URI base64 */
    private function fileToBase64($file): ?string
    {
        if (!$file) return null;
        return 'data:' . $file->getMimeType() . ';base64,' . base64_encode(file_get_contents($file->getRealPath()));
    }

    /** Convierte una ruta absoluta a data URI base64 */
    private function pathToBase64(?string $absPath): ?string
    {
        if (!$absPath || !file_exists($absPath)) return null;
        $mime = mime_content_type($absPath);
        return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($absPath));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'numero'         => 'required|string|max:20',
            'cliente'        => 'required|string|max:120',
            'agencia'        => 'required|string|max:120',
            'fecha_ingreso'  => 'required|date',
            'fecha_revision' => 'required|date',
            'tecnico'        => 'required|string|max:120',
            'derivacion'     => 'nullable|string|max:1000',
            'imagen'         => 'nullable|image|max:10240',

            'n_inventario'   => 'required|string|max:50',
            'marca_modelo'   => 'required|string|max:100',
            'n_serie'        => 'required|string|max:80',
            'contador'       => 'nullable|string|max:50',
            'version_sw'     => 'nullable|string|max:50',
            'accesorios'     => 'nullable|string|max:100',

            'obs_iniciales'      => 'nullable|string|max:2000',
            'power_on'           => 'required|in:SI,NO',
            'evidencia_caida'    => 'required|in:SI,NO',
            'repuesto_frustrado' => 'required|in:SI,NO',
            'obs_detalle'        => 'nullable|string|max:2000',
            'foto_1'             => 'nullable|image|max:10240',
            'foto_2'             => 'nullable|image|max:10240',

            'estado_calibracion' => 'required|in:SUCCESS,FAILURE',
            'obs_eval'           => 'nullable|string|max:5000',
            'fallas'             => 'nullable|string|max:5000',
            'proced'             => 'nullable|string|max:5000',
            'capturas'           => 'nullable|array|max:10',
            'capturas.*'         => 'image|max:10240',

            'accion_despacho'     => 'nullable|in:SI',
            'accion_cambio'       => 'nullable|in:SI',
            'accion_no_reparable' => 'nullable|in:SI',

            'req_nombre'   => 'nullable|array',
            'req_nombre.*' => 'nullable|string|max:120',
            'req_cantidad'   => 'nullable|array',
            'req_cantidad.*' => 'nullable|integer|min:1|max:999',

            'add_nombre'   => 'nullable|array',
            'add_nombre.*' => 'nullable|string|max:120',
            'add_cantidad'   => 'nullable|array',
            'add_cantidad.*' => 'nullable|integer|min:1|max:999',

            'wk_texto'   => 'nullable|array',
            'wk_texto.*' => 'nullable|string|max:200',

            'estado_aprob'      => 'required|in:APROBADOS,DENEGADOS',
            'conclusiones_html' => 'nullable|string|max:10000',

        ]);

        $allow = '<b><strong><i><em><u><ul><ol><li><p><br>';
        $conclusiones_html = strip_tags($data['conclusiones_html'] ?? '', $allow);

        // Firmas (no vienen del form). Puedes ponerlos en .env o config si quieres.
        $revisado_nombre  = 'RUBÉN A. ZÁRATE RIOS';
        $revisado_cargo   = 'JEFE DE TALLER';
        $aprobado_nombre  = '';  // queda en blanco para llenar a mano
        $aprobado_cargo   = 'INGENIERO RESPONSABLE';

        // Helper para armar pares nombre-cantidad (filtra vacíos)
        $zipParts = function (?array $noms, ?array $cants) {
            $out = [];
            $noms = $noms ?? [];
            $cants = $cants ?? [];
            $len = max(count($noms), count($cants));
            for ($i = 0; $i < $len; $i++) {
                $nom = trim($noms[$i] ?? '');
                $qty = $cants[$i] ?? null;
                if ($nom !== '' && $qty !== null && $qty !== '') $out[] = ['nombre' => $nom, 'cantidad' => (int)$qty];
            }
            return $out;
        };
        $acciones = [
            'despacho' => $request->boolean('accion_despacho') ? 'SI' : 'NO',
            'cambio'   => $request->boolean('accion_cambio') ? 'SI' : 'NO',
            'no_rep'   => $request->boolean('accion_no_reparable') ? 'SI' : 'NO',
        ];

        $reqParts = $zipParts($data['req_nombre'] ?? null, $data['req_cantidad'] ?? null);
        $addParts = $zipParts($data['add_nombre'] ?? null, $data['add_cantidad'] ?? null);

        $wk = [];
        $tx = $data['wk_texto'] ?? [];
        $qt = $data['wk_cant'] ?? [];
        $len = max(count($tx), count($qt));
        for ($i = 0; $i < $len; $i++) {
            $t = trim($tx[$i] ?? '');
            $q = $qt[$i] ?? null;
            if ($t !== '' || $q !== null) $wk[] = ['texto' => $t, 'cantidad' => $q];
        }

        $clean = fn($v) => $this->normalizeUtf8($v);
        $lines = function (?string $txt) use ($clean) {
            $txt = $clean($txt ?? '');
            $arr = preg_split("/\r\n|\n|\r/", $txt);
            return array_values(array_filter(array_map('trim', $arr), fn($x) => $x !== ''));
        };

        $capturas = [];
        if ($request->hasFile('capturas')) {
            foreach ($request->file('capturas') as $file) {
                $capturas[] = $this->fileToBase64($file);
            }
        }
        $clean = fn($v) => $this->normalizeUtf8($v);

        // Imagen principal y fotos en base64
        $imgBase64 = $request->hasFile('imagen') ? $this->fileToBase64($request->file('imagen')) : null;
        $foto1     = $request->hasFile('foto_1')  ? $this->fileToBase64($request->file('foto_1'))  : null;
        $foto2     = $request->hasFile('foto_2')  ? $this->fileToBase64($request->file('foto_2'))  : null;

        // Logo/corner como base64 (más robusto con DomPDF)
        $logoB64   = $this->pathToBase64(public_path('logo.png'));            // ajusta rutas
        $cornerB64 = $this->pathToBase64(public_path('header-corner.png'));   // si lo usas

        $viewData = [
            // Sección 1
            'numero'         => $clean($data['numero']),
            'cliente'        => mb_strtoupper($clean($data['cliente']), 'UTF-8'),
            'agencia'        => mb_strtoupper($clean($data['agencia']), 'UTF-8'),
            'fecha_ingreso'  => Carbon::parse($data['fecha_ingreso'])->format('d/m/Y'),
            'fecha_revision' => Carbon::parse($data['fecha_revision'])->format('d/m/Y'),
            'tecnico'        => mb_strtoupper($clean($data['tecnico']), 'UTF-8'),
            'derivacion'     => $clean($data['derivacion'] ?? ''),
            'imagen'         => $imgBase64,
            'logo'           => $logoB64,
            'corner'         => $cornerB64,

            // Sección 2
            'n_inventario'   => mb_strtoupper($clean($data['n_inventario']), 'UTF-8'),
            'marca_modelo'   => mb_strtoupper($clean($data['marca_modelo']), 'UTF-8'),
            'n_serie'        => mb_strtoupper($clean($data['n_serie']), 'UTF-8'),
            'contador'       => $clean($data['contador'] ?? ''),
            'version_sw'     => $clean($data['version_sw'] ?? ''),
            'accesorios'     => $clean($data['accesorios'] ?? ''),

            // Sección 3
            'obs_iniciales'      => $clean($data['obs_iniciales'] ?? ''),
            'power_on'           => $clean($data['power_on']),
            'evidencia_caida'    => $clean($data['evidencia_caida']),
            'repuesto_frustrado' => $clean($data['repuesto_frustrado']),
            'obs_detalle'        => $clean($data['obs_detalle'] ?? ''),
            'foto_1'             => $foto1,
            'foto_2'             => $foto2,

            'calibracion_status' => $clean($data['estado_calibracion']),
            'obs_eval_list'      => $lines($data['obs_eval'] ?? ''),
            'fallas_list'        => $lines($data['fallas'] ?? ''),
            'proced_list'        => $lines($data['proced'] ?? ''),
            'capturas'           => $capturas,   // array de data-uris
            'acciones'   => $acciones,
            'req_parts'  => $reqParts,
            'add_parts'  => $addParts,
            'wk_items'   => $wk,

            'estado_aprob'      => $data['estado_aprob'],
            'conclusiones_html' => $conclusiones_html,
            'revisado_nombre'   => $revisado_nombre,
            'revisado_cargo'    => $revisado_cargo,
            'aprobado_nombre'   => $aprobado_nombre,
            'aprobado_cargo'    => $aprobado_cargo,
        ];

        $pdf = Pdf::loadView('pdf.informe-tecnico', $viewData)
            ->setPaper('a4', 'portrait')
            ->set_option('defaultFont', 'DejaVu Sans');  // <- clave

        $filename = 'Informe_Tecnico_' . $viewData['numero'] . '.pdf';
        return $pdf->download($filename);
        // o ->stream($filename);
    }
}
