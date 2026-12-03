<?php
final class Validation
{
    public static function text(array $data, string $key, string $label, int $max, bool $required = false): string
    {
        $raw = $data[$key] ?? '';
        if (!is_scalar($raw)) { throw new InvalidArgumentException("$label no es válido."); }
        $value = trim((string) $raw);
        if ($required && $value === '') { throw new InvalidArgumentException("$label es obligatorio."); }
        $length = function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : preg_match_all('/./us', $value);
        if ($length === false || $length > $max) { throw new InvalidArgumentException("$label admite hasta $max caracteres."); }
        return $value;
    }

    public static function money(array $data, string $key, string $label): string
    {
        $value = self::text($data, $key, $label, 12, true);
        if (!preg_match('/^\d{1,8}(?:\.\d{1,2})?$/D', $value)) {
            throw new InvalidArgumentException("$label debe ser un importe no negativo con hasta dos decimales.");
        }
        return $value;
    }

    public static function integer(array $data, string $key, string $label): int
    {
        $value = self::text($data, $key, $label, 10, true);
        if (!preg_match('/^\d+$/D', $value) || (float) $value > 2147483647) {
            throw new InvalidArgumentException("$label debe ser un entero no negativo.");
        }
        return (int) $value;
    }

    public static function date(array $data, string $key): string
    {
        $value = self::text($data, $key, 'Fecha de publicación', 10, true);
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        if (!$date || $date->format('Y-m-d') !== $value || (int) substr($value, 0, 4) < 1000) {
            throw new InvalidArgumentException('La fecha de publicación no es válida.');
        }
        return $value;
    }
}
