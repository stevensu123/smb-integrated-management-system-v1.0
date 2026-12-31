<?php

namespace App\DataTables;

use App\Models\Siswa;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;

class SiswaDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<Siswa> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $data = $query->get(); // Ambil data dari query
        Log::info('Data yang dikirim:', $data->toArray());
        return (new EloquentDataTable($query))
            ->addIndexColumn() // Menambahkan nomor urut otomatis
            ->editColumn('kelas', function ($row) {
                return $row->class->nama_kelas ?? '-'; // Ganti 'nama_kelas' dengan nama kolom kelas di tabel relasi
            })
            ->addColumn('status', function ($row) {
                $status = strtolower($row->aktivasi_status);
                $statusMap = [
                    'active'     => ['label' => 'Aktif', 'badge' => 'success'],
                    'pending'    => ['label' => 'Menunggu', 'badge' => 'warning'],
                    'in_active'  => ['label' => 'Non Aktif', 'badge' => 'danger'],
                    'cuti'       => ['label' => 'Cuti', 'badge' => 'secondary'],
                ];

                $label = $statusMap[$status]['label'] ?? ucfirst($status);
                $badgeClass = $statusMap[$status]['badge'] ?? 'secondary';

                // Cek role user
                if (Auth::user()->hasRole(['Admin', 'SuperAdmin'])) {
                    // Dropdown HTML
                    return '
            <div class="dropdown">
                <a style="text-decoration: none;  font-size: 0.8rem !important;"class="badge bg-' . $badgeClass . ' dropdown-toggle text-white" href="#" role="button"
                    id="dropdownStatus' . $row->id . '" data-bs-toggle="dropdown" aria-expanded="false">
                    ' . $label . ' 
                </a>
                <ul class="dropdown-menu" aria-labelledby="dropdownStatus' . $row->id . '">
                    <li><a class="dropdown-item change-status" data-id="' . $row->id . '" data-status="active">Aktif</a></li>
                    <li><a class="dropdown-item change-status" data-id="' . $row->id . '" data-status="in_active">Non Aktif</a></li>
                    <li><a class="dropdown-item change-status" data-id="' . $row->id . '" data-status="cuti">Cuti</a></li>
                </ul>
            </div>';
                }

                // Non admin lihat saja badge
                return '<span class="badge bg-' . $badgeClass . '">' . $label . '</span>';
            })

            ->addColumn('action', function ($row) {
                $editUrl = route('students.edit', [
                    'slug' => request()->route('slug'),
                    'student' => $row->id,
                ]);
                return '
                <a href="' . $editUrl . '" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil-square"></i> Edit
                </a>
                 <button class="btn btn-info btn-sm showButton" data-id="' . $row->id . '">
                    <i class="bi bi-eye"></i> Show
                </button>
                <button class="btn btn-danger btn-sm deleteButton" data-name="' . $row->nama . '" data-id="' . $row->id . '">
                    <i class="bi bi-trash"></i> Delete
                </button>
            ';
            })
            ->rawColumns(['action', 'status']) // Kolom action mengandung HTML
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<Siswa>
     */
    public function query(Siswa $model): QueryBuilder
    {

        $query = $model->newQuery()->select(['id', 'nis', 'nama', 'aktivasi_status', 'kelas_id', 'alamat', 'umur', 'sekolah'])
        ->with('class')
         ->where('verifikasi_status', 'approved');
        Log::info('Query Results:', $query->get()->toArray());
        if ($status = request('status')) {
            $query->where('aktivasi_status', $status);
        }
   
        return $query;
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        $base64Image = base64_encode(file_get_contents(public_path('Admin_dashboard/img/lotus.png')));
        return $this->builder()
            ->setTableId('siswa-table')
            ->columns($this->getColumns())
            ->ajax(route('students.index', [
                'slug' => request()->route('slug'),
            ]))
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
            Column::computed('DT_RowIndex')->title('No')->searchable(false)->orderable(false), // Kolom nomor
            Column::make('nis')->title('NIS'),
            Column::make('nama')->title('Nama'),
            Column::make('sekolah')->title('Sekolah'),
            Column::computed('kelas')->title('Kelas'),
            Column::make('alamat')->title('Alamat'),
            Column::make('umur')->title('Umur'),
            Column::make('status')->title('Status'),
            Column::computed('action')->title('Aksi')->exportable(false)
                ->printable(false)
                ->addClass('text-center'), // Kolom aksi
        ];
    }


    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Siswa_' . date('YmdHis');
    }
}
