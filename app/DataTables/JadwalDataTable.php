<?php

namespace App\DataTables;

use Carbon\Carbon;
use App\Models\JadwalGuru;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;

class JadwalDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<JadwalGuru> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))

         ->filter(function (Builder $query) {
            if ($keyword = request('search')['value']) {
                $query->whereHas('guru', function ($q) use ($keyword) {
                    $q->where('nama', 'like', "%{$keyword}%");
                })
                ->orWhereHas('kelas', function ($q) use ($keyword) {
                    $q->where('nama_kelas', 'like', "%{$keyword}%");
                })
                ->orWhereHas('mapel', function ($q) use ($keyword) {
                    $q->where('nama_mapel', 'like', "%{$keyword}%");
                })
                ->orWhereHas('materi', function ($q) use ($keyword) {
                    $q->where('judul', 'like', "%{$keyword}%");
                })
                ->orWhere('minggu_ke', 'like', "%{$keyword}%")
                ->orWhere('tanggal', 'like', "%{$keyword}%");
            }
        })

            ->addIndexColumn()

            ->editColumn('guru', fn($row) => $row->guru->nama ?? '-')
            ->filterColumn('guru', function (Builder $query, $keyword) {
                $query->whereHas('guru', function ($q) use ($keyword) {
                    $q->where('nama', 'like', "%{$keyword}%");
                });
            })

            ->editColumn('kelas', fn($row) => $row->kelas->nama_kelas ?? '-')
            ->filterColumn('kelas', function (Builder $query, $keyword) {
                $query->whereHas('kelas', function ($q) use ($keyword) {
                    $q->where('nama_kelas', 'like', "%{$keyword}%");
                });
            })

            ->editColumn('mapel', fn($row) => $row->mapel->nama_mapel ?? '-')
            ->filterColumn('mapel', function (Builder $query, $keyword) {
                $query->whereHas('mapel', function ($q) use ($keyword) {
                    $q->where('nama_mapel', 'like', "%{$keyword}%");
                });
            })

            ->editColumn('materi', fn($row) => $row->materi->judul ?? '-')
            ->filterColumn('materi', function (Builder $query, $keyword) {
                $query->whereHas('materi', function ($q) use ($keyword) {
                    $q->where('judul', 'like', "%{$keyword}%");
                });
            })

            ->editColumn('sesi', function ($row) {
                return $row->sesi ? ucwords(str_replace('_', ' ', $row->sesi->nama)) : '-';
            })
            ->filterColumn('sesi', function (Builder $query, $keyword) {
                $query->whereHas('sesi', function ($q) use ($keyword) {
                    $q->where('nama', 'like', "%{$keyword}%");
                });
            })

            ->addColumn(
                'tanggal',
                fn($row) =>
                $row->tanggal
                    ? Carbon::parse($row->tanggal)->translatedFormat('d F Y')
                    : '-'
            )
            ->filterColumn('tanggal', function (Builder $query, $keyword) {
                $query->where('tanggal', 'like', "%{$keyword}%");
            })


            ->addColumn('siswa', function ($row) {
                $count = $row->siswa->count();
                return '<span class="badge bg-primary">' . $count . ' Siswa</span>';
            })
            ->addColumn('action', function ($row) {
                $url = route('jadwal.assignsiswa', ['slug' => request()->route('slug', ['slug' => request()->route('slug')]), 'id' => $row->id]);
                $editUrl = route('jadwal.edit', ['slug' => request()->route('slug', ['slug' => request()->route('slug')]), 'jadwal' => $row->id]);

                return '
                    <a href="' . $url . '" class="btn btn-sm btn-success">
                        Assign Siswa
                    </a>
                    <a href="' . $editUrl . '" 
                    class="btn btn-sm btn-warning mb-1 editButton"
                    data-guru="' . $row->guru->nama . '"
                    data-kelas="' . $row->kelas->nama_kelas . '"
                    data-mapel="' . $row->mapel->nama_mapel . '">
                    Edit
                    </a>
               <button class="btn btn-info btn-sm showJadwalBtn" data-id="' . $row->id . '">Detail</button>
                    <button class="btn btn-danger btn-sm deleteButton mb-1"
                            data-id="' . $row->id . '"
                            data-guru="' . $row->guru->nama . '"
                            data-kelas="' . $row->kelas->nama_kelas . '"
                            data-mapel="' . $row->mapel->nama_mapel . '">
                            <i class="bi bi-trash"></i> Delete
                    </button>

                    ';
            })
            ->rawColumns(['siswa', 'action']);
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<JadwalGuru>
     */
    public function query(JadwalGuru $model): QueryBuilder
    {
         return $model->newQuery()->with([
        'guru' => function ($q) {
            $q->where('aktivasi_status', 'active');
        },
        'kelas' => function ($q) {
            $q->where('active', true);
        },
        'mapel' => function ($q) {
            $q->where('status', 'active');
        },
        'sesi' => function ($q) {
            $q->where('active', true);
        },
        'siswa' => function ($q) {
            $q->where('aktivasi_status', 'active');
        },
        'materi' => function ($q) {
            $q->where('active', true);
        },
    ]);
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        $base64Image = base64_encode(file_get_contents(public_path('Admin_dashboard/img/lotus.png')));
        return $this->builder()
            ->setTableId('jadwal-guru-table')
            ->columns($this->getColumns())
            ->ajax(route('jadwal.index', ['slug' => request()->route('slug')])) // true memaksa HTTPS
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
            Column::computed('DT_RowIndex')->title('No')->orderable(false),
            Column::computed('guru')->title('Guru'),
            Column::computed('materi')->title('Materi'),
            Column::computed('kelas')->title('Kelas'),
            Column::computed('mapel')->title('Mapel'),
            Column::computed('tanggal')->title('Tanggal'),
            Column::make('minggu_ke')->title('Minggu Ke'),
            Column::computed('sesi')->title('Sesi'),
            Column::computed('siswa')->title('Siswa'),
            Column::computed('action')->title('Aksi')->exportable(false)->printable(false)->width(300)->addClass('text-center'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'JadwalGuru_' . date('YmdHis');
    }
}
