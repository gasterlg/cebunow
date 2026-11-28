<?php

namespace App\Livewire\Admin;

use App\Admin\Field;
use App\Admin\Resource;
use App\Admin\Resources\Registry;
use App\Admin\Resources\UserResource;
use App\Enums\Status;
use App\Models\Correction;
use App\Models\PickSet;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class ResourceForm extends Component
{
    public string $resource;

    public ?int $recordId = null;

    /** @var array<string, mixed> */
    public array $data = [];

    public function mount(string $resource, ?int $id = null): void
    {
        $this->resource = $resource;
        $this->recordId = $id;
        $class = $this->class();

        $model = $this->model();
        abort_unless($class::canEdit(auth()->user(), $model) || $id, 403);

        foreach ($this->fields() as $f) {
            $this->data[$f->key] = $f->initial($model->exists ? $model : null);
        }
        if (! $model->exists) {
            $this->applyCreateDefaults($class);
        }
    }

    /** @param class-string<resource> $class */
    protected function applyCreateDefaults(string $class): void
    {
        if (array_key_exists('week_start', $this->data) && ! $this->data['week_start']) {
            $this->data['week_start'] = now(config('site.timezone'))->startOfWeek()->format('Y-m-d');
        }
        if (array_key_exists('corrected_at', $this->data) && ! $this->data['corrected_at']) {
            $this->data['corrected_at'] = now(config('site.timezone'))->format('Y-m-d\TH:i');
        }
        foreach (['source' => 'editor', 'audience' => 'general', 'kind' => null] as $k => $v) {
            if ($v && array_key_exists($k, $this->data) && ! $this->data[$k]) {
                $this->data[$k] = $v;
            }
        }
        foreach ($this->fields() as $f) {
            if ($f->type === 'select' && ! $this->data[$f->key] && $f->required && is_string($f->options) && enum_exists($f->options)) {
                $this->data[$f->key] = ($f->options)::cases()[0]->value;
            }
        }
    }

    /** @return class-string<resource> */
    protected function class(): string
    {
        $class = Registry::find($this->resource);
        abort_unless($class && $class::allows(auth()->user()), 404);

        return $class;
    }

    protected function model(): Model
    {
        $class = $this->class();

        return $this->recordId ? $class::query()->findOrFail($this->recordId) : new ($class::$model);
    }

    /** @return list<Field> */
    protected function fields(): array
    {
        return collect($this->class()::form())->flatten()->all();
    }

    // ------------------------------------------------------------- repeaters

    public function addRow(string $key): void
    {
        $f = collect($this->fields())->firstWhere('key', $key);
        $this->data[$key][] = $f->blankRow();
    }

    public function removeRow(string $key, int $i): void
    {
        unset($this->data[$key][$i]);
        $this->data[$key] = array_values($this->data[$key]);
    }

    public function moveRow(string $key, int $i, int $dir): void
    {
        $j = $i + $dir;
        if (! isset($this->data[$key][$j])) {
            return;
        }
        [$this->data[$key][$i], $this->data[$key][$j]] = [$this->data[$key][$j], $this->data[$key][$i]];
    }

    // ---------------------------------------------------------------- saving

    public function save(): void
    {
        $this->persist(null);
    }

    public function moveTo(string $to): void
    {
        $target = Status::from($to);
        $model = $this->model();
        $class = $this->class();
        abort_unless(in_array($target, $class::transitions(auth()->user(), $model), true), 403);

        $this->persist($target);
    }

    public function markChecked(): void
    {
        $this->data['last_checked_at'] = now(config('site.timezone'))->format('Y-m-d\TH:i');
        $this->persist(null);
    }

    public function destroy(): void
    {
        $class = $this->class();
        abort_unless($this->recordId && $class::canDelete(auth()->user()), 403);
        abort_if($this->model() instanceof User && $this->model()->is(auth()->user()), 422);
        $this->model()->delete();
        session()->flash('status', $class::$singular.' deleted.');
        $this->redirect($class::url(), navigate: true);
    }

    protected function persist(?Status $newStatus): void
    {
        $class = $this->class();
        $user = auth()->user();
        $model = $this->model();
        abort_unless($class::canEdit($user, $model), 403);

        $this->validate($this->rules(), [], $this->attributesMap());

        if ($class === UserResource::class && ! $model->exists && blank($this->data['password'] ?? null)) {
            $this->addError('data.password', 'A password is required for new users.');

            return;
        }

        DB::transaction(function () use ($class, $model, $user, $newStatus) {
            foreach ($this->fields() as $f) {
                if (in_array($f->type, ['multi', 'rows'], true) || $f->key === 'tag_names') {
                    continue;
                }
                $f->apply($model, $this->data[$f->key] ?? null);
            }

            if (! $model->exists && $class::usesWorkflow()) {
                $model->status = Status::Draft;
            }
            if (! $model->exists && $model instanceof User) {
                $model->email_verified_at = now();
            }
            if ($model->isDirty('last_checked_at') && method_exists($model, 'checker')) {
                $model->checked_by = $user->id;
            }
            if ($model instanceof PickSet) {
                $model->title = $model->title ?: 'Picks';
                $model->publish_at ??= PickSet::defaultPublishAt($model->week_start);
            }
            if ($model instanceof Correction) {
                $model->user_id ??= $user->id;
            }

            $model->save();
            $this->syncRelations($model);

            if ($newStatus) {
                $model->status = $newStatus;
                if ($user->canPublish() && method_exists($model, 'editor')) {
                    $model->editor_id = $user->id;
                }
                if ($newStatus === Status::Published && $model instanceof PickSet) {
                    $model->published_at = now();
                }
                $model->save();
            }

            $this->recordId = $model->getKey();
        });

        session()->flash('status', $class::$singular.' saved'.($newStatus ? ' — now '.$newStatus->label() : '').'.');
        $this->redirect($class::url('edit', $this->recordId), navigate: true);
    }

    protected function syncRelations(Model $model): void
    {
        foreach ($this->fields() as $f) {
            if ($f->type === 'multi') {
                $model->{$f->relation}()->sync($this->data[$f->key] ?? []);
            } elseif ($f->key === 'tag_names') {
                $ids = collect(explode(',', (string) $this->data['tag_names']))
                    ->map(fn ($n) => trim($n))->filter()->unique()
                    ->map(fn ($n) => Tag::firstOrCreate(['slug' => Str::slug($n)], ['name' => $n])->id)->all();
                $model->tags()->sync($ids);
            } elseif ($f->type === 'rows') {
                $this->syncRows($model, $f);
            }
        }
    }

    protected function syncRows(Model $model, Field $f): void
    {
        $model->{$f->relation}()->delete();
        foreach (array_values($this->data[$f->key] ?? []) as $i => $row) {
            $attrs = [$f->orderColumn => $f->orderColumn === 'rank' ? $i + 1 : $i];
            foreach ($f->sub as $s) {
                $v = $row[$s->key] ?? null;
                if ($s->type === 'morph') {
                    [$alias, $id] = array_pad(explode(':', (string) $v, 2), 2, null);
                    $attrs[$s->key.'_type'] = $id ? $alias : null;
                    $attrs[$s->key.'_id'] = $id ?: null;
                } else {
                    $attrs[$s->key] = blank($v) ? null : $v;
                }
            }
            $model->{$f->relation}()->create($attrs);
        }
    }

    /** @return array<string, array<int, mixed>> */
    protected function rules(): array
    {
        $table = (new ($this->class()::$model))->getTable();
        $rules = [];
        foreach ($this->fields() as $f) {
            $rules = array_merge($rules, $f->validationRules($table, $this->recordId));
        }

        return $rules;
    }

    /** @return array<string,string> */
    protected function attributesMap(): array
    {
        $out = [];
        foreach ($this->fields() as $f) {
            $out['data.'.$f->key] = Str::lower($f->label);
        }

        return $out;
    }

    public function render()
    {
        $class = $this->class();
        $model = $this->model();
        $user = auth()->user();

        return view('livewire.admin.resource-form', [
            'res' => $class,
            'model' => $model,
            'sections' => $class::form(),
            'transitions' => $class::transitions($user, $model),
            'canEdit' => $class::canEdit($user, $model),
            'canDelete' => $model->exists && $class::canDelete($user),
            'title' => $model->exists ? $class::recordTitle($model) : 'New '.Str::lower($class::$singular),
            'revisions' => $model->exists && method_exists($model, 'revisions') ? $model->revisions()->with('user')->limit(10)->get() : collect(),
        ]);
    }
}
