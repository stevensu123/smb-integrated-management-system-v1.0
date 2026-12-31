<?php

namespace App\DataTables;

use App\Models\Guru;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;

class GuruDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<Guru> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()

        // 🟢 Kolom mapel
        ->editColumn('mapel', function ($row) {
            return $row->mapel->nama_mapel ?? '-';
        })

        // 🟢 Kolom wali kelas
        ->editColumn('wali_kelas', function ($row) {
            return $row->waliKelas->nama_kelas ?? '-';
        })

        // 🟡 Kolom status dengan dropdown jika Admin/SuperAdmin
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

            if (Auth::user()->hasRole(['Admin', 'SuperAdmin'])) {
                return '
                <div class="dropdown">
                    <a style="text-decoration: none; font-size: 0.8rem !important;" class="badge bg-' . $badgeClass . ' dropdown-toggle text-white" href="#" role="button"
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

            return '<span class="badge bg-' . $badgeClass . '">' . $label . '</span>';
        })

        // 🔴 Aksi tombol edit/show/delete
        ->addColumn('action', function ($row) {
            $editUrl = route('guru.edit', ['slug' => request()->route('slug', ['slug' => request()->route('slug')]), 'guru' => $row->id]);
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

        ->rawColumns(['status', 'action'])
        ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<Guru>
     */
    public function query(Guru $model): QueryBuilder
    {
         return $model->newQuery()->with(['mapel', 'waliKelas'])->where('verifikasi_status', 'approved');
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        $base64Image = base64_encode(file_get_contents(public_path('Admin_dashboard/img/lotus.png')));
        return $this->builder()
            ->setTableId('guru-table')
            ->columns($this->getColumns())
            ->ajax(route('guru.index', ['slug' => request()->route('slug')])) // true memaksa HTTPS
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
            Column::computed('DT_RowIndex')->title('No')->searchable(false)->orderable(false),
            Column::make('nis'),
        Column::make('nama'),
        Column::make('alamat'),
        Column::make('nohp'),
        Column::computed('mapel')->title('Mapel'),
        Column::computed('wali_kelas')->title('Wali Kelas'),
        Column::make('pendidikan_terakhir')->title('Pendidikan'),
        Column::computed('status')->title('Status'),
        Column::computed('action')->title('Aksi')->exportable(false)->printable(false)->width(300)->addClass('text-center'),
    ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Guru_' . date('YmdHis');
    }
}
