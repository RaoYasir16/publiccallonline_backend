<?php

namespace App\DataTables\Partials;

use Yajra\DataTables\Html\Button;

final class TablePartials
{
    /**
     * Return the list of buttons
     *
     * @return array
     */
    public static function buttonsList(): array
    {
        return [
            Button::make('excel')->className('btn btn-primary mx-1')->text('<span class="fa fa-file-excel"></span>'),
            Button::make('pdf')->className('btn btn-primary mx-1')->text('<span class="fa fa-file-pdf"></span>'),
            Button::make('print')->className('btn btn-primary mx-1')->text('<span class="fa fa-print"></span>'),
            Button::make('reload')->className('btn btn-primary mx-1')->text('<span class="fa fa-refresh"></span>'),
        ];
    }

    public static function domStyle(): string
    {
        $tableClasses = 'd-flex justify-content-between align-items-center';
        return '<"' . $tableClasses . '"Bfl><t><"' . $tableClasses . '"ip>';
    }
}
