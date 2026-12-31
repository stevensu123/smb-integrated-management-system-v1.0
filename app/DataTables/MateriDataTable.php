<?php

namespace App\DataTables;

use App\Models\Materi;
use App\Models\Materis;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;

class MateriDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<Materi> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {

        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->addColumn('file_link', function ($row) {
                return '
                <a href="' . asset('storage/' . $row->file_path) . '" target="_blank" class="btn btn-sm btn-info" style="min-width: 60px;">
                    <i class="bi bi-eye"></i> Lihat
                </a>';
            })
            ->addColumn('nama_mapel', function ($row) {
                return $row->mapel ? $row->mapel->nama_mapel : '-';
            })
            ->addColumn('action', function ($row) {
                $editUrl = route('materi.edit', ['slug' => request()->route('slug', ['slug' => request()->route('slug')]), 'materi' => $row->id]);
                return ' <a href="' . $editUrl . '" 
                    class="btn btn-sm btn-warning mb-1 "
                    data-judul="' . $row->judul . '" >
                    Edit
                    </a>
                     <button class="btn btn-danger btn-sm deleteButton" data-name="' . $row->judul . '"  data-id="' . $row->id . '"   data-file="' . e(basename($row->file_path)) . '">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                    ';
            })
            ->rawColumns(['file_link', 'action'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<Materi>
     */
    public function query(Materis $model): QueryBuilder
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
            ->setTableId('materi-table')
            ->columns($this->getColumns())
            ->ajax(route('materi.index', ['slug' => request()->route('slug')])) // true memaksa HTTPS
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
                ->addClass('text-center text-nowrap'),
            Column::make('id')->title('ID'),
            Column::make('judul')->title('Judul Materi'),
            Column::make('deskripsi')->title('Deskripsi'),
            Column::make('nama_mapel')->title('Mapel'),
            Column::computed('file_link')->title('File'),
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(300)
                ->addClass('text-center'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Materi_' . date('YmdHis');
    }
}
