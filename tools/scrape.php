<?php

declare(strict_types=1);

/**
 * Builds resources/schema/exact-online.json from the public Exact Online REST reference.
 *
 *   php tools/scrape.php [cache-directory]
 *
 * Pages found in the cache directory are reused, missing ones are downloaded.
 */
const BASE = 'https://start.exactonline.nl/docs/';

$cache = $argv[1] ?? sys_get_temp_dir().'/exact-online-docs';
is_dir($cache) || mkdir($cache, 0777, true);

$page = function (string $file, string $url) use ($cache): string {
    $path = $cache.'/'.$file;

    if (! is_file($path) || filesize($path) === 0) {
        $html = file_get_contents(BASE.$url);
        $html !== false || exit("Could not download {$url}\n");
        file_put_contents($path, $html);
    }

    return (string) file_get_contents($path);
};

$text = fn (?string $html): string => trim((string) preg_replace('/\s+/u', ' ', html_entity_decode(
    strip_tags(str_replace('<', ' <', (string) $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8',
)));

$match = function (string $pattern, string $subject): ?string {
    return preg_match($pattern, $subject, $m) === 1 ? $m[1] : null;
};

$index = $page('_index.html', 'HlpRestAPIResources.aspx?SourceAction=10');
preg_match_all('/<tr class="filter ([^"]*)">(.*?)<\/tr>/s', $index, $rows, PREG_SET_ORDER);

$endpoints = [];

foreach ($rows as [, $classes, $row]) {
    $name = (string) $match('/name=(\w+)/', $row);
    preg_match_all('/<td[^>]*>(.*?)<\/td>/s', $row, $cells);
    $html = $page($name.'.html', 'HlpRestAPIResourcesDetails.aspx?name='.$name);

    $uri = $text($match('/id="serviceUri"[^>]*>(.*?)<\/p>/s', $html));
    preg_match_all('/name="functionParameter" data-name="([^"]*)" data-type="([^"]*)"/', $html, $parameters, PREG_SET_ORDER);

    $table = substr($html, (int) strpos($html, '<h2>Properties</h2>'));
    preg_match_all('/<tr class="([^"]*)">\s*(<td>.*?)<\/tr>/s', $table, $propertyRows, PREG_SET_ORDER);
    $filterColumn = str_contains($table, 'can be used in a filter');
    $properties = [];

    foreach ($propertyRows as [, $rowClass, $body]) {
        if (preg_match('/class="showget" name="([^"]*)" data-type="([^"]*)"\s+data-isnavigation="(\w+)" data-key="(\w+)"/', $body, $m) !== 1) {
            continue;
        }

        // Hidden properties are not part of the published reference.
        if (preg_match('/class="showget" name="[^"]*"[^>]*data-hidden="True"/', $body) === 1) {
            continue;
        }

        preg_match_all('/<td([^>]*)>(.*?)<\/td>/s', $body, $tds, PREG_SET_ORDER);
        $getOnly = str_contains($rowClass, 'showget');
        $properties[] = array_filter([
            'name' => $m[1],
            'type' => $m[2],
            'key' => $m[4] === 'True',
            'navigation' => $m[3] === 'True',
            'target' => $match('/HlpRestAPIResourcesDetails\.aspx\?name=(\w+)/', $tds[1][2] ?? ''),
            'mandatory' => $text($tds[2][2] ?? '') === 'True',
            'post' => ! $getOnly && ($m[3] === 'True' || str_contains($tds[3][2] ?? '', '<input')),
            'put' => ! $getOnly && str_contains($tds[4][2] ?? '', '<input'),
            'webhook' => str_contains($body, 'Supports webhook'),
            'filter' => $filterColumn && str_contains($body, 'Mandatory filter'),
            'description' => $text(end($tds)[2]),
        ], fn (mixed $value): bool => $value !== null && $value !== false && $value !== '');
    }

    $endpoints[$name] = array_filter([
        'name' => $name,
        'service' => $text($cells[1][0]),
        'uri' => $uri,
        'methods' => array_map('trim', explode(',', $text($cells[1][3]))),
        'function' => str_contains($cells[1][2], 'Function Details'),
        'parameters' => array_map(fn (array $p): array => ['name' => $p[1], 'type' => $p[2]], $parameters),
        'beta' => str_contains($uri, '/beta/') || str_contains($html, '<h2>Beta</h2>'),
        'webhook' => ! str_contains($classes, 'HasNoWebhook'),
        'scope' => $match('/scope="([^"]*)"/', $row),
        'mandatory_filters' => $match('/name="mandatoryFiltersAndOrderBy" data-name="([^"]*)"/', $html),
        'restricted_filters' => $filterColumn,
        'notes' => $text($match('/<h2>Good to know<\/h2>(.*?)<h2>/s', $html)),
        'returns' => $text($match('/id="returnValue"[^>]*>(.*?)<\/p>/s', $html)),
        'properties' => $properties,
    ], fn (mixed $value): bool => ! in_array($value, [null, false, '', []], true));
}

ksort($endpoints);

$target = __DIR__.'/../resources/schema/exact-online.json';
file_put_contents($target, json_encode(array_values($endpoints), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)."\n");
echo count($endpoints)." endpoints written.\n";
