<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Illuminate\Filesystem\Filesystem;

class MakeKontenDataTable extends Command
{
    protected $signature = 'make:konten-datatable {name}';
    protected $description = 'Create Konten DataTable extends BaseDataTables';

    public function handle()
    {
        $input = $this->argument('name');

        $name = Str::studly(class_basename($input));
        $className = "{$name}DataTable";

        $path = app_path("DataTables/Konten/{$className}.php");

        if (file_exists($path)) {
            $this->error("❌ {$className} already exists");
            return;
        }

        (new Filesystem)->put($path, $this->stub($name));

        $this->info("✅ {$className} created successfully");
    }

    protected function stub(string $name): string
    {
        $route = Str::kebab($name);

        return <<<PHP
<?php

namespace App\DataTables\Konten;

use App\DataTables\Konten\Base\BaseDataTables;
use App\Models\\{$name};
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;

class {$name}DataTable extends BaseDataTables
{
    public function dataTable(\$query): EloquentDataTable
    {
        return (new EloquentDataTable(\$query))
            ->addIndexColumn()
            ->setRowId('id');
    }

    public function query({$name} \$model)
    {
        return \$model->newQuery();
    }

    protected function tableId(): string
    {
        return '{$route}-table';
    }

    protected function ajaxRoute(): string
    {
        return route('{$route}.index');
    }

    protected function columns(): array
    {
        return [
            Column::make('id'),
            Column::make('created_at'),
            Column::computed('action')
                ->exportable(false)
                ->printable(false),
        ];
    }
}
PHP;
    }
}
