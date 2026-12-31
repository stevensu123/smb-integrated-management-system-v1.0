<?php

namespace App\DataTables\Konten;

use Carbon\Carbon;
use App\Models\Events;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\EloquentDataTable;
use App\DataTables\Konten\Base\BaseDataTables;

class EventsDataTable extends BaseDataTables
{
    public function dataTable($query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('image', function ($row) {
            $status = $row->is_active ? 'Active' : 'Inactive';
            $imageUrl = $row->image
                ? asset('storage/' . $row->image)
                : asset('images/no-image.webp');

               return '
        <button type="button"
            class="btn btn-sm btn-info w-100 view-event-btn"

            data-title="' . e($row->title) . '"
            data-location="' . e($row->location) . '"

            data-start-date="' . $row->start_date . '"
            data-end-date="' . ($row->end_date ?? '') . '"

            data-start-time="' . $row->start_time . '"
            data-end-time="' . $row->end_time . '"

            data-status="' . $status . '"

            data-color-code="' . ($row->color_code ?? '') . '"
            data-is-gradient="' . ($row->is_gradient ? 1 : 0) . '"
            data-color-start="' . ($row->color_start ?? '') . '"
            data-color-end="' . ($row->color_end ?? '') . '"

            data-image="' . $imageUrl . '">
            View
        </button>
    ';

        })

            ->editColumn('start_date', function ($row) {
                return Carbon::parse($row->start_date)->format('d-m-Y');
            })

            ->editColumn('end_date', function ($row) {
                return $row->end_date
                    ? Carbon::parse($row->end_date)->format('d-m-Y')
                    : '-';
            })

            ->addColumn('time', function ($row) {
                return Carbon::parse($row->start_time)->format('H:i')
                    . ' - ' .
                    Carbon::parse($row->end_time)->format('H:i');
            })

            ->addColumn('color', function ($row) {
                if ($row->is_gradient) {
                    return '
                        <div style="
                            width:40px;
                            height:20px;
                            border-radius:4px;
                            background: linear-gradient(90deg, '
                            . $row->color_start . ', ' . $row->color_end . ');
                        "></div>
                    ';
                }

                return $row->color_code
                    ? '<div style="
                        width:40px;
                        height:20px;
                        border-radius:4px;
                        background:' . $row->color_code . ';
                    "></div>'
                    : '-';
            })

            ->addColumn('action', function ($row) {
                return '
                    <div class="d-flex gap-1 justify-content-center">
                        <a href="' . route('events.edit', ['slug' => request()->route('slug', ['slug' => request()->route('slug')]), 'event' => $row->id]) . '"
                           class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>

                        <button class="btn btn-danger btn-sm deleteEventButton"
                            data-id="' . $row->id . '"
                            data-title="' . e($row->title) . '">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                ';
            })

            ->rawColumns(['image', 'color', 'action'])
            ->setRowId('id');
    }

    public function query(Events $model)
    {
        return $model->newQuery();
    }

    protected function tableId(): string
    {
        return 'events-table';
    }

    protected function ajaxRoute(): string
    {
        return route('events.index', ['slug' => request()->route('slug')]);
    }

    protected function columns(): array
    {
        return [
            Column::make('DT_RowIndex')
                ->title('#')
                ->orderable(false)
                ->searchable(false),

            Column::make('title')->title('Event'),

            Column::make('location')->title('Location'),

            Column::make('image')
                ->title('Image')
                ->orderable(false)
                ->searchable(false),

            Column::make('start_date')->title('Start Date'),

            Column::make('end_date')->title('End Date'),

            Column::computed('time')
                ->title('Time')
                ->orderable(false)
                ->searchable(false),

            Column::computed('color')
                ->title('Color')
                ->orderable(false)
                ->searchable(false),

            Column::computed('action')
                ->title('Action')
                ->orderable(false)
                ->searchable(false)
                ->exportable(false)
                ->printable(false),
        ];
    }
}