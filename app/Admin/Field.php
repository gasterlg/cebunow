<?php

namespace App\Admin;

use App\Models\Media;
use BackedEnum;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

/**
 * Declarative form field for the home-made admin. No third-party admin package.
 */
class Field
{
    public string $label;

    public bool $required = false;

    public ?string $help = null;

    public bool $half = false;

    public bool $full = false;

    /** @var array<int, mixed> */
    public array $extraRules = [];

    /** @var array<string, string>|string|null options map or enum class */
    public array|string|null $options = null;

    public ?string $model = null;       // belongsTo / multi / morph models

    public ?string $labelColumn = 'name';

    /** @var list<string> morph aliases for morph picker */
    public array $morphs = [];

    /** @var list<Field> sub-fields for rows/list */
    public array $sub = [];

    public ?string $relation = null;    // hasMany relation for rows

    public ?string $orderColumn = null; // position/rank column for rows

    public int $max = 0;

    public bool $unique = false;

    public ?string $placeholder = null;

    public int $rowsHeight = 4;

    public function __construct(public string $type, public string $key)
    {
        $this->label = str($key)->replace('_id', '')->replace('_', ' ')->headline()->toString();
    }

    public static function make(string $type, string $key): static
    {
        return new static($type, $key);
    }

    public static function text(string $key): static
    {
        return new static('text', $key);
    }

    public static function url(string $key): static
    {
        return new static('url', $key);
    }

    public static function slug(string $key = 'slug'): static
    {
        return (new static('slug', $key))->help('Leave blank to generate from the title.');
    }

    public static function textarea(string $key): static
    {
        return new static('textarea', $key);
    }

    public static function markdown(string $key): static
    {
        return (new static('markdown', $key))->full();
    }

    public static function number(string $key): static
    {
        return new static('number', $key);
    }

    public static function date(string $key): static
    {
        return new static('date', $key);
    }

    public static function datetime(string $key): static
    {
        return new static('datetime', $key);
    }

    public static function toggle(string $key): static
    {
        return new static('toggle', $key);
    }

    public static function password(string $key = 'password'): static
    {
        return new static('password', $key);
    }

    public static function tags(string $key): static
    {
        return (new static('tags', $key))->help('Comma-separated.');
    }

    /** @param array<string,string>|class-string<BackedEnum> $options */
    public static function select(string $key, array|string $options): static
    {
        $f = new static('select', $key);
        $f->options = $options;

        return $f;
    }

    /** @param class-string<Model> $model */
    public static function belongsTo(string $key, string $model, string $labelColumn = 'name'): static
    {
        $f = new static('belongsTo', $key);
        $f->model = $model;
        $f->labelColumn = $labelColumn;

        return $f;
    }

    /** Many-to-many via morphToMany relation (checkbox list). */
    public static function multi(string $relation, string $model, string $labelColumn = 'name'): static
    {
        $f = new static('multi', $relation);
        $f->model = $model;
        $f->labelColumn = $labelColumn;
        $f->relation = $relation;

        return $f;
    }

    public static function media(string $key): static
    {
        return new static('media', $key);
    }

    /** Free-form list of small records stored as JSON (e.g. sources: label + url). */
    public static function list(string $key, Field ...$sub): static
    {
        $f = new static('list', $key);
        $f->sub = $sub;

        return $f->full();
    }

    /** Pick one record of several morph types. Stored as item_type + item_id. */
    public static function morph(string $key, string ...$aliases): static
    {
        $f = new static('morph', $key);
        $f->morphs = $aliases;

        return $f;
    }

    /** Ordered child rows (hasMany). */
    public static function rows(string $relation, string $orderColumn, Field ...$sub): static
    {
        $f = new static('rows', $relation);
        $f->relation = $relation;
        $f->orderColumn = $orderColumn;
        $f->sub = $sub;

        return $f->full();
    }

    public function label(string $l): static
    {
        $this->label = $l;

        return $this;
    }

    public function required(bool $r = true): static
    {
        $this->required = $r;

        return $this;
    }

    public function help(string $h): static
    {
        $this->help = $h;

        return $this;
    }

    public function half(): static
    {
        $this->half = true;

        return $this;
    }

    public function full(): static
    {
        $this->full = true;

        return $this;
    }

    public function max(int $n): static
    {
        $this->max = $n;

        return $this;
    }

    public function unique(): static
    {
        $this->unique = true;

        return $this;
    }

    public function placeholder(string $p): static
    {
        $this->placeholder = $p;

        return $this;
    }

    public function rules(mixed ...$r): static
    {
        $this->extraRules = array_merge($this->extraRules, $r);

        return $this;
    }

    public function height(int $rows): static
    {
        $this->rowsHeight = $rows;

        return $this;
    }

    /** @return array<string,string> */
    public function optionMap(): array
    {
        if (is_string($this->options) && enum_exists($this->options)) {
            return ($this->options)::options();
        }
        if ($this->type === 'belongsTo' || $this->type === 'multi' || $this->type === 'media') {
            return $this->recordOptions();
        }

        return (array) $this->options;
    }

    /** @return array<int|string,string> */
    public function recordOptions(): array
    {
        if ($this->type === 'media') {
            return Media::query()->latest('id')->limit(300)->get()
                ->mapWithKeys(fn ($m) => [$m->id => '#'.$m->id.' · '.($m->alt ?: basename($m->path)).($m->credit ? ' ('.$m->credit.')' : '')])
                ->all();
        }

        return ($this->model)::query()->orderBy($this->labelColumn)->limit(500)->pluck($this->labelColumn, 'id')->all();
    }

    /** @return array<string,string> "alias:id" => label, for morph pickers */
    public function morphOptions(): array
    {
        $out = [];
        foreach ($this->morphs as $alias) {
            $class = Relation::getMorphedModel($alias);
            $col = in_array($alias, ['organization', 'person', 'area', 'venue', 'development'], true) ? 'name' : 'title';
            if ($alias === 'venue' || $alias === 'development') {
                $col = 'name';
            }
            $q = $class::query()->latest('id')->limit(150);
            foreach ($q->get() as $m) {
                $out[$alias.':'.$m->getKey()] = str($alias)->headline().' · '.($m->{$col} ?? $m->name ?? $m->title ?? '#'.$m->getKey());
            }
        }

        return $out;
    }

    // ---------------------------------------------------------------- loading

    public function initial(?Model $m): mixed
    {
        $v = $m?->getAttribute($this->key);

        return match ($this->type) {
            'toggle' => (bool) $v,
            'datetime' => $v ? CarbonImmutable::instance($v)->timezone(config('site.timezone'))->format('Y-m-d\TH:i') : '',
            'date' => $v ? $v->format('Y-m-d') : '',
            'select' => $v instanceof BackedEnum ? $v->value : (string) ($v ?? ''),
            'belongsTo', 'media' => $v ?? '',
            'password' => '',
            'tags' => $this->relation === 'tags' || $this->key === 'tag_names'
                ? ($m ? $m->tags->pluck('name')->implode(', ') : '')
                : (is_array($v) ? implode(', ', $v) : ''),
            'multi' => $m ? $m->{$this->relation}->pluck('id')->map(fn ($i) => (string) $i)->all() : [],
            'list' => collect($v ?? [])->map(fn ($row) => array_merge(
                collect($this->sub)->mapWithKeys(fn (Field $s) => [$s->key => ''])->all(), (array) $row))->values()->all(),
            'rows' => $m ? $m->{$this->relation}->map(fn ($r) => $this->rowInitial($r))->values()->all() : [],
            default => $v ?? '',
        };
    }

    /** @return array<string,mixed> */
    public function blankRow(): array
    {
        return collect($this->sub)->mapWithKeys(fn (Field $s) => [$s->key => $s->type === 'toggle' ? false : ''])->all();
    }

    protected function rowInitial(Model $r): array
    {
        $row = [];
        foreach ($this->sub as $s) {
            $row[$s->key] = match ($s->type) {
                'morph' => $r->item_type ? $r->item_type.':'.$r->item_id : '',
                'date' => $r->{$s->key}?->format('Y-m-d') ?? '',
                'toggle' => (bool) $r->{$s->key},
                default => $r->{$s->key} ?? '',
            };
        }

        return $row;
    }

    // ------------------------------------------------------------------ rules

    /** @return array<string, array<int, mixed>> keyed by data.* path */
    public function validationRules(string $table, ?int $ignoreId, string $prefix = 'data.'): array
    {
        $path = $prefix.$this->key;
        $req = $this->required ? 'required' : 'nullable';

        $rules = match ($this->type) {
            'text', 'password' => [$req, 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'url' => [$req, 'url', 'max:500'],
            'textarea' => [$req, 'string', 'max:'.($this->max ?: 5000)],
            'markdown' => [$req, 'string', 'max:200000'],
            'number' => in_array($this->key, ['lat', 'lng'], true) ? [$req, 'numeric'] : [$req, 'numeric', 'min:0'],
            'date' => [$req, 'date'],
            'datetime' => [$req, 'date'],
            'toggle' => ['boolean'],
            'tags' => ['nullable', 'string', 'max:1000'],
            'select' => [$req, Rule::in(array_keys($this->optionMap()))],
            'belongsTo' => [$req, 'integer', Rule::exists((new ($this->model))->getTable(), 'id')],
            'media' => ['nullable', 'integer', Rule::exists('media', 'id')],
            'multi' => ['array'],
            'list', 'rows' => ['array'],
            default => [],
        };

        if ($this->max && in_array($this->type, ['text'], true)) {
            $rules = array_map(fn ($r) => $r === 'max:255' ? 'max:'.$this->max : $r, $rules);
        }
        if ($this->type === 'slug' || $this->unique) {
            $rules[] = Rule::unique($table, $this->type === 'slug' ? 'slug' : $this->key)->ignore($ignoreId);
        }

        $out = [$path => array_merge($rules, $this->extraRules)];

        if ($this->type === 'multi') {
            $out[$path.'.*'] = ['integer', Rule::exists((new ($this->model))->getTable(), 'id')];
        }
        if ($this->type === 'list' || $this->type === 'rows') {
            foreach ($this->sub as $s) {
                foreach ($s->validationRules('', null, $path.'.*.') as $p => $r) {
                    // Items live inside a JSON column, so they are not bound by varchar(255); allow long source labels/URLs.
                    $out[$p] = array_map(fn ($rule) => match ($rule) {
                        'max:255' => 'max:2000',
                        'max:500' => 'max:2000',
                        default => $rule,
                    }, $r);
                }
            }
        }
        if ($this->type === 'morph') {
            $out[$path] = [$req, Rule::in(array_keys($this->morphOptions()))];
        }

        return $out;
    }

    // ----------------------------------------------------------------- saving

    /** Apply a plain-column value to the model. Relation fields are handled by the form. */
    public function apply(Model $m, mixed $value): void
    {
        $v = match ($this->type) {
            'toggle' => (bool) $value,
            'datetime' => filled($value) ? CarbonImmutable::parse($value, config('site.timezone'))->utc() : null,
            'number' => filled($value) ? $value + 0 : null,
            'tags' => $this->key === 'tag_names' ? false
                : (collect(explode(',', (string) $value))->map('trim')->filter()->values()->all() ?: null),
            'list' => collect($value)
                ->map(fn ($r) => array_filter((array) $r, fn ($x) => filled($x)))
                ->filter()->values()->all() ?: null,
            'password' => filled($value) ? $value : false,
            'multi', 'rows' => false,
            default => blank($value) ? null : $value,
        };

        if ($v === false && $this->type !== 'toggle') {
            return; // not a plain column / nothing to change
        }
        if ($v === null && ! self::columnIsNullable($m, $this->key)) {
            return; // keep the DB default instead of violating NOT NULL
        }

        $m->{$this->key} = $v;
    }

    /** @var array<string, array<string, bool>> */
    protected static array $nullable = [];

    protected static function columnIsNullable(Model $m, string $column): bool
    {
        $table = $m->getTable();
        if (! isset(self::$nullable[$table])) {
            foreach (Schema::getColumns($table) as $c) {
                self::$nullable[$table][$c['name']] = (bool) $c['nullable'];
            }
        }

        return self::$nullable[$table][$column] ?? true;
    }
}
