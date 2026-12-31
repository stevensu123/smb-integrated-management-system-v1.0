<?php

namespace App\DataTables\Konten;

use App\Models\Activities;
use Illuminate\Support\Carbon;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\EloquentDataTable;
use App\DataTables\Konten\Base\BaseDataTables;

class ActivitiesDataTable extends BaseDataTables
{
    public function dataTable($query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            // ICON (PNG)
            ->editColumn('icon_class', function ($row) {
                if (!$row->icon_class) {
                    return '-';
                }

                return '<img src="' . $row->icon_class . '" 
                            alt="' . $row->icon_name . '" 
                            width="32">';
            })

            // DESCRIPTION (pendek)
            ->editColumn('description', function ($row) {
                return str()->limit(strip_tags($row->description), 50);
            })

            // LINK
            ->editColumn('link', function ($row) {
                return '<a href="' . $row->link . '" target="_blank">' . $row->link . '</a>';
            })

            // STATUS
            ->editColumn('is_active', function ($row) {
                return $row->is_active
                    ? '<span class="badge bg-success">Active</span>'
                    : '<span class="badge bg-secondary">Inactive</span>';
            })
            ->editColumn('created_at', function ($row) {
                return Carbon::parse($row->created_at)->format('d-m-Y'); // dd-mm-yyyy
            })

            // ACTION
            ->addColumn('action', function ($row) {
                return '
                <div class="d-flex gap-1 justify-content-center">

                    <!-- Tombol Edit Activities -->
                    <a href="' . route('activities.edit', ['activity' => $row->id]) . '"
                    class="btn btn-warning btn-sm"
                    title="Edit Activities">
                        <i class="bi bi-pencil"></i> Edit Activities
                    </a>

                    <!-- Tombol Delete Activities -->
                    <button class="btn btn-danger btn-sm deleteActivitiesButton"
                            data-id="' . $row->id . '"
                            data-title="' . e($row->title) . '"
                                data-icon="'. e($row->icon_class ).'"
                            title="Delete Activities">
                        <i class="bi bi-trash"></i> Delete Activities
                    </button>

                </div>
                ';
            })

            ->rawColumns(['icon_class', 'link', 'is_active', 'action'])
            ->setRowId('id');
    }

    public function query(Activities $model)
    {
        return $model->newQuery()->orderBy('order_no');
    }

    protected function tableId(): string
    {
        return 'activities-table';
    }

    protected function ajaxRoute(): string
    {
        return route('activities.index', ['slug' => request()->route('slug')]);
    }

    protected function columns(): array
    {
        return [
            Column::computed('DT_RowIndex')
                ->title('#')
                ->searchable(false)
                ->orderable(false),

            Column::make('icon_class')
                ->title('Icon')
                ->searchable(false)
                ->orderable(false),

            Column::make('title')->title('Title'),

            Column::make('description')->title('Description'),

            Column::make('link')->title('Link'),

            Column::make('order_no')->title('Order'),

            Column::make('is_active')->title('Status'),

            Column::make('created_at')->title('Created'),

            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(300)
                ->addClass('text-center'),
        ];
    }
}
