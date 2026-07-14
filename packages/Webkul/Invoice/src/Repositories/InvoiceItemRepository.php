<?php

namespace Webkul\Invoice\Repositories;

use Illuminate\Container\Container;
use Webkul\Core\Eloquent\Repository;
use Webkul\Invoice\Contracts\InvoiceItem;
use Webkul\Product\Repositories\ProductRepository;

class InvoiceItemRepository extends Repository
{
    public function __construct(
        protected ProductRepository $productRepository,
        Container $container
    ) {
        parent::__construct($container);
    }

    public function model(): string
    {
        return InvoiceItem::class;
    }

    public function create(array $data)
    {
        if (empty($data['product_id'])) {
            return parent::create($data);
        }

        $product = $this->productRepository->find($data['product_id']);

        return parent::create(array_merge($data, [
            'sku'  => $product?->sku,
            'name' => $product?->name ?? ($data['name'] ?? null),
        ]));
    }

    public function update(array $data, $id, $attribute = 'id')
    {
        $item = parent::find($id);

        if (! empty($data['product_id'])) {
            $product = $this->productRepository->find($data['product_id']);

            $data = array_merge($data, [
                'sku'  => $product?->sku ?? $item->sku,
                'name' => $product?->name ?? $item->name,
            ]);
        }

        return parent::update($data, $id);
    }
}
