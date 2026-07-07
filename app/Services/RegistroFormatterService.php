<?php

namespace App\Services;

/**
 * Arma el "asunto corto" y la línea final de 92 caracteres
 * a partir de los datos que carga el usuario.
 *
 * Formato de la línea (92 caracteres totales):
 *
 *  Código(1) + espacios(22) + AsuntoCorto(32) + espacios(11) + CBU(22) + Legajo(4)
 *
 * Ejemplo:
 *  Entrada asunto largo: "Burgos , veronica vs mariscal - diaz - torres"
 *  Asunto corto:         "BURGOS,V./MARISCAL-DIAZ-TORRSNNS"
 */
class RegistroFormatterService
{
    private const LEN_CODIGO = 1;
    private const LEN_ESPACIOS_1 = 22;
    private const LEN_ASUNTO_CORTO = 32;
    private const LEN_ESPACIOS_2 = 11;
    private const LEN_CBU = 22;
    private const LEN_LEGAJO = 4;

    private const SUFIJO_FIJO = 'SNNS';

    /**
     * Longitud de la "base" del asunto corto, antes de pegarle el sufijo fijo.
     * 32 (ancho total del campo) - 4 (largo de "SNNS") = 28
     */
    private const LEN_BASE_ASUNTO = self::LEN_ASUNTO_CORTO - 4; // 28

    /**
     * Toma el asunto largo tal cual lo escribe el usuario y devuelve
     * el asunto corto de 32 caracteres (incluyendo el sufijo SNNS).
     *
     * Formato esperado del asunto largo:
     *   "Apellido , Nombre vs Apellido1 - Apellido2 - Apellido3"
     *
     * Si el texto no sigue ese formato (no tiene "vs" o no tiene coma),
     * se usa el texto completo como base, en mayúsculas, sin poder
     * separar actor/demandado.
     */
    public static function buildAsuntoCorto(string $asuntoLargo): string
    {
        $base = self::buildBaseAsunto($asuntoLargo);

        // Recorta o completa con espacios a la derecha hasta 28 caracteres
        $base = mb_substr($base, 0, self::LEN_BASE_ASUNTO);
        $base = str_pad($base, self::LEN_BASE_ASUNTO, ' ', STR_PAD_RIGHT);

        return $base . self::SUFIJO_FIJO;
    }

    /**
     * Arma la parte variable del asunto corto (sin el sufijo SNNS),
     * a partir del texto libre ingresado por el usuario.
     */
    private static function buildBaseAsunto(string $asuntoLargo): string
    {
        $texto = trim($asuntoLargo);

        // Separa actor / demandado por la palabra "vs" (sin importar mayúsculas)
        $partes = preg_split('/\bvs\b/i', $texto, 2);

        if (count($partes) === 2 && str_contains($partes[0], ',')) {
            [$actorParte, $demandadoParte] = $partes;

            // "Apellido , Nombre" -> apellido y nombre
            [$apellidoActor, $nombreActor] = array_map('trim', explode(',', $actorParte, 2));

            $inicialNombre = mb_strtoupper(mb_substr($nombreActor, 0, 1));
            $apellidoActor = mb_strtoupper($apellidoActor);

            // "mariscal - diaz - torres" -> "MARISCAL-DIAZ-TORRES"
            $demandados = array_map(
                fn ($d) => mb_strtoupper(trim($d)),
                explode('-', $demandadoParte)
            );
            $demandados = array_filter($demandados, fn ($d) => $d !== '');
            $demandadosTexto = implode('-', $demandados);

            return "{$apellidoActor},{$inicialNombre}./{$demandadosTexto}";
        }

        // Fallback: no se pudo interpretar el formato "Apellido, Nombre vs Demandados".
        // Se usa el texto completo en mayúsculas tal cual fue ingresado.
        return mb_strtoupper($texto);
    }

    /**
     * Normaliza el CBU a exactamente 22 caracteres (rellena con ceros
     * a la izquierda si vino más corto, recorta si vino más largo).
     */
    public static function normalizarCbu(string $cbu): string
    {
        $cbu = preg_replace('/\D/', '', $cbu); // solo dígitos
        $cbu = mb_substr($cbu, 0, self::LEN_CBU);

        return str_pad($cbu, self::LEN_CBU, '0', STR_PAD_LEFT);
    }

    /**
     * Normaliza el legajo a exactamente 4 dígitos, rellenando con
     * ceros a la izquierda (ej: "45" -> "0045").
     */
    public static function normalizarLegajo(string $legajo): string
    {
        $legajo = preg_replace('/\D/', '', $legajo); // solo dígitos
        $legajo = mb_substr($legajo, 0, self::LEN_LEGAJO);

        return str_pad($legajo, self::LEN_LEGAJO, '0', STR_PAD_LEFT);
    }

    /**
     * Normaliza el código de registro a 1 solo carácter.
     */
    public static function normalizarCodigo(string $codigo): string
    {
        $codigo = trim($codigo);

        return $codigo === '' ? '2' : mb_substr($codigo, 0, self::LEN_CODIGO);
    }

    /**
     * Arma la línea final de 92 caracteres.
     *
     * @param string $codigoRegistro  1 carácter (ej: "2")
     * @param string $asuntoCorto     32 caracteres (ya con el sufijo SNNS)
     * @param string $cbu             22 caracteres
     * @param string $legajo          4 caracteres
     */
    public static function buildLinea(
        string $codigoRegistro,
        string $asuntoCorto,
        string $cbu,
        string $legajo
    ): string {
        $codigo = self::normalizarCodigo($codigoRegistro);
        $asuntoCorto = str_pad(mb_substr($asuntoCorto, 0, self::LEN_ASUNTO_CORTO), self::LEN_ASUNTO_CORTO, ' ', STR_PAD_RIGHT);
        $cbu = self::normalizarCbu($cbu);
        $legajo = self::normalizarLegajo($legajo);

        $linea =
            $codigo
            . str_repeat(' ', self::LEN_ESPACIOS_1)
            . $asuntoCorto
            . str_repeat(' ', self::LEN_ESPACIOS_2)
            . $cbu
            . $legajo;

        // Chequeo de integridad: la línea SIEMPRE debe tener 92 caracteres
        $largoEsperado = self::LEN_CODIGO + self::LEN_ESPACIOS_1 + self::LEN_ASUNTO_CORTO
            + self::LEN_ESPACIOS_2 + self::LEN_CBU + self::LEN_LEGAJO;

        if (mb_strlen($linea) !== $largoEsperado) {
            throw new \RuntimeException("La línea generada no tiene {$largoEsperado} caracteres, tiene " . mb_strlen($linea));
        }

        return $linea;
    }

    /**
     * Arma todos los datos derivados (asunto corto + línea final) a partir
     * de los datos crudos ingresados por el usuario. Devuelve un array
     * listo para guardar en la base o para generar el .txt.
     */
    public static function procesar(
        string $codigoRegistro,
        string $asuntoLargo,
        string $cbu,
        string $legajo
    ): array {
        $codigo = self::normalizarCodigo($codigoRegistro);
        $asuntoCorto = self::buildAsuntoCorto($asuntoLargo);
        $cbuNormalizado = self::normalizarCbu($cbu);
        $legajoNormalizado = self::normalizarLegajo($legajo);

        $linea = self::buildLinea($codigo, $asuntoCorto, $cbuNormalizado, $legajoNormalizado);

        return [
            'codigo_registro' => $codigo,
            'asunto_largo' => $asuntoLargo,
            'asunto_corto' => $asuntoCorto,
            'cbu' => $cbuNormalizado,
            'legajo' => $legajoNormalizado,
            'linea_generada' => $linea,
        ];
    }
}
