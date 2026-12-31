<?php

namespace App\DataTables\Konten;


use App\DataTables\Konten\Base\BaseDataTables;
use Carbon\Carbon;
use App\Models\Banner;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;

class BannerDataTable extends BaseDataTables
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<Banner> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('created_at', function ($row) {
                return Carbon::parse($row->created_at)->format('d-m-Y'); // dd-mm-yyyy
            })
            ->editColumn('image', function ($row) {
                $status = $row->is_active ? 'Active' : 'Inactive';
                $updateBy = $row->update_by ?? '-';
                $imageUrl = $row->image ? asset('storage/' . $row->image) : asset('images/no-image.webp');

                return '
                        <button type="button" class="btn btn-sm btn-info w-100  view-banner-btn"
                            data-title="' . htmlspecialchars($row->title) . '"
                            data-order="' . ($row->order ?? '-') . '"
                            data-status="' . $status . '"
                            data-update-by="' . $updateBy . '"
                            data-image="' . $imageUrl . '">
                            View
                        </button>';
            })


            ->editColumn('is_active', function ($row) {
                return $row->is_active
                    ? '<span class="badge bg-success">Active</span>'
                    : '<span class="badge bg-danger">Inactive</span>';
            })

            ->addColumn('action', function ($row) {
                            return '
                <div class="d-flex gap-1 justify-content-center">

                    <!-- Tombol Edit Banner -->
                    <a href="' . route('banner.edit', ['slug' => request()->route('slug', ['slug' => request()->route('slug')]), 'banner' => $row->id]) . '"
                    class="btn btn-warning btn-sm"
                    title="Edit Banner">
                        <i class="bi bi-pencil"></i> Edit Banner
                    </a>

                    <!-- Tombol Delete Banner -->
                    <button class="btn btn-danger btn-sm deleteBannerButton"
                            data-id="' . $row->id . '"
                            data-title="' . e($row->title) . '"
                            title="Delete Banner">
                        <i class="bi bi-trash"></i> Delete Banner
                    </button>

                </div>
                ';
            })

            ->rawColumns(['image', 'is_active', 'action'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<Banner>
     */
    public function query(Banner $model): QueryBuilder
    {
        return $model->newQuery()
            ->orderBy('order');
    }

    /**
     * Optional method if you want to use the html builder.
     */
     /* ===== IMPLEMENT BASE ===== */

    protected function tableId(): string
    {
        return 'banner-table';
    }

    protected function ajaxRoute(): string
    {
        return route('banner.index', ['slug' => request()->route('slug')]);
    }

    /**
     * Get the dataTable columns definition.
     */
    public function Columns(): array
    {
        return [

            Column::make('id')->width(50),

            Column::make('title')->title('Title'),

            Column::make('image')->title('Image')->orderable(false)->searchable(false)->width(300),

            Column::make('order')->title('Order'),

            Column::make('is_active')->title('Status'),

            Column::make('created_at')->title('Created At'),
            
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
        return 'Banner_' . date('YmdHis');
    }
}
