<?php

declare(strict_types=1);

/**
 * Generates src/Entities, src/Services and src/Concerns/HasServices.php from resources/schema/exact-online.json.
 *
 *   php tools/generate.php
 */
use Illuminate\Support\Str;

require __DIR__.'/../vendor/autoload.php';

const NS = 'Pdik\\ExactOnline';
const DOCS = 'https://start.exactonline.nl/docs/HlpRestAPIResourcesDetails.aspx?name=';
const TYPES = [
    'Edm.Guid' => 'guid', 'Edm.String' => 'string', 'Edm.Double' => 'float', 'Edm.DateTime' => 'datetime',
    'Edm.Int64' => 'int64', 'Edm.Int32' => 'int', 'Edm.Int16' => 'int', 'Edm.Byte' => 'int',
    'Edm.Boolean' => 'bool', 'Edm.Binary' => 'binary',
];
const PHP_TYPES = [
    'guid' => 'string', 'string' => 'string', 'float' => 'float', 'datetime' => 'CarbonImmutable',
    'int64' => 'int', 'int' => 'int', 'bool' => 'bool', 'binary' => 'string', 'mixed' => 'mixed',
];
// Endpoint names that are not a plural of something, or that the inflector gets wrong.
const SINGULARS = [
    'Status' => 'Status', 'Basis' => 'Basis', 'ProjectWBS' => 'ProjectWBS', 'WBS' => 'WBS', 'HasRights' => 'HasRights',
    'Focus' => 'Focus', 'Cash' => 'Cash',
];

$root = dirname(__DIR__).'/src';
/** @var list<array<string, mixed>> $endpoints */
$endpoints = json_decode((string) file_get_contents(dirname(__DIR__).'/resources/schema/exact-online.json'), true, flags: JSON_THROW_ON_ERROR);
// Documented without any property, and it answers a POST with a list, which no entity can represent.
$endpoints = array_values(array_filter($endpoints, fn (array $endpoint): bool => ! str_ends_with($endpoint['uri'], '/users/UserHasRightsBulk')));

$casing = [];
foreach ($endpoints as $endpoint) {
    $casing[strtolower($endpoint['service'])] = $endpoint['service'];
}

$studly = function (string $segment) use ($casing): string {
    $name = $casing[strtolower($segment)] ?? ucfirst($segment);

    return in_array($name, ['CRM', 'HRM', 'VAT'], true) ? ucfirst(strtolower($name)) : $name;
};

$singular = function (string $name): string {
    // Function names such as ReceivablesListByAccount are names, not plurals.
    if (preg_match('/(?<=[a-z])(By|On)[A-Z]|ForAccount|ForOperation|List$/', $name) === 1) {
        return $name;
    }
    foreach (SINGULARS as $suffix => $replacement) {
        if (str_ends_with($name, $suffix)) {
            return $name;
        }
    }
    preg_match('/^(.*?)([A-Z]?[a-z]+|[A-Z]+)$/', $name, $m);

    return ($m[1] ?? '').Str::singular($m[2] ?? $name);
};

$camel = fn (string $name): string => (string) preg_replace_callback(
    '/^([A-Z]+)(?=[A-Z][a-z]|$)|^[A-Z]/', fn (array $m): string => strtolower($m[0]), $name,
);

$export = function (array $values, int $indent = 4): string {
    if ($values === []) {
        return '[]';
    }
    $pad = str_repeat(' ', $indent);
    $lines = [];
    foreach ($values as $key => $value) {
        $value = str_ends_with((string) $value, '::class') ? $value : var_export($value, true);
        $lines[] = $pad.'    '.(is_int($key) ? '' : var_export($key, true).' => ').$value.',';
    }

    return "[\n".implode("\n", $lines)."\n{$pad}]";
};

$clean = fn (string $text, int $limit = 140): string => str_replace(['*/', '@'], ['* /', '(at)'], Str::limit($text, $limit));

// 1. Name everything.
$named = [];
$taken = [];
foreach ($endpoints as $endpoint) {
    $path = (string) preg_replace('#^/api/v1/(beta/)?(\{division\}/)?#', '', $endpoint['uri']);
    $segments = explode('/', $path);
    $service = $path === 'current/Me' ? 'System' : $studly($segments[0]);
    $rest = array_map($studly, array_slice($segments, 1));
    $rest = $path === 'read/sync/Sync/SyncTimestamp' ? ['SyncTimestamp'] : $rest;
    // sync/SalesInvoice/SalesInvoices is SalesInvoices, not SalesInvoiceSalesInvoices.
    if (count($rest) === 2 && str_starts_with($rest[1], Str::singular($rest[0]))) {
        array_shift($rest);
    }
    $class = $singular(implode('', $rest));
    $class = in_array(strtolower($class), ['list', 'class', 'function'], true) ? $class.'Entity' : $class;
    $method = $camel(implode('', $rest));
    $id = strtolower("{$service}\\{$class}");
    ! isset($taken[$id]) || exit("Name collision: {$id} ({$endpoint['name']} / {$taken[$id]})\n");
    $taken[$id] = $endpoint['name'];
    $named[$endpoint['name']] = ['path' => $path, 'service' => $service, 'class' => $class, 'method' => $method] + $endpoint;
}

// 2. Reset the output.
foreach (['Entities/*/*.php', 'Services/*.php'] as $pattern) {
    foreach (glob("{$root}/{$pattern}") ?: [] as $file) {
        unlink($file);
    }
}

$write = function (string $relative, string $code) use ($root): void {
    $file = "{$root}/{$relative}";
    is_dir(dirname($file)) || mkdir(dirname($file), 0755, true);
    file_put_contents($file, "<?php\n\ndeclare(strict_types=1);\n\n".$code);
};

// 3. Entities.
foreach ($named as $endpoint) {
    $doc = $types = $relations = $required = $readOnly = $createOnly = $filterable = $keys = [];
    $usesCarbon = false;

    foreach ($endpoint['properties'] ?? [] as $property) {
        $name = $property['name'];
        $type = TYPES[$property['type']] ?? 'mixed';
        $phpType = PHP_TYPES[$type].($type === 'mixed' ? '' : '|null');

        if (($property['navigation'] ?? false) && isset($property['target'], $named[$property['target']])) {
            $target = $named[$property['target']];
            $class = '\\'.NS."\\Entities\\{$target['service']}\\{$target['class']}";
            $relations[$name] = $class.'::class';
            $phpType = "list<{$class}>|null";
        } else {
            $types[$name] = $type;
        }

        $usesCarbon = $usesCarbon || $type === 'datetime';
        ! ($property['key'] ?? false) || $keys[] = $name;
        ! ($property['mandatory'] ?? false) || $required[] = $name;
        ! ($property['filter'] ?? false) || $filterable[] = $name;

        if (! ($property['post'] ?? false)) {
            $readOnly[] = $name;
        } elseif (! ($property['put'] ?? false)) {
            $createOnly[] = $name;
        }

        $doc[] = rtrim(" * @property {$phpType} \${$name} ".$clean($property['description'] ?? ''));
    }

    $writes = array_intersect($endpoint['methods'], ['POST', 'PUT']) !== [];
    $constants = [
        "    public const string PATH = '{$endpoint['path']}';",
        '    public const array METHODS = ['.implode(', ', array_map(fn (string $m): string => "'{$m}'", $endpoint['methods'])).'];',
    ];
    if ($keys !== ['ID']) {
        $constants[] = '    public const array KEY = ['.implode(', ', array_map(fn (string $k): string => "'{$k}'", $keys)).'];';
    }
    if (isset($endpoint['scope'])) {
        $constants[] = "    public const ?string SCOPE = '{$endpoint['scope']}';";
    }
    foreach (['BETA' => $endpoint['beta'] ?? false, 'WEBHOOK' => $endpoint['webhook'] ?? false] as $flag => $enabled) {
        ! $enabled || $constants[] = "    public const bool {$flag} = true;";
    }
    if (str_contains($endpoint['uri'], '/beta/')) {
        $constants[] = "    public const string PREFIX = 'beta/{division}/';";
    } elseif (! str_contains($endpoint['uri'], '{division}')) {
        $constants[] = "    public const string PREFIX = '';";
    }
    $constants[] = '    public const array TYPES = '.$export($types).';';
    $relations === [] || $constants[] = '    public const array RELATIONS = '.$export($relations).';';
    if ($writes) {
        $required === [] || $constants[] = '    public const array REQUIRED = '.$export($required).';';
        $readOnly === [] || $constants[] = '    public const array READ_ONLY = '.$export($readOnly).';';
        ! in_array('PUT', $endpoint['methods'], true) || $createOnly === [] || $constants[] = '    public const array CREATE_ONLY = '.$export($createOnly).';';
    }
    foreach ($endpoint['properties'] ?? [] as $property) {
        if (str_contains($property['description'] ?? '', 'with leading spaces, length 18')) {
            $constants[] = "    public const array PADDED = ['{$property['name']}' => 18];";
        }
    }
    // Bulk endpoints list their filters in prose instead of in a column.
    if (preg_match('/Only the following filters are supported for this endpoint: (\w+(?:, ?\w+)*)/', $endpoint['notes'] ?? '', $match) === 1) {
        $names = array_column($endpoint['properties'], 'name');
        $filterable = array_values(array_intersect($names, array_map('trim', explode(',', $match[1]))));
        $endpoint['restricted_filters'] = true;
    }
    if ($endpoint['restricted_filters'] ?? false) {
        $constants[] = '    public const ?array FILTERABLE = '.$export($filterable).';';
    }

    $header = [
        '/**',
        " * {$endpoint['uri']} (".implode(', ', $endpoint['methods']).')'.(($endpoint['beta'] ?? false) ? ' [beta]' : ''),
        ' *',
        ' * @see '.DOCS.$endpoint['name'],
        ...($doc === [] ? [] : [' *', ...$doc]),
        ' */',
    ];

    $write("Entities/{$endpoint['service']}/{$endpoint['class']}.php",
        'namespace '.NS."\\Entities\\{$endpoint['service']};\n\n"
        .($usesCarbon ? "use Carbon\\CarbonImmutable;\n" : '')
        .'use '.NS."\\Entities\\Entity;\n\n"
        .implode("\n", $header)
        ."\nclass {$endpoint['class']} extends Entity\n{\n".implode("\n\n", $constants)."\n}\n",
    );
}

// 4. Services.
$services = [];
foreach ($named as $endpoint) {
    $services[$endpoint['service']][$endpoint['method']] = $endpoint;
}
ksort($services);

foreach ($services as $service => $methods) {
    ksort($methods);
    $code = [];
    foreach ($methods as $method => $endpoint) {
        $class = '\\'.NS."\\Entities\\{$service}\\{$endpoint['class']}";
        $arguments = $parameters = [];
        $names = [];
        foreach ($endpoint['parameters'] ?? [] as $parameter) {
            $variable = $camel($parameter['name']);
            $type = TYPES[$parameter['type']];
            $php = $type === 'datetime' ? '\\DateTimeInterface|string' : PHP_TYPES[$type];
            // The reference does not say which parameters are optional, so callers may leave any of them out.
            $arguments[] = count($endpoint['parameters']) > 1 ? ($type === 'datetime' ? "{$php}|null" : "?{$php}")." \${$variable} = null" : "{$php} \${$variable}";
            $parameters[] = "'{$parameter['name']}' => ['{$type}', \${$variable}]";
            $names[] = $parameter['name'];
        }
        $call = $parameters === []
            ? "\$this->client->query({$class}::class)"
            : "\$this->client->query({$class}::class)->withParameters([\n            ".implode(",\n            ", $parameters).",\n        ])";
        $code[] = "    /**\n     * {$endpoint['uri']} (".implode(', ', $endpoint['methods']).")\n     *\n     * @return Builder<{$class}>\n     */\n"
            ."    public function {$method}(".implode(', ', $arguments)."): Builder\n    {\n        return {$call};\n    }";
    }
    $write("Services/{$service}Service.php",
        'namespace '.NS."\\Services;\n\nuse ".NS."\\Query\\Builder;\n\n/** Generated by tools/generate.php. */\n"
        ."final readonly class {$service}Service extends Service\n{\n".implode("\n\n", $code)."\n}\n",
    );
}

$write('Services/Service.php', 'namespace '.NS."\\Services;\n\nuse ".NS."\\Http\\ExactClient;\n\n/** Generated by tools/generate.php. */\n"
    ."abstract readonly class Service\n{\n    final public function __construct(protected ExactClient \$client) {}\n}\n");

$accessors = array_map(fn (string $service): string => '    public function '.$camel($service).'(): \\'.NS."\\Services\\{$service}Service\n    {\n"
    .'        return new \\'.NS."\\Services\\{$service}Service(\$this);\n    }", array_keys($services));
$write('Concerns/HasServices.php', 'namespace '.NS."\\Concerns;\n\n/** Generated by tools/generate.php. */\ntrait HasServices\n{\n".implode("\n\n", $accessors)."\n}\n");

echo count($named).' entities, '.count($services)." services.\n";
if (in_array('--names', $argv, true)) {
    foreach ($named as $endpoint) {
        echo "{$endpoint['service']}\\{$endpoint['class']} <- {$endpoint['path']} ({$endpoint['method']})\n";
    }
}
