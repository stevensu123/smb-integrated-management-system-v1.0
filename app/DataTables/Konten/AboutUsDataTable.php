<?php

namespace App\DataTables\Konten;

use App\DataTables\Konten\Base\BaseDataTables;
use App\Models\AboutUs;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;

class AboutUsDataTable extends BaseDataTables
{
    public function dataTable($query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->setRowId('id');
    }

    public function query(AboutUs $model)
    {
        return $model->newQuery();
    }

    protected function tableId(): string
    {
        return 'about-us-table';
    }

    protected function ajaxRoute(): string
    {
        return route('about-us.index', ['slug' => request()->route('slug')]);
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