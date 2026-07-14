<?php

namespace Webkul\Admin\DataGrids\Invoice;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Webkul\Contact\Repositories\PersonRepository;
use Webkul\DataGrid\DataGrid;
use Webkul\User\Repositories\UserRepository;

class InvoiceDataGrid extends DataGrid
{
    public function prepareQueryBuilder(): Builder
    {
        $queryBuilder = DB::table('invoices')
            ->addSelect(
                'invoices.id',
                'invoices.invoice_number',
                'invoices.status',
                'invoices.sub_total',
                'invoices.discount_amount',
                'invoices.tax_amount',
                'invoices.grand_total',
                'invoices.due_date',
                'invoices.created_at',
                'users.id as user_id',
                'users.name as sales_person',
                'persons.id as person_id',
                'persons.name as person_name'
            )
            ->leftJoin('users', 'invoices.user_id', '=', 'users.id')
            ->leftJoin('persons', 'invoices.person_id', '=', 'persons.id');

        $this->addFilter('id', 'invoices.id');
        $this->addFilter('user', 'invoices.user_id');
        $this->addFilter('sales_person', 'users.name');
        $this->addFilter('person_name', 'persons.name');
        $this->addFilter('status', 'invoices.status');
        $this->addFilter('due_date', 'invoices.due_date');
        $this->addFilter('created_at', 'invoices.created_at');

        return $queryBuilder;
    }

    public function prepareColumns(): void
    {
        $this->addColumn([
            'index'      => 'invoice_number',
            'label'      => trans('admin::app.invoices.index.datagrid.invoice-number'),
            'type'       => 'string',
            'searchable' => true,
            'sortable'   => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index'      => 'person_name',
            'label'      => trans('admin::app.invoices.index.datagrid.person'),
            'type'       => 'string',
            'sortable'   => true,
            'searchable' => true,
            'filterable' => true,
            'filterable_type' => 'searchable_dropdown',
            'filterable_options' => [
                'repository' => PersonRepository::class,
                'column' => [
                    'label' => 'name',
                    'value' => 'name',
                ],
            ],
            'closure' => fn ($row) => $row->person_name,
        ]);

        $this->addColumn([
            'index'      => 'sales_person',
            'label'      => trans('admin::app.invoices.index.datagrid.sales-person'),
            'type'       => 'string',
            'sortable'   => true,
            'searchable' => true,
            'filterable' => true,
            'filterable_type' => 'searchable_dropdown',
            'filterable_options' => [
                'repository' => UserRepository::class,
                'column' => [
                    'label' => 'name',
                    'value' => 'name',
                ],
            ],
        ]);

        $this->addColumn([
            'index'    => 'status',
            'label'    => trans('admin::app.invoices.index.datagrid.status'),
            'type'     => 'string',
            'sortable' => true,
            'filterable' => true,
            'closure'  => fn ($row) => view('admin::invoices.status-badge', ['status' => $row->status])->render(),
        ]);

        $this->addColumn([
            'index'      => 'sub_total',
            'label'      => trans('admin::app.invoices.index.datagrid.subtotal'),
            'type'       => 'string',
            'sortable'   => true,
            'filterable' => true,
            'closure'    => fn ($row) => core()->formatBasePrice($row->sub_total, 2),
        ]);

        $this->addColumn([
            'index'      => 'grand_total',
            'label'      => trans('admin::app.invoices.index.datagrid.grand-total'),
            'type'       => 'string',
            'sortable'   => true,
            'filterable' => true,
            'closure'    => fn ($row) => core()->formatBasePrice($row->grand_total, 2),
        ]);

        $this->addColumn([
            'index'      => 'due_date',
            'label'      => trans('admin::app.invoices.index.datagrid.due-date'),
            'type'       => 'date',
            'sortable'   => true,
            'filterable' => true,
            'closure'    => fn ($row) => $row->due_date ? core()->formatDate($row->due_date, 'd M Y') : '-',
        ]);

        $this->addColumn([
            'index'      => 'created_at',
            'label'      => trans('admin::app.invoices.index.datagrid.created-at'),
            'type'       => 'date',
            'sortable'   => true,
            'filterable' => true,
            'closure'    => fn ($row) => core()->formatDate($row->created_at),
        ]);
    }

    public function prepareActions(): void
    {
        if (bouncer()->hasPermission('invoices.edit')) {
            $this->addAction([
                'index'  => 'edit',
                'icon'   => 'icon-edit',
                'title'  => trans('admin::app.invoices.index.datagrid.edit'),
                'method' => 'GET',
                'url'    => fn ($row) => route('admin.invoices.edit', $row->id),
            ]);
        }

        if (bouncer()->hasPermission('invoices.print')) {
            $this->addAction([
                'index'  => 'print',
                'icon'   => 'icon-print',
                'title'  => trans('admin::app.invoices.index.datagrid.print'),
                'method' => 'GET',
                'url'    => fn ($row) => route('admin.invoices.print', $row->id),
            ]);
        }

        if (bouncer()->hasPermission('invoices.delete')) {
            $this->addAction([
                'index'  => 'delete',
                'icon'   => 'icon-delete',
                'title'  => trans('admin::app.invoices.index.datagrid.delete'),
                'method' => 'DELETE',
                'url'    => fn ($row) => route('admin.invoices.delete', $row->id),
            ]);
        }
    }

    public function prepareMassActions(): void
    {
        $this->addMassAction([
            'icon'   => 'icon-delete',
            'title'  => trans('admin::app.invoices.index.datagrid.delete'),
            'method' => 'POST',
            'url'    => route('admin.invoices.mass_delete'),
        ]);
    }
}
