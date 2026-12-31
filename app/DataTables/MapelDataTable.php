<?php

namespace App\DataTables;

use App\Models\Mapel;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;

class MapelDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<Mapel> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
       
        return (new EloquentDataTable($query))
            ->addIndexColumn() // Menambahkan nomor urut otomatis

            ->addColumn('status', function ($row) {
               
                return $row->status == 'active' 
                    ? '<span class="badge bg-success">Active</span>'
                    : '<span class="badge bg-danger">Non-Active</span>';
            })
            ->addColumn('action', function ($row) {
                $editUrl = route('mapel.edit', ['slug' => request()->route('slug', ['slug' => request()->route('slug')]), 'mapel' => $row->id]); // Ganti 'kelas.edit' sesuai dengan nama route Anda
                return '
                <div class="d-inline-flex gap-1">
                                    <button 
                        class="btn btn-warning btn-sm editButton" 
                        data-id="'.$row->id.'"
                        data-nama_mapel="'.$row->nama_mapel.'"
                        data-status="'.$row->status.'"
                        data-bs-toggle="modal"
                        data-bs-target="#editModal"
                    >
                        <i class="bi bi-pencil-square"></i> Edit
                    </button>
                    <button class="btn btn-danger btn-sm deleteButton" data-name="' . $row->nama_mapel . '" data-id="' . $row->id . '">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </div>
                ';
            })
            ->rawColumns(['action', 'status']) // Kolom action mengandung HTML
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<Mapel>
     */
    public function query(Mapel $model): QueryBuilder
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
            ->setTableId('mapel-table')
            ->columns($this->getColumns())
            ->ajax(route('mapel.index', ['slug' => request()->route('slug')])) // true memaksa HTTPS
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
     
            Column::computed('DT_RowIndex')->title('No')
                ->searchable(false)
                ->orderable(false)
                ->width(50) // Lebar kecil, bisa disesuaikan
                ->addClass('text-center text-nowrap'), // Kolom nomor
            Column::make('nama_mapel')->title('Nama_mapel'),
            Column::make('status')->title('Status'),
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(500)
                ->addClass('text-center'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Mapel_' . date('YmdHis');
    }
}
