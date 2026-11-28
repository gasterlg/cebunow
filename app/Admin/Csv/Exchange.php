<?php

namespace App\Admin\Csv;

use App\Enums\Audience;
use App\Enums\EventCategory;
use App\Enums\Status;
use App\Enums\VenueCategory;
use App\Models\Area;
use App\Models\Event;
use App\Models\Venue;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/**
 * CSV import/export for Events and Venues (spec §16.9, plan §10: the VA bulk-researches in a spreadsheet).
 * Imports only ever create/refresh DRAFTS: nothing becomes verified or published by CSV.
 */
class Exchange
{
    public const MAX_ROWS = 2000;

    /** @var array<string, class-string<Model>> */
    public const RESOURCES = ['events' => Event::class, 'venues' => Venue::class];

    /** @return list<string> */
    public static function columns(string $slug): array
    {
        return match ($slug) {
            'events' => ['title', 'slug', 'category', 'start_at', 'end_at', 'venue_name', 'venue_text', 'area', 'price_min_php', 'price_max_php', 'is_free',
                'ticket_url', 'why_go', 'audience', 'description', 'recurrence', 'recurrence_until', 'source_url'],
            'venues' => ['name', 'slug', 'category', 'subcategory', 'summary', 'address', 'area', 'phone', 'website', 'booking_url', 'price_level',
                'languages', 'lat', 'lng', 'is_new_opening', 'opened_on'],
        };
    }

    /** Export-only, ignored on import. @return list<string> */
    public static function infoColumns(): array
    {
        return ['status', 'last_checked_at'];
    }

    // ----------------------------------------------------------------- export

    /** @return iterable<int, list<string>> */
    public static function exportRows(string $slug): iterable
    {
        $cols = self::columns($slug);
        yield array_merge($cols, self::infoColumns());

        $q = self::RESOURCES[$slug]::query()->orderBy('id');
        if ($slug === 'events') {
            $q->with(['venue', 'area']);
        } else {
            $q->with('area');
        }

        foreach ($q->cursor() as $m) {
            $row = [];
            foreach ($cols as $c) {
                $row[] = self::safe(self::cell($m, $c));
            }
            $row[] = $m->status->value;
            $row[] = $m->last_checked_at ? CarbonImmutable::instance($m->last_checked_at)->timezone(config('site.timezone'))->format('Y-m-d H:i') : '';
            yield $row;
        }
    }

    protected static function cell(Model $m, string $c): string
    {
        $tz = config('site.timezone');

        return match ($c) {
            'start_at', 'end_at' => $m->$c ? CarbonImmutable::instance($m->$c)->timezone($tz)->format('Y-m-d H:i') : '',
            'recurrence_until', 'opened_on' => $m->$c?->format('Y-m-d') ?? '',
            'venue_name' => (string) $m->venue?->name,
            'area' => (string) $m->area?->name,
            'category', 'audience' => $m->$c?->value ?? '',
            'languages' => implode(';', $m->languages ?? []),
            'is_free', 'is_new_opening' => $m->$c ? 'yes' : 'no',
            default => (string) ($m->$c ?? ''),
        };
    }

    /** Neutralise spreadsheet formula injection (=, +, -, @, tab, CR at the start of a cell). */
    public static function safe(string $v): string
    {
        return $v !== '' && str_contains("=+-@\t\r", $v[0]) ? "'".$v : $v;
    }

    // ----------------------------------------------------------------- import

    /**
     * Parse a CSV file into associative rows.
     *
     * @return array{rows: list<array<string,string>>, error: ?string}
     */
    public static function parse(string $path): array
    {
        $fh = fopen($path, 'r');
        if (! $fh) {
            return ['rows' => [], 'error' => 'Could not read the file.'];
        }
        $first = fgets($fh);
        rewind($fh);
        if ($first === false) {
            return ['rows' => [], 'error' => 'The file is empty.'];
        }
        $first = preg_replace('/^\xEF\xBB\xBF/', '', $first);
        $delim = substr_count($first, ';') > substr_count($first, ',') ? ';' : ',';

        $header = null;
        $rows = [];
        while (($r = fgetcsv($fh, 0, $delim)) !== false) {
            if ($header === null) {
                $r[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $r[0]);
                $header = array_map(fn ($h) => strtolower(trim((string) $h)), $r);

                continue;
            }
            if (count(array_filter($r, fn ($x) => trim((string) $x) !== '')) === 0) {
                continue;
            }
            if (count($rows) >= self::MAX_ROWS) {
                fclose($fh);

                return ['rows' => $rows, 'error' => 'Too many rows: the limit is '.self::MAX_ROWS.' per file.'];
            }
            $rows[] = array_combine($header, array_pad(array_slice($r, 0, count($header)), count($header), ''));
        }
        fclose($fh);

        return ['rows' => $rows, 'error' => null];
    }

    /** @return array{attrs: array<string,mixed>, errors: list<string>} */
    public static function prepare(string $slug, array $row): array
    {
        $row = array_map(fn ($v) => trim((string) $v), $row);
        $areas = Area::pluck('id', 'name')->mapWithKeys(fn ($id, $n) => [mb_strtolower($n) => $id]);

        $bool = fn ($v) => in_array(strtolower((string) $v), ['1', 'yes', 'y', 'true', 'free'], true);
        $attrs = [];

        if ($slug === 'events') {
            $v = Validator::make($row, [
                'title' => 'required|max:150', 'slug' => ['nullable', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
                'category' => ['required', Rule::in(array_column(EventCategory::cases(), 'value'))],
                'start_at' => 'required|date_format:Y-m-d H:i', 'end_at' => 'nullable|date_format:Y-m-d H:i|after:start_at',
                'price_min_php' => 'nullable|integer|min:0', 'price_max_php' => 'nullable|integer|min:0',
                'ticket_url' => 'nullable|url', 'source_url' => 'nullable|url', 'why_go' => 'nullable|max:140',
                'audience' => ['nullable', Rule::in(array_column(Audience::cases(), 'value'))],
                'recurrence' => ['nullable', 'regex:/^weekly:((mon|tue|wed|thu|fri|sat|sun),?)+$/i'],
                'recurrence_until' => 'nullable|date_format:Y-m-d',
            ]);
            $errors = $v->errors()->all();
            if (! $errors) {
                $tz = config('site.timezone');
                $venue = ($row['venue_name'] ?? '') !== '' ? Venue::whereRaw('LOWER(name) = ?', [mb_strtolower($row['venue_name'])])->first() : null;
                if (($row['venue_name'] ?? '') !== '' && ! $venue) {
                    $errors[] = "Venue “{$row['venue_name']}” not found (add it first, or use venue_text).";
                }
                if (($row['area'] ?? '') !== '' && ! isset($areas[mb_strtolower($row['area'])])) {
                    $errors[] = "Area “{$row['area']}” not found.";
                }
                $attrs = [
                    'title' => strip_tags($row['title']), 'slug' => ($row['slug'] ?? '') ?: null, 'category' => $row['category'],
                    'start_at' => CarbonImmutable::parse($row['start_at'], $tz)->utc(),
                    'end_at' => ($row['end_at'] ?? '') !== '' ? CarbonImmutable::parse($row['end_at'], $tz)->utc() : null,
                    'venue_id' => $venue?->id, 'venue_text' => ($row['venue_text'] ?? '') ?: null,
                    'area_id' => $areas[mb_strtolower($row['area'] ?? '')] ?? null,
                    'price_min_php' => ($row['price_min_php'] ?? '') !== '' ? (int) $row['price_min_php'] : null,
                    'price_max_php' => ($row['price_max_php'] ?? '') !== '' ? (int) $row['price_max_php'] : null,
                    'is_free' => $bool($row['is_free'] ?? ''), 'ticket_url' => ($row['ticket_url'] ?? '') ?: null,
                    'why_go' => ($row['why_go'] ?? '') ?: null, 'audience' => ($row['audience'] ?? '') ?: 'general',
                    'description' => ($row['description'] ?? '') !== '' ? strip_tags($row['description']) : null,
                    'recurrence' => ($row['recurrence'] ?? '') ? strtolower($row['recurrence']) : null,
                    'recurrence_until' => ($row['recurrence_until'] ?? '') ?: null, 'source_url' => ($row['source_url'] ?? '') ?: null,
                ];
            }
        } else {
            $v = Validator::make($row, [
                'name' => 'required|max:150', 'slug' => ['nullable', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
                'category' => ['required', Rule::in(array_column(VenueCategory::cases(), 'value'))],
                'website' => 'nullable|url', 'booking_url' => 'nullable|url',
                'price_level' => ['nullable', 'regex:/^([1-4]|₱{1,4})$/u'],
                'lat' => 'nullable|numeric|between:-90,90', 'lng' => 'nullable|numeric|between:-180,180',
                'opened_on' => 'nullable|date_format:Y-m-d',
            ]);
            $errors = $v->errors()->all();
            if (! $errors) {
                if (($row['area'] ?? '') !== '' && ! isset($areas[mb_strtolower($row['area'])])) {
                    $errors[] = "Area “{$row['area']}” not found.";
                }
                $pl = $row['price_level'] ?? '';
                $attrs = [
                    'name' => strip_tags($row['name']), 'slug' => ($row['slug'] ?? '') ?: null, 'category' => $row['category'],
                    'subcategory' => ($row['subcategory'] ?? '') ?: null, 'summary' => ($row['summary'] ?? '') !== '' ? strip_tags($row['summary']) : null,
                    'address' => ($row['address'] ?? '') ?: null, 'area_id' => $areas[mb_strtolower($row['area'] ?? '')] ?? null,
                    'phone' => ($row['phone'] ?? '') ?: null, 'website' => ($row['website'] ?? '') ?: null, 'booking_url' => ($row['booking_url'] ?? '') ?: null,
                    'price_level' => $pl === '' ? null : (ctype_digit($pl) ? (int) $pl : mb_strlen($pl)),
                    'languages' => ($row['languages'] ?? '') !== '' ? array_values(array_filter(array_map('trim', explode(';', $row['languages'])))) : null,
                    'lat' => ($row['lat'] ?? '') !== '' ? (float) $row['lat'] : null, 'lng' => ($row['lng'] ?? '') !== '' ? (float) $row['lng'] : null,
                    'is_new_opening' => $bool($row['is_new_opening'] ?? ''), 'opened_on' => ($row['opened_on'] ?? '') ?: null,
                ];
            }
        }

        return ['attrs' => $attrs, 'errors' => $errors];
    }

    /** Find an existing record to refresh: by slug, else by title/name. */
    protected static function existing(string $slug, array $attrs): ?Model
    {
        $class = self::RESOURCES[$slug];
        if (! empty($attrs['slug'])) {
            return $class::where('slug', $attrs['slug'])->first();
        }

        return $slug === 'venues'
            ? Venue::whereRaw('LOWER(name) = ?', [mb_strtolower($attrs['name'])])->first()
            : Event::where('title', $attrs['title'])->where('start_at', $attrs['start_at'])->first();
    }

    /**
     * @param  list<array<string,string>>  $rows
     * @return array{created:int, updated:int, skipped:list<string>, errors:array<int,list<string>>}
     */
    public static function import(string $slug, array $rows, bool $commit): array
    {
        $report = ['created' => 0, 'updated' => 0, 'skipped' => [], 'errors' => []];

        foreach ($rows as $i => $row) {
            $line = $i + 2; // header is line 1
            ['attrs' => $attrs, 'errors' => $errors] = self::prepare($slug, $row);
            if ($errors) {
                $report['errors'][$line] = $errors;

                continue;
            }
            $attrs = array_filter($attrs, fn ($v, $k) => $k !== 'slug' || $v, ARRAY_FILTER_USE_BOTH);
            $existing = self::existing($slug, $attrs);

            if ($existing) {
                if ($existing->status === Status::Published) {
                    $report['skipped'][] = "Line {$line}: “".($existing->title ?? $existing->name).'” is published — edit it in the admin.';

                    continue;
                }
                if ($commit) {
                    unset($attrs['slug']);
                    $existing->update($attrs);
                }
                $report['updated']++;
            } else {
                if ($commit) {
                    self::RESOURCES[$slug]::create($attrs + ['status' => Status::Draft, 'human_verified' => false]);
                }
                $report['created']++;
            }
        }

        return $report;
    }
}
