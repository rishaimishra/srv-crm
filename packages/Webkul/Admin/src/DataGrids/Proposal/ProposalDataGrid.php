<?php

namespace Webkul\Admin\DataGrids\Proposal;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Webkul\DataGrid\DataGrid;

class ProposalDataGrid extends DataGrid
{
    public function prepareQueryBuilder(): Builder
    {
        $queryBuilder = DB::table('proposals')
            ->addSelect(
                'proposals.id',
                'proposals.subject',
                'proposals.status',
                'proposals.total_amount',
                'proposals.expired_at',
                'proposals.created_at',
                'users.id as user_id',
                'users.name as sales_person',
                'persons.id as person_id',
                'persons.name as person_name'
            )
            ->leftJoin('users', 'proposals.user_id', '=', 'users.id')
            ->leftJoin('persons', 'proposals.person_id', '=', 'persons.id');

        $this->addFilter('id', 'proposals.id');
        $this->addFilter('user', 'proposals.user_id');
        $this->addFilter('sales_person', 'users.name');
        $this->addFilter('person_name', 'persons.name');
        $this->addFilter('status', 'proposals.status');
        $this->addFilter('expired_at', 'proposals.expired_at');
        $this->addFilter('created_at', 'proposals.created_at');

        return $queryBuilder;
    }

    public function prepareColumns(): void
    {
        $this->addColumn([
            'index'      => 'id',
            'label'      => trans('admin::app.proposals.index.datagrid.id'),
            'type'       => 'integer',
            'sortable'   => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index'      => 'subject',
            'label'      => trans('admin::app.proposals.index.datagrid.subject'),
            'type'       => 'string',
            'sortable'   => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index'      => 'person_name',
            'label'      => trans('admin::app.proposals.index.datagrid.person'),
            'type'       => 'string',
            'sortable'   => true,
            'filterable' => true,
            'searchable' => true,
        ]);

        $this->addColumn([
            'index'      => 'sales_person',
            'label'      => trans('admin::app.proposals.index.datagrid.sales-person'),
            'type'       => 'string',
            'sortable'   => true,
            'filterable' => true,
            'searchable' => true,
        ]);

        $this->addColumn([
            'index'      => 'status',
            'label'      => trans('admin::app.proposals.index.datagrid.status'),
            'type'       => 'string',
            'sortable'   => true,
            'filterable' => true,
            'closure'    => fn ($row) => view('admin::proposals.status-badge', ['status' => $row->status])->render(),
        ]);

        $this->addColumn([
            'index'      => 'total_amount',
            'label'      => trans('admin::app.proposals.index.datagrid.total-amount'),
            'type'       => 'string',
            'sortable'   => true,
            'filterable' => true,
            'closure'    => fn ($row) => core()->formatBasePrice($row->total_amount, true),
        ]);

        $this->addColumn([
            'index'      => 'expired_at',
            'label'      => trans('admin::app.proposals.index.datagrid.expired-at'),
            'type'       => 'date',
            'sortable'   => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index'      => 'created_at',
            'label'      => trans('admin::app.proposals.index.datagrid.created-at'),
            'type'       => 'date',
            'sortable'   => true,
            'filterable' => true,
        ]);
    }

    public function prepareActions(): void
    {
        if (bouncer()->hasPermission('proposals.edit')) {
            $this->addAction([
                'index'  => 'edit',
                'icon'   => 'icon-edit',
                'title'  => trans('admin::app.proposals.index.datagrid.edit'),
                'method' => 'GET',
                'url'    => fn ($row) => route('admin.proposals.edit', $row->id),
            ]);
        }

        if (bouncer()->hasPermission('proposals.view')) {
            $this->addAction([
                'index'  => 'view',
                'icon'   => 'icon-view',
                'title'  => trans('admin::app.proposals.index.datagrid.view'),
                'method' => 'GET',
                'url'    => fn ($row) => route('admin.proposals.view', $row->id),
            ]);
        }

        if (bouncer()->hasPermission('proposals.print')) {
            $this->addAction([
                'index'  => 'print',
                'icon'   => 'icon-print',
                'title'  => trans('admin::app.proposals.index.datagrid.print'),
                'method' => 'GET',
                'url'    => fn ($row) => route('admin.proposals.print', $row->id),
            ]);
        }

        if (bouncer()->hasPermission('proposals.delete')) {
            $this->addAction([
                'index'  => 'delete',
                'icon'   => 'icon-delete',
                'title'  => trans('admin::app.proposals.index.datagrid.delete'),
                'method' => 'DELETE',
                'url'    => fn ($row) => route('admin.proposals.delete', $row->id),
            ]);
        }
    }

    public function prepareMassActions(): void
    {
        $this->addMassAction([
            'icon'   => 'icon-delete',
            'title'  => trans('admin::app.proposals.index.datagrid.delete'),
            'method' => 'POST',
            'url'    => route('admin.proposals.mass_delete'),
        ]);
    }
}
