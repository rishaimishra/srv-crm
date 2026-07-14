<?php

namespace Webkul\Invoice\Repositories;

use Illuminate\Container\Container;
use Webkul\Core\Eloquent\Repository;
use Webkul\Invoice\Contracts\Invoice;
use Webkul\Invoice\Repositories\InvoiceItemRepository;

class InvoiceRepository extends Repository
{
    protected $fieldSearchable = [
        'invoice_number',
        'status',
        'person_id',
        'person.name',
        'user_id',
        'user.name',
    ];

    public function __construct(
        protected InvoiceItemRepository $invoiceItemRepository,
        Container $container
    ) {
        parent::__construct($container);
    }

    public function model(): string
    {
        return Invoice::class;
    }

    public function create(array $data)
    {
        $invoice = parent::create($data);

        if (isset($data['items'])) {
            foreach ($data['items'] as $itemData) {
                $this->invoiceItemRepository->create(array_merge($itemData, [
                    'invoice_id' => $invoice->id,
                ]));
            }
        }

        return $invoice;
    }

    public function update(array $data, $id, $attributes = [])
    {
        $invoice = $this->find($id);

        parent::update($data, $id);

        $previousItemIds = $invoice->items->pluck('id');

        if (isset($data['items'])) {
            foreach ($data['items'] as $itemId => $itemData) {
                if (str_contains((string) $itemId, 'item_')) {
                    $this->invoiceItemRepository->create(array_merge($itemData, [
                        'invoice_id' => $id,
                    ]));
                } elseif (is_numeric($index = $previousItemIds->search((int) $itemId))) {
                    $previousItemIds->forget($index);
                    $this->invoiceItemRepository->update($itemData, $itemId);
                }
            }
        }

        foreach ($previousItemIds as $itemId) {
            $this->invoiceItemRepository->delete($itemId);
        }

        return $invoice;
    }

    public function generateInvoiceNumber(): string
    {
        $prefix = 'INV';
        $date = now()->format('Ymd');
        $lastInvoice = $this
            ->where('invoice_number', 'like', "{$prefix}-{$date}-%")
            ->orderBy('id', 'desc')
            ->first();

        $sequence = $lastInvoice ? (int) substr($lastInvoice->invoice_number, -4) + 1 : 1;

        return "{$prefix}-{$date}-" . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }
}
