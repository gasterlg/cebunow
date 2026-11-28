<?php

namespace App\Livewire\Admin;

use App\Admin\Resource;
use App\Admin\Resources\Registry;
use App\Enums\Status;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
class ResourceIndex extends Component
{
    use WithPagination;

    public string $resource;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url]
    public string $status = '';

    #[Url]
    public bool $stale = false;

    #[Url]
    public string $sort = '';

    #[Url]
    public string $dir = 'desc';

    /** @var class-string<resource> */
    protected string $class;

    public function mount(string $resource): void
    {
        $this->resource = $resource;
        $this->class();
        if (! $this->sort) {
            [$this->sort, $this->dir] = $this->class()::defaultSort();
        }
    }

    /** @return class-string<resource> */
    protected function class(): string
    {
        $class = Registry::find($this->resource);
        abort_unless($class && $class::allows(auth()->user()), 404);

        return $this->class = $class;
    }

    public function updating($name): void
    {
        if (in_array($name, ['search', 'status', 'stale'], true)) {
            $this->resetPage();
        }
    }

    public function sortBy(string $key): void
    {
        $this->dir = $this->sort === $key && $this->dir === 'asc' ? 'desc' : 'asc';
        $this->sort = $key;
    }

    public function delete(int $id): void
    {
        $class = $this->class();
        abort_unless($class::canDelete(auth()->user()), 403);
        $model = $class::query()->findOrFail($id);
        abort_if($model instanceof User && $model->is(auth()->user()), 422, 'You cannot delete yourself.');
        $model->delete();
        session()->flash('status', $class::$singular.' deleted.');
    }

    protected function query(): Builder
    {
        $class = $this->class();
        $q = $class::query();

        if ($this->search !== '') {
            $term = '%'.str_replace(['%', '_'], ['\%', '\_'], $this->search).'%';
            $q->where(function (Builder $q) use ($class, $term) {
                foreach ($class::searchable() as $col) {
                    $q->orWhere($col, 'like', $term);
                }
            });
        }
        if ($this->status !== '' && $class::usesWorkflow() && Status::tryFrom($this->status)) {
            $q->where('status', $this->status);
        }
        if ($this->stale && $class::usesWorkflow()) {
            $days = config('site.stale_days.'.strtolower(class_basename($class::$model)), 90);
            $q->where(fn ($q) => $q->whereNull('last_checked_at')->orWhere('last_checked_at', '<', now()->subDays($days)));
        }

        $allowed = collect($class::columns())->pluck('key')->reject(fn ($k) => str_contains($k, '.'))->all();
        $sort = in_array($this->sort, [...$allowed, 'updated_at', 'created_at'], true) ? $this->sort : 'id';

        return $q->orderBy($sort, $this->dir === 'asc' ? 'asc' : 'desc');
    }

    public function render()
    {
        $class = $this->class();

        return view('livewire.admin.resource-index', [
            'res' => $class,
            'rows' => $this->query()->with($class::with())->paginate(25),
            'statuses' => Status::cases(),
            'title' => $class::$plural,
        ]);
    }
}
