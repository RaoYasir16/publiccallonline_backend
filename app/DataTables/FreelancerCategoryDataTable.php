<?php

namespace App\DataTables;

use App\DataTables\Partials\TablePartials;
use App\Models\FreelancerCategory;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class FreelancerCategoryDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->editColumn('created_at', fn ($query) => Carbon::parse($query->created_at)->format('Y-m-d H:i a'))
            ->editColumn('icon', fn ($query) => '<div class="avatar avatar-lg me-2"><img loading="lazy" src="' . $query->icon_url . '" alt="Avatar" class="rounded-circle"></div>')
            ->addColumn('action', 'admin.freelancer-categories.action')
            ->rawColumns(['action', 'icon'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(FreelancerCategory $model): QueryBuilder
    {
        return $model->newQuery()
            ->orderBy('created_at', 'DESC');
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('freelancer-categories-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom(TablePartials::domStyle())
            ->selectStyleSingle()
            ->buttons(TablePartials::buttonsList());
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::make('icon')->addClass('text-center d-flex justify-content-center'),
            Column::make('name'),
            Column::make('created_at'),
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(60)
                ->addClass('text-center'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'freelancer-categories_' . date('YmdHis');
    }
}
