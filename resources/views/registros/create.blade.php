<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generador de registros — línea de 92 caracteres</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .mono { font-family: 'IBM Plex Mono', monospace; }
        ::selection { background: #cbd5c0; }
    </style>
</head>
<body class="bg-[#f6f5f1] text-[#1c2b23] min-h-screen">

    <div class="max-w-5xl mx-auto px-6 py-10">

        <header class="mb-8 border-b border-[#1c2b23]/10 pb-6">
            <p class="mono text-xs tracking-widest uppercase text-[#6b7a70]">Registro de asuntos · línea fija de 92 caracteres</p>
            <h1 class="text-2xl font-semibold mt-1">Generador de archivo .txt</h1>
        </header>

        @if (session('ok'))
            <div class="mb-6 rounded-lg border border-[#3d6b52]/30 bg-[#3d6b52]/10 text-[#2c4d3c] px-4 py-3 text-sm flex items-center justify-between">
                <span>{{ session('ok') }}</span>
                @if (session('ultimo_id'))
                    <a href="{{ route('registros.download', session('ultimo_id')) }}"
                       class="font-medium underline underline-offset-2 hover:no-underline">
                        Descargar .txt de este registro
                    </a>
                @endif
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">

            {{-- FORMULARIO --}}
            <div class="lg:col-span-2">
                <form action="{{ route('registros.store') }}" method="POST" class="bg-white rounded-xl border border-[#1c2b23]/10 p-6 space-y-5">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium mb-1">Código de registro</label>
                        <input type="text" name="codigo_registro" id="codigo_registro" maxlength="1"
                               value="{{ old('codigo_registro', '2') }}"
                               class="mono w-20 rounded-md border border-[#1c2b23]/20 px-3 py-2 text-center focus:outline-none focus:ring-2 focus:ring-[#3d6b52]">
                        <p class="text-xs text-[#6b7a70] mt-1">Por defecto es "2". Se puede cambiar si hace falta.</p>
                        @error('codigo_registro') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Asunto (largo)</label>
                        <textarea name="asunto_largo" id="asunto_largo" rows="3"
                                  placeholder="Burgos , veronica vs mariscal - diaz - torres"
                                  class="w-full rounded-md border border-[#1c2b23]/20 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#3d6b52]">{{ old('asunto_largo') }}</textarea>
                        <p class="text-xs text-[#6b7a70] mt-1">Formato: <span class="mono">Apellido , Nombre vs Apellido1 - Apellido2 - ...</span></p>
                        @error('asunto_largo') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">CBU</label>
                        <input type="text" name="cbu" id="cbu" maxlength="30"
                               value="{{ old('cbu') }}"
                               class="mono w-full rounded-md border border-[#1c2b23]/20 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#3d6b52]">
                        <p class="text-xs text-[#6b7a70] mt-1">22 dígitos. Si ingresás menos, se completa con ceros a la izquierda.</p>
                        @error('cbu') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Legajo</label>
                        <input type="text" name="legajo" id="legajo" maxlength="10"
                               value="{{ old('legajo') }}"
                               class="mono w-32 rounded-md border border-[#1c2b23]/20 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#3d6b52]">
                        <p class="text-xs text-[#6b7a70] mt-1">4 dígitos. Ej: "45" se guarda como "0045".</p>
                        @error('legajo') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit"
                            class="w-full bg-[#1c2b23] text-white rounded-md py-2.5 font-medium hover:bg-[#2c4d3c] transition-colors">
                        Guardar registro
                    </button>
                </form>
            </div>

            {{-- VISTA PREVIA EN VIVO --}}
            <div class="lg:col-span-3">
                <div class="bg-white rounded-xl border border-[#1c2b23]/10 p-6">
                    <p class="text-sm font-medium mb-3">Vista previa de la línea (92 caracteres)</p>

                    {{-- Regla de posiciones --}}
                    <div class="mono text-[10px] text-[#6b7a70] overflow-x-auto whitespace-pre" id="ruler"></div>
                    <div class="mono text-sm bg-[#1c2b23] text-[#e8ecd8] rounded-md p-3 overflow-x-auto whitespace-pre" id="preview-line">&nbsp;</div>

                    <div class="grid grid-cols-3 gap-3 mt-4 text-xs mono text-[#6b7a70]">
                        <div class="bg-[#f6f5f1] rounded-md p-2">
                            <p class="text-[10px] uppercase tracking-wide">Asunto corto</p>
                            <p id="preview-asunto" class="text-[#1c2b23] break-all">—</p>
                        </div>
                        <div class="bg-[#f6f5f1] rounded-md p-2">
                            <p class="text-[10px] uppercase tracking-wide">CBU normalizado</p>
                            <p id="preview-cbu" class="text-[#1c2b23]">—</p>
                        </div>
                        <div class="bg-[#f6f5f1] rounded-md p-2">
                            <p class="text-[10px] uppercase tracking-wide">Legajo normalizado</p>
                            <p id="preview-legajo" class="text-[#1c2b23]">—</p>
                        </div>
                    </div>
                    <p class="text-[11px] text-[#6b7a70] mt-3">
                        Esta vista previa es orientativa (se calcula en el navegador). El servidor vuelve a calcular todo al guardar.
                    </p>
                </div>
            </div>
        </div>

        {{-- LISTADO --}}
        <div class="mt-10">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-lg font-semibold">Registros guardados</h2>
                @if ($registros->count() > 0)
                    <a href="{{ route('registros.download-all') }}"
                       class="text-sm font-medium border border-[#1c2b23]/20 rounded-md px-3 py-1.5 hover:bg-white">
                        Descargar todos (.txt)
                    </a>
                @endif
            </div>

            <div class="bg-white rounded-xl border border-[#1c2b23]/10 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-[#f6f5f1] text-left text-xs uppercase tracking-wide text-[#6b7a70]">
                        <tr>
                            <th class="px-4 py-3">ID</th>
                            <th class="px-4 py-3">Cód.</th>
                            <th class="px-4 py-3">Asunto corto</th>
                            <th class="px-4 py-3">CBU</th>
                            <th class="px-4 py-3">Legajo</th>
                            <th class="px-4 py-3">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#1c2b23]/5">
                        @forelse ($registros as $registro)
                            <tr>
                                <td class="px-4 py-3 mono">{{ $registro->id }}</td>
                                <td class="px-4 py-3 mono">{{ $registro->codigo_registro }}</td>
                                <td class="px-4 py-3 mono">{{ $registro->asunto_corto }}</td>
                                <td class="px-4 py-3 mono">{{ $registro->cbu }}</td>
                                <td class="px-4 py-3 mono">{{ $registro->legajo }}</td>
                                <td class="px-4 py-3 space-x-3">
                                    <a href="{{ route('registros.download', $registro->id) }}"
                                       class="text-[#2c4d3c] font-medium hover:underline">Descargar</a>
                                    <form action="{{ route('registros.destroy', $registro->id) }}" method="POST" class="inline"
                                          onsubmit="return confirm('¿Eliminar este registro?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-[#6b7a70]">Todavía no hay registros cargados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $registros->links() }}
            </div>
        </div>
    </div>

    <script>
        // Réplica en JS de la lógica del servidor (RegistroFormatterService),
        // solo para la vista previa en vivo. La fuente de verdad es el PHP.
        const LEN_BASE_ASUNTO = 28;
        const SUFIJO = 'SNNS';

        function buildBaseAsunto(asuntoLargo) {
            const texto = asuntoLargo.trim();
            const match = texto.split(/\s+vs\s+/i);

            if (match.length === 2 && match[0].includes(',')) {
                const [actorParte, demandadoParte] = match;
                const [apellidoActorRaw, nombreActorRaw] = actorParte.split(',').map(s => s.trim());
                const apellidoActor = (apellidoActorRaw || '').toUpperCase();
                const inicial = (nombreActorRaw || '').trim().charAt(0).toUpperCase();

                const demandados = demandadoParte.split('-')
                    .map(d => d.trim().toUpperCase())
                    .filter(d => d !== '');

                return `${apellidoActor},${inicial}./${demandados.join('-')}`;
            }
            return texto.toUpperCase();
        }

        function buildAsuntoCorto(asuntoLargo) {
            let base = buildBaseAsunto(asuntoLargo);
            base = base.substring(0, LEN_BASE_ASUNTO).padEnd(LEN_BASE_ASUNTO, ' ');
            return base + SUFIJO;
        }

        function normalizarCbu(cbu) {
            let d = (cbu || '').replace(/\D/g, '').substring(0, 22);
            return d.padStart(22, '0');
        }

        function normalizarLegajo(legajo) {
            let d = (legajo || '').replace(/\D/g, '').substring(0, 4);
            return d.padStart(4, '0');
        }

        function normalizarCodigo(codigo) {
            const c = (codigo || '').trim();
            return c === '' ? '2' : c.substring(0, 1);
        }

        function buildRuler() {
            let top = '', bottom = '';
            for (let i = 1; i <= 92; i++) {
                bottom += (i % 10 === 0) ? '|' : ' ';
                top += (i % 10 === 0) ? String(Math.floor(i / 10) % 10) : ' ';
            }
            return top + '\n' + bottom;
        }

        function actualizarPreview() {
            const codigo = normalizarCodigo(document.getElementById('codigo_registro').value);
            const asuntoLargo = document.getElementById('asunto_largo').value;
            const cbu = normalizarCbu(document.getElementById('cbu').value);
            const legajo = normalizarLegajo(document.getElementById('legajo').value);
            const asuntoCorto = buildAsuntoCorto(asuntoLargo);

            const linea = codigo + ' '.repeat(22) + asuntoCorto + ' '.repeat(11) + cbu + legajo;

            document.getElementById('preview-line').textContent = linea;
            document.getElementById('preview-asunto').textContent = asuntoCorto;
            document.getElementById('preview-cbu').textContent = cbu;
            document.getElementById('preview-legajo').textContent = legajo;
        }

        document.getElementById('ruler').textContent = buildRuler();
        ['codigo_registro', 'asunto_largo', 'cbu', 'legajo'].forEach(id => {
            document.getElementById(id).addEventListener('input', actualizarPreview);
        });
        actualizarPreview();
    </script>
</body>
</html>
