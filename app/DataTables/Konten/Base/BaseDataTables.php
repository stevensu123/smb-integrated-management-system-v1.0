<?php

namespace App\DataTables\Konten\Base;

use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;

abstract class BaseDataTables extends DataTable
{
    /**
     * HARUS diimplementasikan child
     */
    abstract protected function tableId(): string;
    abstract protected function ajaxRoute(): string;
    abstract protected function columns(): array;

    /**
     * HTML builder UNIVERSAL
     */
    public function html(): HtmlBuilder
    {
        $base64Image = base64_encode(
            file_get_contents(public_path('Admin_dashboard/img/lotus.png'))
        );

        return $this->builder()
            ->setTableId($this->tableId())
            ->columns($this->columns())
            ->ajax($this->ajaxRoute())
            ->dom(
                '<"row mb-3"' .
                    '<"col-sm-12 col-md-6"B>' .
                    '<"col-sm-12 col-md-6 text-end"f>' .
                '>' .
                '<"row"<"col-sm-12"tr>>' .
                '<"row mt-3"<"col-sm-12 text-end d-flex flex-column align-items-end"<"mb-2"i>p>>'
            )
            ->orderBy(1)
            ->parameters([
                'responsive' => true,
                'processing' => true,
                'serverSide' => true,
            ])
            ->language([
                'processing' => '
                    <div class="text-center">
                        <img src="data:image/jpeg;base64,' . $base64Image . '"
                             style="max-width:150px;background:white;">
                    </div>',
            ])
            ->buttons($this->buttons());
    }

    /**
     * Default buttons
     */
    protected function buttons(): array
    {
        return [
            Button::make('excel'),
            Button::make('csv'),
            Button::make('pdf'),
            Button::make('print'),
            Button::make('reload'),
        ];
    }
}
