<?php

namespace App\DataTables\Konten;

use Carbon\Carbon;
use App\Models\Classes;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\EloquentDataTable;
use App\DataTables\Konten\Base\BaseDataTables;

class ClassesDataTable extends BaseDataTables
{
    public function dataTable($query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
        ->addIndexColumn()

        ->editColumn('created_at', function ($row) {
            return Carbon::parse($row->created_at)->format('d-m-Y');
        })

        ->editColumn('image', function ($row) {
            $status = $row->is_active ? 'Active' : 'Inactive';
            $imageUrl = $row->image
                ? asset('storage/' . $row->image)
                : asset('images/no-image.webp');

            return '
                <button type="button"
                    class="btn btn-sm btn-info w-100 view-class-btn"
                    data-title="' . e($row->title) . '"
                    data-description="' . e($row->description ?? '-') . '"
                    data-order="' . $row->order_no . '"
                    data-status="' . $status . '"
                    data-theme="' . ($row->theme_color ?? '-') . '"
                    data-button-text="' . e($row->button_text) . '"
                    data-button-link="' . e($row->button_link ?? '-') . '"
                    data-image="' . $imageUrl . '">
                    View
                </button>';
        })

        ->editColumn('is_active', function ($row) {
            return $row->is_active
                ? '<span class="badge bg-success">Active</span>'
                : '<span class="badge bg-danger">Inactive</span>';
        })

        ->addColumn('action', function ($row) {
            return '
                <div class="d-flex gap-1 justify-content-center">
                    <a href="' . route('classes.edit', ['slug' => request()->route('slug', ['slug' => request()->route('slug')]), 'class' => $row->id]) . '"
                       class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil"></i> Edit
                    </a>

                    <button class="btn btn-danger btn-sm deleteClassButton"
                        data-id="' . $row->id . '"
                        data-title="' . e($row->title) . '">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </div>
            ';
        })

        ->rawColumns(['image', 'is_active', 'action'])
        ->setRowId('id');
    }

    public function query(Classes $model)
    {
        return $model->newQuery();
    }

    protected function tableId(): string
    {
        return 'classes-table';
    }

    protected function ajaxRoute(): string
    {
        return route('classes.index', ['slug' => request()->route('slug')]);
    }

    protected function columns(): array
    {
         return [
        Column::make('DT_RowIndex')
            ->title('#')
            ->searchable(false)
            ->orderable(false),

        Column::make('title')
            ->title('Title'),

        Column::make('image')
            ->title('Preview')
            ->orderable(false)
            ->searchable(false),

        Column::make('button_text')
            ->title('Button Text'),

        Column::make('theme_color')
            ->title('Theme')
            ->defaultContent('-'),

        Column::make('order_no')
            ->title('Order'),

        Column::make('is_active')
            ->title('Status')
            ->orderable(false),

        Column::make('created_at')
            ->title('Created At'),

        Column::computed('action')
            ->title('Action')
            ->exportable(false)
            ->printable(false)
            ->orderable(false)
            ->searchable(false),
    ];
    }
}