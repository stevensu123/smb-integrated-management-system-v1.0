<?php

namespace App\DataTables;

use App\Models\JadwalGuru;
use App\Models\JadwalSaya;
use App\Models\MateriAjar;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;

class JadwalSayaDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<JadwalSaya> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
      return (new EloquentDataTable($query))
        ->addIndexColumn()
        ->addColumn('tanggal', fn($row) => \Carbon\Carbon::parse($row->tanggal)->translatedFormat('d F Y'))
        ->addColumn('guru', fn($row) => $row->guru->nama ?? '-')
        ->addColumn('jam_mulai', fn($row) => $row->sesi->jam_mulai ?? '-')
        ->addColumn('jam_selesai', fn($row) => $row->sesi->jam_selesai ?? '-')
        ->addColumn('kelas', fn($row) => $row->kelas->nama_kelas ?? '-')
        ->addColumn('materi', fn($row) => $row->materiAjar->judul ?? '-')
        ->addColumn('mapel', fn($row) => $row->mapel->nama_mapel ?? '-')
        
        ->addColumn('aksi', function ($row) {
            $user = auth()->user();

            if ($user->hasRole('guru')) {
                // tombol hanya untuk guru di hari H
                if ($row->tanggal == now()->toDateString() && !$row->materiAjar()->exists()) {
                    return '<a href="' . route('jadwal.mulai', ['slug' => request()->route('slug', ['slug' => request()->route('slug')]), 'id' => $row->id]) . '" 
                        class="btn btn-sm btn-success">Mulai Mengajar</a>';
                }
                if ($row->materiAjar()->exists()) {
                    return '<span class="badge bg-success">Selesai</span>';
                }
            }

            if ($user->hasRole('superadmin')) {
                return '<a href="' . route('jadwal.detail', ['slug' => request()->route('slug', ['slug' => request()->route('slug')]), 'id' => $row->id]) . '" 
                    class="btn btn-sm btn-info">Lihat Detail</a>';
            }

            return '-';
        })
        ->rawColumns(['aksi']);
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<JadwalSaya>
     */
    public function query(JadwalGuru $model)
    {
        $user = auth()->user();

        // Jika role Guru, filter by guru_id
        if ($user->hasRole('guru')) {
            return $model->newQuery()
                ->with(['guru', 'kelas', 'mapel', 'sesi'])
                ->where('guru_id', $user->guru->id ?? 0)
                ->orderBy('tanggal')
                ->orderBy('sesi_id');
        }

        // Jika SuperAdmin, ambil semua jadwal
        if ($user->hasRole('superadmin')) {
            return $model->newQuery()
                ->with(['guru', 'kelas', 'mapel', 'sesi'])
                ->orderBy('tanggal')
                ->orderBy('sesi_id');
        }

        // Default (misal Admin / role lain) → bisa sesuaikan
        return $model->newQuery()->with(['guru', 'kelas', 'mapel', 'sesi']);
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        $base64Image = base64_encode(file_get_contents(public_path('Admin_dashboard/img/lotus.png')));
        return $this->builder()
            ->setTableId('jadwalsaya-table')
            ->columns($this->getColumns())
            ->ajax(route('jadwal-saya', ['slug' => request()->route('slug')])) // true memaksa HTTPS

            ->orderBy(1)
            ->selectStyleSingle()
            ->parameters(['responsive' => true,])
            ->language([
                'processing' => '
                    <div style="text-align: center;">
                        <img src="data:image/jpeg;base64,' . $base64Image . '"  style="max-width: 150px; margin-bottom: 10px; background-color:white;">
                    </div>',
            ]);
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
       return [
        Column::make('tanggal')->title('Tanggal'),
        Column::make('guru')->title('Guru'),
        Column::make('jam_mulai')->title('Jam Mulai'),
        Column::make('jam_selesai')->title('Jam Selesai'),
        Column::make('kelas')->title('Kelas'),
        Column::make('materi')->title('Materi'),
        Column::make('mapel')->title('Mapel'),
        Column::computed('aksi')
            ->title('Aksi')
            ->exportable(false)
            ->printable(false)
            ->width(150),
    ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'JadwalSaya_' . date('YmdHis');
    }
}
