<?php

namespace App\DataTables;

use App\Models\ApprovalGuru;
use App\Models\Guru;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;

class ApprovalGuruDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<ApprovalGuru> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
              $data = $query->get();
    Log::info('Data yang dikirim:', $data->toArray());

    return (new EloquentDataTable($query))
        ->addIndexColumn()
        ->editColumn('verifikasi_status', function ($row) { // <-- ganti dari addColumn
            $badge = [
                'pending' => 'warning',
                'approved' => 'success',
                'rejected' => 'danger',
            ];
            return '<span class="badge bg-' . ($badge[$row->verifikasi_status] ?? 'secondary') . '">' . ucfirst($row->verifikasi_status) . '</span>';
        })
        ->addColumn('action', function ($row) {
            return '
                <button class="btn btn-success btn-sm approveBtn" data-id="' . $row->id . '">Approve</button>
                <button class="btn btn-danger btn-sm rejectBtn" data-id="' . $row->id . '">Reject</button>
            ';
        })
        ->rawColumns(['action', 'verifikasi_status'])
        ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<ApprovalGuru>
     */
    public function query(Guru $model): QueryBuilder
    {
            return $model->newQuery()
            ->select(['id', 'nama', 'nis', 'pendidikan_terakhir', 'verifikasi_status'])
            ->where('verifikasi_status', 'pending');

         
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        $base64Image = base64_encode(file_get_contents(public_path('Admin_dashboard/img/lotus.png')));
        return $this->builder()
            ->setTableId('approval-guru-table')
            ->columns($this->getColumns())
            ->ajax(route('guru.approval', ['slug' => request()->route('slug')]))
        ->dom('<"row mb-3"<"col-sm-12 col-md-6 custom-buttons"><"col-sm-12 col-md-6 text-end"f>>' .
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
           
    
    Column::make('id')->title('No'), // bisa diubah ke nomor urut via index jika perlu
    Column::make('nis'),
    Column::make('nama'),
    Column::make('pendidikan_terakhir'),
    Column::make('verifikasi_status'),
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
        return 'ApprovalGuru_' . date('YmdHis');
    }
}
