<?php

namespace App\DataTables;

use Carbon\Carbon;
use App\Models\Sesi;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;

class SesiDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<Sesi> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('action', function ($row) {
                $editUrl = route('sesi.edit', ['slug' => request()->route('slug', ['slug' => request()->route('slug')]), 'sesi' => $row->id]); // Ganti 'kelas.edit' sesuai dengan nama route Anda
                return '
                <div class="d-inline-flex gap-1">
                                   <button 
            class="btn btn-warning btn-sm editButton" 
            data-id="' . $row->id . '"
            data-nama="' . $row->nama . '"
            data-jam_mulai="' . $row->jam_mulai . '"
            data-jam_selesai="' . $row->jam_selesai . '"
            data-bs-toggle="modal"
            data-bs-target="#editModal"
        >
            <i class="bi bi-pencil-square"></i> Edit
        </button>
                    <button class="btn btn-danger btn-sm deleteButton" data-nama="' . $row->nama . '" data-id="' . $row->id . '">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </div>
                ';
            })
            ->editColumn('created_at', function ($row) {
                return Carbon::parse($row->created_at)->format('d-m-Y H:i');
            })
            ->editColumn('updated_at', function ($row) {
                return Carbon::parse($row->updated_at)->format('d-m-Y H:i');
            })
            ->editColumn('nama', function ($row) {
                return str_replace('_', ' ', $row->nama);
            })
            ->rawColumns(['action', 'status']) // Kolom action mengandung HTML
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<Sesi>
     */
    public function query(Sesi $model): QueryBuilder
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        $base64Image = base64_encode(file_get_contents(public_path('Admin_dashboard/img/lotus.png')));
        return $this->builder()
            ->setTableId('sesi-table')
            ->columns($this->getColumns())
            ->ajax(route('sesi.index', ['slug' => request()->route('slug')])) // true memaksa HTTPS
            ->dom('<"row mb-3"<"col-sm-12 col-md-6"B><"col-sm-12 col-md-6 text-end"f>>' .
                '<"row"<"col-sm-12"tr>>' .
                '<"row mt-3"<"col-sm-12 text-end d-flex flex-column align-items-end"<"mb-2"i>p>>')
            ->orderBy(1)
            ->selectStyleSingle()
            ->parameters(['responsive' => true,])
            ->language([
                'processing' => '
                    <div style="text-align: center;">
                        <img src="data:image/jpeg;base64,' . $base64Image . '"  style="max-width: 150px; margin-bottom: 10px; background-color:white;">
                    </div>',
            ])
            ->buttons([
                Button::make('excel'),
                Button::make('csv'),
                Button::make('pdf'),
                Button::make('print'),
                Button::make('reset'),
                Button::make('reload'),

            ]);
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [


            Column::make('id'),
            Column::make('nama')
                ->title('Nama'),

            Column::make('jam_mulai')
                ->title('Jam Mulai'),

            Column::make('jam_selesai')
                ->title('Jam Selesai'),

            Column::make('created_at')
                ->title('Dibuat Pada'),

            Column::make('updated_at')
                ->title('Diubah Pada'),
            Column::computed('action')
                ->exportable(false)
                ->printable(false)

                ->addClass('text-center'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Sesi_' . date('YmdHis');
    }
}
