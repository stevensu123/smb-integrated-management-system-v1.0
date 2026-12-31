<?php

namespace App\DataTables\Konten;

use App\DataTables\Konten\Base\BaseDataTables;
use App\Models\Galleries;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;

class GalleriesDataTable extends BaseDataTables
{
    public function dataTable($query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
              ->editColumn('image', function ($row) {
                $status = $row->is_active ? 'Active' : 'Inactive';
                $imageUrl = $row->image
                    ? asset('storage/' . $row->image)
                    : asset('images/no-image.webp');

                return '
                    <button type="button"
                        class="btn btn-sm btn-info w-100 view-gallery-btn"
                        data-link="' . ($row->link ?? '') . '"
                        data-status="' . $status . '"
                        data-color-type="' . $row->color_type . '"
                        data-single-color="' . ($row->single_color ?? '') . '"
                        data-gradient-from="' . ($row->gradient_from ?? '') . '"
                        data-gradient-to="' . ($row->gradient_to ?? '') . '"
                        data-animation-delay="' . ($row->animation_delay ?? '') . '"
                        data-image="' . $imageUrl . '">
                        View
                    </button>
                ';
            })

            ->addColumn('color', function ($row) {
                if ($row->color_type === 'gradient') {
                    return '<div style="
                        width:40px;
                        height:20px;
                        border-radius:4px;
                        background: linear-gradient(90deg, ' 
                        . $row->gradient_from . ', ' . $row->gradient_to . ');
                    "></div>';
                }

                return $row->single_color
                    ? '<div style="
                        width:40px;
                        height:20px;
                        border-radius:4px;
                        background:' . $row->single_color . ';
                    "></div>'
                    : '-';
            })

            ->addColumn('action', function ($row) {
                return '
                    <div class="d-flex gap-1 justify-content-center">
                        <a href="' . route('galleries.edit', ['slug' => request()->route('slug', ['slug' => request()->route('slug')]), 'gallery' => $row->id]) . '"
                           class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>

                        <button class="btn btn-danger btn-sm deleteGalleryButton"
                            data-id="' . $row->id . '"
                            data-link="' . ($row->link ?? '') . '">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                ';
            })

            ->rawColumns(['image', 'color', 'action'])
              ->setRowId('id');
    }

    public function query(Galleries $model)
    {
        return $model->newQuery();
    }

    protected function tableId(): string
    {
        return 'galleries-table';
    }

    protected function ajaxRoute(): string
    {
        return route('galleries.index', ['slug' => request()->route('slug')]);
    }

    protected function columns(): array
    {
        return [
              Column::make('DT_RowIndex')
                ->title('#')
                ->orderable(false)
                ->searchable(false),

                  Column::make('image')
                ->title('Image')
                ->orderable(false)
                ->searchable(false),


            Column::make('link')->title('Link'),

          
            Column::computed('color')
                ->title('Color')
                ->orderable(false)
                ->searchable(false),

            Column::make('animation_delay')->title('Animation Delay'),

            Column::make('is_active')->title('Status')
                ->render('function(){return this.is_active ? "Active" : "Inactive";}'),

            Column::computed('action')
                ->title('Action')
                ->orderable(false)
                ->searchable(false)
                ->exportable(false)
                ->printable(false),
        ];
    }
}