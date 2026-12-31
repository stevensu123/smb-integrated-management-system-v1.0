<?php

namespace App\DataTables;

use App\Models\MateriAjar;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class MateriAjarDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<MateriAjar> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            // supaya tombol/link tidak di-escape
            ->addIndexColumn()
            ->addColumn('guru', function ($row) {
                return $row->jadwal && $row->jadwal->guru
                    ? $row->jadwal->guru->nama
                    : '-';
            })
            ->addColumn('mapel', function ($row) {
                return $row->jadwal && $row->jadwal->guru && $row->jadwal->guru->mapel
                    ? $row->jadwal->guru->mapel->nama_mapel
                    : '-';
            })
            ->addColumn('materi_file', function ($row) {
                return $row->materi
                    ? '<a href="' . asset('storage/' . $row->materi->file_path) . '" target="_blank">' . e($row->materi->judul) . '</a>'
                    : '-';
            })
            ->addColumn('action', function ($row) {
                $editUrl = route('materi_ajars.edit', ['slug' => request()->route('slug', ['slug' => request()->route('slug')]), 'jurnal_mengajar' => $row->id]);
                $deleteForm = '
                <form action="' . route('materi_ajars.destroy', ['slug' => request()->route('slug', ['slug' => request()->route('slug')]), 'jurnal_mengajar' => $row->id]) . '" method="POST" style="display:inline;">
                    ' . csrf_field() . method_field('DELETE') . '
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm(\'Hapus data?\')">Hapus</button>
                </form>
            ';
                return '<a href="' . $editUrl . '" class="btn btn-warning btn-sm">Edit</a> ' . $deleteForm;
            })
            ->rawColumns(['materi_file', 'action'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<MateriAjar>
     */
    public function query(MateriAjar $model): QueryBuilder
    {
        return $model->newQuery()->with(['jadwal', 'materi']);
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        $base64Image = base64_encode(file_get_contents(public_path('Admin_dashboard/img/lotus.png')));
        return $this->builder()
            ->setTableId('materi-ajar-table')
            ->columns($this->getColumns())
            ->ajax(route('jurnal-mengajar.index', ['slug' => request()->route('slug')])) // true memaksa HTTPS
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
                ->width(50)
                ->addClass('text-center text-nowrap'),

            // Kolom sesuai field di migration
            Column::make('tanggal')->title('Tanggal'),
            Column::make('judul_materi')->title('Judul Materi'),
            Column::make('rangkuman')->title('Rangkuman'),

            // Kolom tambahan dari relasi (tidak ada di tabel materi_ajars langsung)
            Column::make('guru')->title('Guru'),
            Column::make('mapel')->title('Mata Pelajaran'),

            // File materi (join dari tabel materis)
            Column::make('file_materi')->title('File Materi')
                ->exportable(false)
                ->printable(false),

            Column::make('created_at')->title('Dibuat'),
            Column::make('updated_at')->title('Diupdate'),

            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(80)
                ->addClass('text-center'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'MateriAjar_' . date('YmdHis');
    }
}
