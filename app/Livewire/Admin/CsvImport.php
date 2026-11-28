<?php

namespace App\Livewire\Admin;

use App\Admin\Csv\Exchange;
use App\Admin\Resources\Registry;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
class CsvImport extends Component
{
    use WithFileUploads;

    public string $resource;

    public $file;

    /** @var array{created:int,updated:int,skipped:list<string>,errors:array<int,list<string>>}|null */
    public ?array $report = null;

    public ?string $fileError = null;

    public bool $done = false;

    public function mount(string $resource): void
    {
        $this->resource = $resource;
        $this->res();
    }

    protected function res(): string
    {
        $class = Registry::find($this->resource);
        abort_unless($class && isset(Exchange::RESOURCES[$this->resource]) && $class::allows(auth()->user()), 404);

        return $class;
    }

    public function updatedFile(): void
    {
        $this->validate(['file' => 'required|file|max:2048|mimes:csv,txt']);
        $this->preview();
    }

    protected function preview(): void
    {
        $this->done = false;
        $parsed = Exchange::parse($this->file->getRealPath());
        $this->fileError = $parsed['error'];
        $this->report = $parsed['error'] && ! $parsed['rows'] ? null : Exchange::import($this->resource, $parsed['rows'], commit: false);
    }

    public function commit(): void
    {
        $this->validate(['file' => 'required|file|max:2048|mimes:csv,txt']);
        $parsed = Exchange::parse($this->file->getRealPath());
        abort_if($parsed['error'], 422, $parsed['error']);

        $this->report = DB::transaction(fn () => Exchange::import($this->resource, $parsed['rows'], commit: true));
        $this->done = true;
        $this->reset('file');
    }

    public function render()
    {
        $r = $this->res();

        return view('livewire.admin.csv-import', ['res' => $r, 'title' => 'Import '.$r::$plural, 'columns' => Exchange::columns($this->resource)]);
    }
}
