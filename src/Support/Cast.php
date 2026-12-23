<?php

declare(strict_types=1);

namespace Pdik\ExactOnline\Support;

use BackedEnum;
use Carbon\CarbonImmutable;
use DateTimeInterface;
use Illuminate\Support\Enumerable;
use Pdik\ExactOnline\Entities\Entity;
use Pdik\ExactOnline\Exceptions\InvalidQueryException;

/**
 * Translates between Exact's OData v2 values and PHP values.
 */
final class Cast
{
    /**
     * Exact writes local wall-clock time, but encodes it as if it were UTC.
     */
    public static function timezone(): string
    {
        return (string) config('exact-online.timezone', 'Europe/Amsterdam');
    }

    public static function fromApi(string $type, mixed $value): mixed
    {
        if ($value === null) {
            return null;
        }

        if ($value instanceof BackedEnum) {
            $value = $value->value;
        }

        return match ($type) {
            'int', 'int64' => is_numeric($value) ? (int) $value : null,
            'float' => is_numeric($value) ? (float) $value : null,
            'bool' => is_bool($value) ? $value : filter_var($value, FILTER_VALIDATE_BOOL),
            'datetime' => self::date($value),
            'string' => is_string($value) ? trim($value) : (is_scalar($value) ? (string) $value : $value),
            default => $value,
        };
    }

    private static function date(mixed $value): ?CarbonImmutable
    {
        if ($value instanceof DateTimeInterface) {
            return CarbonImmutable::instance($value);
        }

        if (! is_string($value) || $value === '') {
            return null;
        }

        if (preg_match('#^/Date\((-?\d+)(?:[+-]\d{4})?\)/$#', $value, $match) === 1) {
            return CarbonImmutable::createFromTimestampMs((int) $match[1], 'UTC')->shiftTimezone(self::timezone());
        }

        return CarbonImmutable::parse($value, self::timezone());
    }

    /**
     * A value for a JSON request body.
     */
    public static function toBody(mixed $value): mixed
    {
        return match (true) {
            $value instanceof DateTimeInterface => CarbonImmutable::instance($value)->setTimezone(self::timezone())->format('Y-m-d\TH:i:s'),
            $value instanceof BackedEnum => $value->value,
            $value instanceof Entity => self::nested($value),
            $value instanceof Enumerable => self::toBody($value->all()),
            // Gaps in the keys, as filter() leaves, would turn a list into a JSON object.
            is_array($value) => array_map(self::toBody(...), array_filter(array_keys($value), is_string(...)) === [] ? array_values($value) : $value),
            default => $value,
        };
    }

    /**
     * @return array<string, mixed>
     */
    private static function nested(Entity $entity): array
    {
        // Only changes are sent, so a line loaded from Exact would silently arrive empty or incomplete.
        if ($entity->changes() === [] || count($entity->changes()) !== count($entity->raw())) {
            throw new InvalidQueryException('A '.class_basename($entity).' loaded from Exact Online cannot be reused in a payload; pass an array with the properties to send.');
        }

        return array_map(self::toBody(...), $entity->changes());
    }

    /**
     * An OData literal for use in a filter, a key or a function parameter.
     */
    public static function literal(string $type, mixed $value): string
    {
        if ($value === null) {
            return 'null';
        }

        if ($value instanceof BackedEnum) {
            $value = $value->value;
        }

        return match ($type) {
            'guid' => "guid'".self::guid($value)."'",
            'datetime' => "datetime'".self::literalDate($value)."'",
            'int' => (string) self::integer($value),
            'int64' => self::integer($value).'L',
            'float' => self::float($value),
            'bool' => filter_var($value, FILTER_VALIDATE_BOOL) ? 'true' : 'false',
            'binary' => throw new InvalidQueryException('Binary properties cannot be used in a query.'),
            default => "'".str_replace("'", "''", (string) $value)."'",
        };
    }

    private static function guid(mixed $value): string
    {
        $value = trim((string) $value, '{}');

        return preg_match('/^[0-9a-f]{8}(-[0-9a-f]{4}){3}-[0-9a-f]{12}$/i', $value) === 1
            ? $value
            : throw new InvalidQueryException("[{$value}] is not a GUID.");
    }

    private static function integer(mixed $value): int
    {
        $integer = filter_var($value, FILTER_VALIDATE_INT);

        return $integer !== false ? $integer : throw new InvalidQueryException('Expected a whole number in the query.');
    }

    private static function float(mixed $value): string
    {
        if (! is_numeric($value)) {
            throw new InvalidQueryException('Expected a number in the query.');
        }

        $number = rtrim(rtrim(number_format((float) $value, 10, '.', ''), '0'), '.');

        return str_contains($number, '.') ? $number : $number.'.0';
    }

    private static function literalDate(mixed $value): string
    {
        $date = $value instanceof DateTimeInterface
            ? CarbonImmutable::instance($value)->setTimezone(self::timezone())
            : CarbonImmutable::parse((string) $value, self::timezone());

        return $date->format('Y-m-d\TH:i:s');
    }
}
