<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRegistroRequest;
use App\Models\Registro;
use App\Services\RegistroFormatterService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class RegistroController extends Controller
{
    /**
     * Muestra el formulario de carga y el listado de registros guardados.
     */
    public function index()
    {
        $registros = Registro::orderByDesc('id')->paginate(20);

        return view('registros.create', compact('registros'));
    }

    /**
     * Valida los datos, arma el asunto corto y la línea de 92 caracteres,
     * y guarda el registro en la base de datos.
     */
    public function store(StoreRegistroRequest $request)
    {
        $datos = $request->validated();

        $procesado = RegistroFormatterService::procesar(
            codigoRegistro: $datos['codigo_registro'] ?? '2',
            asuntoLargo: $datos['asunto_largo'],
            cbu: $datos['cbu'],
            legajo: $datos['legajo'],
        );

        $registro = Registro::create($procesado);

        return redirect()
            ->route('registros.index')
            ->with('ok', 'Registro guardado correctamente.')
            ->with('ultimo_id', $registro->id);
    }

    /**
     * Descarga un .txt con la línea de 92 caracteres de un solo registro.
     */
    public function download(Registro $registro): Response
    {
        $contenido = $registro->linea_generada . "\r\n";

        return response($contenido, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="registro_' . $registro->id . '.txt"',
        ]);
    }

    /**
     * Descarga un .txt con todas las líneas (o las seleccionadas por id),
     * una por renglón, cada una de 92 caracteres.
     */
    public function downloadAll(Request $request): Response
    {
        $ids = $request->query('ids');

        $query = Registro::orderBy('id');

        if ($ids) {
            $idsArray = array_filter(explode(',', $ids));
            $query->whereIn('id', $idsArray);
        }

        $lineas = $query->pluck('linea_generada');

        $contenido = $lineas->implode("\r\n") . "\r\n";

        return response($contenido, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="registros.txt"',
        ]);
    }

    /**
     * Elimina un registro.
     */
    public function destroy(Registro $registro)
    {
        $registro->delete();

        return redirect()
            ->route('registros.index')
            ->with('ok', 'Registro eliminado.');
    }
}
