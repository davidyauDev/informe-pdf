<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Informe Técnico</title>

    <!-- ✅ Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">
    <div class="max-w-4xl mx-auto p-6 bg-white rounded-xl shadow-lg mt-10">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Informe Técnico</h1>
        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-3 text-red-700">
                <div class="font-semibold mb-1">Revisa los campos:</div>
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('informes.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label for="numero" class="block text-sm font-medium text-gray-700">N° de Informe</label>
                <input id="numero" name="numero" type="text" required
                    class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="cliente" class="block text-sm font-medium text-gray-700">Cliente</label>
                    <input id="cliente" name="cliente" type="text" required
                        class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" />
                </div>
                <div>
                    <label for="agencia" class="block text-sm font-medium text-gray-700">Agencia</label>
                    <input id="agencia" name="agencia" type="text" required
                        class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" />
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="fecha_ingreso" class="block text-sm font-medium text-gray-700">Fecha de Ingreso</label>
                    <input id="fecha_ingreso" name="fecha_ingreso" type="date" required
                        class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" />
                </div>
                <div>
                    <label for="fecha_revision" class="block text-sm font-medium text-gray-700">Fecha de
                        Revisión</label>
                    <input id="fecha_revision" name="fecha_revision" type="date" required
                        class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" />
                </div>
            </div>

            <div>
                <label for="tecnico" class="block text-sm font-medium text-gray-700">Técnico Responsable</label>
                <input id="tecnico" name="tecnico" type="text" required
                    class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" />
            </div>

            <div>
                <label for="derivacion" class="block text-sm font-medium text-gray-700">Informe de la derivación</label>
                <textarea id="derivacion" name="derivacion" rows="3"
                    class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"></textarea>
            </div>

            <div>
                <label for="imagen" class="block text-sm font-medium text-gray-700">Imagen</label>
                <input id="imagen" name="imagen" type="file" accept="image/*"
                    class="mt-1 block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4
                 file:rounded-md file:border-0 file:text-sm file:font-semibold
                 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" />
            </div>


            {{-- === 2. DATOS DEL EQUIPO === --}}
            <div>
                <h2 class="text-lg font-extrabold text-slate-700 mb-2">2. DATOS DEL EQUIPO</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="n_inventario" class="block text-sm font-medium text-gray-700">Número
                            Inventario</label>
                        <input id="n_inventario" name="n_inventario" type="text" required
                            class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" />
                    </div>

                    <div>
                        <label for="marca_modelo" class="block text-sm font-medium text-gray-700">Marca / Modelo</label>
                        <select id="marca_modelo" name="marca_modelo" required
                            class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            <option value="">Elija un elemento</option>
                            @foreach (['KISAN / N3', 'KISAN / N30', 'KISAN / K5', 'KISAN / K5-A', 'MAGNER / 165', 'MAGNER / 175', 'MAGNER / 2000', 'SC / 303', 'SC / 313', 'SC / 360', 'CDM / CDM 25', 'SC / DTC 1', 'SC / DTC 6', 'SC / DTC 9', 'CT COIN / PELICAN 301'] as $opt)
                                <option value="{{ $opt }}">{{ $opt }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="n_serie" class="block text-sm font-medium text-gray-700">Número de Serie</label>
                        <input id="n_serie" name="n_serie" type="text" required
                            class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" />
                    </div>

                    <div>
                        <label for="contador" class="block text-sm font-medium text-gray-700">Contador</label>
                        <input id="contador" name="contador" type="text"
                            class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" />
                    </div>

                    <div>
                        <label for="version_sw" class="block text-sm font-medium text-gray-700">Versión de
                            Software</label>
                        <input id="version_sw" name="version_sw" type="text"
                            class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                            placeholder="2023.12.26" />
                    </div>

                    <div>
                        <label for="accesorios" class="block text-sm font-medium text-gray-700">Accesorios
                            Incluidos</label>
                        <select id="accesorios" name="accesorios"
                            class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            <option value="">Elija un elemento</option>
                            @foreach (['01 GUIA DE INGRESO', '02 GUIAS DE INGRESO', '01 CABLE POWER', '01 CABLE POWER and GUIAS'] as $acc)
                                <option value="{{ $acc }}">{{ $acc }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            {{-- === 3. ESTADO INICIAL DEL EQUIPO === --}}
            <div class="pt-6">
                <h2 class="text-lg font-extrabold text-slate-700 mb-3">3. ESTADO INICIAL DEL EQUIPO</h2>

                <div class="mb-4">
                    <label for="obs_iniciales" class="block text-sm font-semibold text-gray-700">OBSERVACIONES
                        INICIALES</label>
                    <textarea id="obs_iniciales" name="obs_iniciales" rows="3"
                        class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"></textarea>
                </div>

                <div class="border-t border-blue-200 pt-3 space-y-3">
                    <!-- Equipo inicializa -->
                    <div class="flex items-center gap-4">
                        <span class="font-semibold text-gray-700">Equipo inicializa (Power On):</span>
                        <label class="inline-flex items-center gap-1">
                            <input type="radio" name="power_on" value="SI" class="accent-blue-600" required>
                            <span>SI</span>
                        </label>
                        <label class="inline-flex items-center gap-1">
                            <input type="radio" name="power_on" value="NO" class="accent-blue-600">
                            <span>NO</span>
                        </label>
                    </div>

                    <!-- Evidencia de caída/golpe -->
                    <div class="flex items-center gap-4">
                        <span class="font-semibold text-gray-700">Evidencia de caída y/o golpe:</span>
                        <label class="inline-flex items-center gap-1">
                            <input type="radio" name="evidencia_caida" value="SI" class="accent-blue-600"
                                required> <span>SI</span>
                        </label>
                        <label class="inline-flex items-center gap-1">
                            <input type="radio" name="evidencia_caida" value="NO" class="accent-blue-600">
                            <span>NO</span>
                        </label>
                    </div>

                    <!-- Cambio de repuestos frustrado -->
                    <div class="flex items-center gap-4">
                        <span class="font-semibold text-gray-700">Cambio de repuestos Frustrado:</span>
                        <label class="inline-flex items-center gap-1">
                            <input type="radio" name="repuesto_frustrado" value="SI" class="accent-blue-600"
                                required> <span>SI</span>
                        </label>
                        <label class="inline-flex items-center gap-1">
                            <input type="radio" name="repuesto_frustrado" value="NO" class="accent-blue-600">
                            <span>NO</span>
                        </label>
                    </div>

                    <div>
                        <label for="obs_detalle" class="block text-sm font-semibold text-gray-700">Detallar
                            Observaciones</label>
                        <textarea id="obs_detalle" name="obs_detalle" rows="3"
                            class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"></textarea>
                    </div>
                </div>

                {{-- Evidencia fotográfica (2 fotos) --}}
                <div class="mt-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">EVIDENCIA FOTOGRÁFICA</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <input type="file" name="foto_1" accept="image/*"
                                class="block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" />
                        </div>
                        <div>
                            <input type="file" name="foto_2" accept="image/*"
                                class="block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" />
                        </div>
                    </div>
                </div>
            </div>
            {{-- === 4. EVALUACIÓN TÉCNICA === --}}
            <div class="pt-6">
                <h2 class="text-lg font-extrabold text-slate-700 mb-3">4. EVALUACIÓN TÉCNICA</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="estado_calibracion" class="block text-sm font-medium text-gray-700">Calibración de
                            sensores</label>
                        <select id="estado_calibracion" name="estado_calibracion" required
                            class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            <option value="">Elija un elemento</option>
                            <option value="SUCCESS">SUCCESS</option>
                            <option value="FAILURE">FAILURE</option>
                        </select>
                    </div>
                </div>

                <div class="mt-3">
                    <label for="obs_eval" class="block text-sm font-semibold text-gray-700">Detallar
                        Observaciones</label>
                    <textarea id="obs_eval" name="obs_eval" rows="3" placeholder="Una línea por cada punto…"
                        class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"></textarea>
                    <p class="text-xs text-gray-500 mt-1">Consejo: escribe una observación por línea (se verán como
                        viñetas en el PDF).</p>
                </div>

                <div class="mt-4">
                    <h3 class="text-base font-extrabold text-blue-700">FALLAS ENCONTRADAS</h3>
                    <textarea id="fallas" name="fallas" rows="3" placeholder="Una línea por cada falla…"
                        class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"></textarea>
                </div>

                <div class="mt-4">
                    <h3 class="text-base font-extrabold text-blue-700">PROCEDIMIENTOS REALIZADOS</h3>
                    <textarea id="proced" name="proced" rows="3" placeholder="Una línea por cada procedimiento…"
                        class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"></textarea>
                </div>

                {{-- Capturas (figuras 04..13) --}}
                <div class="mt-6">
                    <h3 class="text-base font-extrabold text-indigo-600">WORKSHOP</h3>
                    <p class="text-sm font-semibold text-blue-700">Capturas de valores, sensores de presencia y
                        validación:</p>

                    <label class="block text-sm font-medium text-gray-700 mt-2">Subir capturas (se numeran desde FIGURA
                        N° 04)</label>
                    <input type="file" name="capturas[]" accept="image/*" multiple
                        class="mt-1 block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4
             file:rounded-md file:border-0 file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" />
                    <p class="text-xs text-gray-500 mt-1">Puedes subir hasta 10 imágenes. El orden de selección será el
                        orden de las figuras.</p>
                </div>
            </div>
            {{-- === 5. ACCIONES FINALES SUGERIDAS === --}}
            <div class="pt-6">
                <h2 class="text-lg font-extrabold text-slate-700 mb-4">5. ACCIONES FINALES SUGERIDAS</h2>

                {{-- Checks --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-4">
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="accion_despacho" value="SI" class="accent-blue-600">
                        <span class="font-semibold">DESPACHO DE EQUIPO</span>
                    </label>
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="accion_cambio" value="SI" class="accent-blue-600">
                        <span class="font-semibold">CAMBIO DE REPUESTOS</span>
                    </label>
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="accion_no_reparable" value="SI" class="accent-blue-600">
                        <span class="font-semibold">EQUIPO NO REPARABLE</span>
                    </label>
                </div>

                {{-- Relación de repuestos (Indispensable) --}}
                <div class="mt-4">
                    <p class="text-blue-700 font-extrabold mb-2">RELACIÓN DE REPUESTOS (INDISPENSABLE):</p>

                    <!-- Encabezados: solo en md+ -->
                    <div class="hidden md:grid md:grid-cols-2 gap-2 font-semibold text-gray-700">
                        <div>NOMBRE DEL REPUESTO</div>
                        <div>CANTIDAD DEL REPUESTO</div>
                    </div>

                    <div id="reqRows" class="mt-2 space-y-2">
                        @for ($i = 0; $i < 2; $i++)
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                <div>
                                    <label class="md:hidden block text-xs font-medium text-gray-500 mb-1">
                                        Nombre del repuesto
                                    </label>
                                    <input type="text" name="req_nombre[]"
                                        class="w-full rounded-lg border border-gray-300 px-3 py-2">
                                </div>
                                <div>
                                    <label class="md:hidden block text-xs font-medium text-gray-500 mb-1">
                                        Cantidad del repuesto
                                    </label>
                                    <input type="number" name="req_cantidad[]" min="1" inputmode="numeric"
                                        placeholder="Cantidad"
                                        class="w-full rounded-lg border border-gray-300 px-3 py-2">
                                </div>
                            </div>
                        @endfor
                    </div>

                    <button type="button" id="addReq"
                        class="mt-2 px-3 py-1.5 rounded-lg bg-blue-600 text-white text-sm">
                        + Agregar fila
                    </button>
                </div>


                {{-- Relación de repuestos (Recomendados) --}}
                <div class="mt-5">
                    <p class="text-blue-700 font-extrabold mb-2">
                        RELACIÓN DE REPUESTOS (RECOMENDADOS ADICIONALES):
                    </p>

                    <!-- Encabezados: solo en md+ -->
                    <div class="hidden md:grid md:grid-cols-2 gap-2 font-semibold text-gray-700">
                        <div>NOMBRE DEL REPUESTO</div>
                        <div>CANTIDAD DEL REPUESTO</div>
                    </div>

                    <div id="addRows" class="mt-2 space-y-2">
                        @for ($i = 0; $i < 2; $i++)
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                <div>
                                    <label class="md:hidden block text-xs font-medium text-gray-500 mb-1">
                                        Nombre del repuesto
                                    </label>
                                    <input type="text" name="add_nombre[]"
                                        class="w-full rounded-lg border border-gray-300 px-3 py-2">
                                </div>
                                <div>
                                    <label class="md:hidden block text-xs font-medium text-gray-500 mb-1">
                                        Cantidad del repuesto
                                    </label>
                                    <input type="number" name="add_cantidad[]" min="1" inputmode="numeric"
                                        placeholder="Cantidad"
                                        class="w-full rounded-lg border border-gray-300 px-3 py-2">
                                </div>
                            </div>
                        @endfor
                    </div>

                    <button type="button" id="addAdd"
                        class="mt-2 px-3 py-1.5 rounded-lg bg-blue-600 text-white text-sm">
                        + Agregar fila
                    </button>
                </div>


            </div>

            {{-- JS pequeño para duplicar filas --}}
            {{-- === 6. ESTADO DE APROBACIÓN === --}}
            <div class="pt-6">
                <h2 class="text-lg font-extrabold text-slate-700 mb-3">6. ESTADO DE APROBACIÓN</h2>
                <div class="space-y-2">
                    <label class="inline-flex items-center gap-2">
                        <input type="radio" name="estado_aprob" value="APROBADOS" class="accent-blue-600"
                            required>
                        <span class="font-semibold">CAMBIO DE REPUESTOS APROBADOS</span>
                    </label>
                    <label class="inline-flex items-center gap-2">
                        <input type="radio" name="estado_aprob" value="DENEGADOS" class="accent-blue-600">
                        <span class="font-semibold">CAMBIO DE REPUESTOS DENEGADOS</span>
                    </label>
                </div>
            </div>
            {{-- === 7. CONCLUSIONES === --}}
            <div class="pt-6">
                <h2 class="text-lg font-extrabold text-slate-700 mb-3">7. CONCLUSIONES</h2>

                <!-- Toolbar simple -->
                <div class="flex flex-wrap gap-2 mb-2">
                    <button type="button" data-cmd="bold" class="px-2 py-1 rounded border text-sm">Negrita</button>
                    <button type="button" data-cmd="italic"
                        class="px-2 py-1 rounded border text-sm">Cursiva</button>
                    <button type="button" data-cmd="underline"
                        class="px-2 py-1 rounded border text-sm">Subrayado</button>
                    <button type="button" data-cmd="insertUnorderedList"
                        class="px-2 py-1 rounded border text-sm">Viñetas</button>
                    <button type="button" data-cmd="insertOrderedList"
                        class="px-2 py-1 rounded border text-sm">Numeración</button>
                </div>

                <!-- Editor -->
                <div id="conclusionesEditor" contenteditable="true"
                    class="min-h-[140px] bg-white border rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                    <!-- puedes precargar texto aquí si quieres -->
                </div>
                <!-- Campo oculto que se envía -->
                <input type="hidden" name="conclusiones_html" id="conclusiones_html">
                <p class="text-xs text-gray-500 mt-1">
                    Sugerencia: usa una viñeta por línea. Se respetan <b>negritas</b>, <i>cursivas</i>, subrayado y
                    listas.
                </p>
            </div>

            <script>
                // Toolbar
                document.querySelectorAll('[data-cmd]').forEach(btn => {
                    btn.addEventListener('click', () => {
                        document.execCommand(btn.dataset.cmd, false, null);
                        document.getElementById('conclusionesEditor').focus();
                    });
                });
                // Antes de enviar: copiar HTML al hidden
                document.querySelector('form').addEventListener('submit', () => {
                    const html = document.getElementById('conclusionesEditor').innerHTML;
                    document.getElementById('conclusiones_html').value = html;
                });
            </script>



            <div class="flex justify-end gap-3">
                <button type="reset"
                    class="px-4 py-2 rounded-lg bg-red-100 text-red-600 hover:bg-red-200">Limpiar</button>
                <button type="submit"
                    class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 shadow">Generar PDF</button>
            </div>
        </form>
    </div>
</body>

<script>
    document.getElementById('addReq')?.addEventListener('click', () => {
        const g = document.createElement('div');
        g.className = 'grid grid-cols-1 md:grid-cols-2 gap-2';
        g.innerHTML =
            `<input type="text" name="req_nombre[]" class="rounded-lg border border-gray-300 px-3 py-2">
                 <input type="number" name="req_cantidad[]" min="1" class="rounded-lg border border-gray-300 px-3 py-2">`;
        document.getElementById('reqRows').appendChild(g);
    });
    document.getElementById('addAdd')?.addEventListener('click', () => {
        const g = document.createElement('div');
        g.className = 'grid grid-cols-1 md:grid-cols-2 gap-2';
        g.innerHTML =
            `<input type="text" name="add_nombre[]" class="rounded-lg border border-gray-300 px-3 py-2">
                 <input type="number" name="add_cantidad[]" min="1" class="rounded-lg border border-gray-300 px-3 py-2">`;
        document.getElementById('addRows').appendChild(g);
    });
    document.getElementById('addWk')?.addEventListener('click', () => {
        const g = document.createElement('div');
        g.className = 'grid grid-cols-5 gap-2';
        g.innerHTML =
            `<input type="text" name="wk_texto[]" class="col-span-4 rounded-lg border border-gray-300 px-3 py-2">
                 <input type="number" name="wk_cant[]" min="0" class="col-span-1 rounded-lg border border-gray-300 px-3 py-2">`;
        document.getElementById('wkRows').appendChild(g);
    });
</script>

</html>
