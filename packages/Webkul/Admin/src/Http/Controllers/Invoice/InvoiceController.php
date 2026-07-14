<?php

namespace Webkul\Admin\Http\Controllers\Invoice;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Event;
use Illuminate\View\View;
use Prettus\Repository\Criteria\RequestCriteria;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Webkul\Admin\Http\Controllers\Controller;
use Webkul\Admin\Http\Requests\MassDestroyRequest;
use Webkul\Admin\DataGrids\Invoice\InvoiceDataGrid;
use Webkul\Contact\Repositories\PersonRepository;
use Webkul\Core\Traits\PDFHandler;
use Webkul\Invoice\Repositories\InvoiceRepository;
use Webkul\Invoice\Repositories\InvoiceItemRepository;
use Webkul\Quote\Repositories\QuoteRepository;

class InvoiceController extends Controller
{
    use PDFHandler;

    public function __construct(
        protected InvoiceRepository $invoiceRepository,
        protected InvoiceItemRepository $invoiceItemRepository,
        protected QuoteRepository $quoteRepository,
        protected PersonRepository $personRepository
    ) {}

    public function index(): View|JsonResponse
    {
        if (request()->ajax()) {
            return datagrid(InvoiceDataGrid::class)->process();
        }

        return view('admin::invoices.index');
    }

    public function create(): View
    {
        $quoteId = request('quote_id');

        $quote = $quoteId ? $this->quoteRepository->find($quoteId) : null;

        $invoice = $this->invoiceRepository->getModel();

        if ($quote) {
            $invoice->fill([
                'person_id'        => $quote->person_id,
                'user_id'          => $quote->user_id,
                'billing_address'  => $quote->billing_address,
                'shipping_address' => $quote->shipping_address,
                'description'      => $quote->description,
                'sub_total'        => $quote->sub_total,
                'tax_amount'       => $quote->tax_amount,
                'discount_amount'  => $quote->discount_amount,
                'discount_percent' => $quote->discount_percent,
                'adjustment_amount'=> $quote->adjustment_amount,
                'grand_total'      => $quote->grand_total,
            ]);
        }

        $persons = $this->personRepository->all();

        return view('admin::invoices.create', compact('quote', 'invoice', 'persons'));
    }

    public function store(): RedirectResponse|JsonResponse
    {
        $this->validate(request(), [
            'person_id'  => 'required|exists:persons,id',
            'items'      => 'sometimes|array',
            'items.*.product_id' => 'sometimes|required|exists:products,id',
            'items.*.quantity'   => 'sometimes|required|numeric|min:0',
            'items.*.price'      => 'sometimes|required|numeric|min:0',
            'items.*.total'      => 'sometimes|required|numeric|min:0',
        ]);

        Event::dispatch('invoice.create.before');

        $data = request()->all();
        $data['invoice_number'] = $this->invoiceRepository->generateInvoiceNumber();
        $data['user_id'] = $data['user_id'] ?? auth()->id();
        $data['status'] = $data['status'] ?? 'draft';

        $invoice = $this->invoiceRepository->create($data);

        if ($quoteId = request('quote_id')) {
            $quote = $this->quoteRepository->find($quoteId);
            $quote?->update(['status' => 'invoiced']);
        }

        Event::dispatch('invoice.create.after', $invoice);

        if (request()->ajax()) {
            return response()->json([
                'data'    => $invoice,
                'message' => trans('admin::app.invoices.index.create-success'),
            ]);
        }

        session()->flash('success', trans('admin::app.invoices.index.create-success'));

        return redirect()->route('admin.invoices.index');
    }

    public function edit(int $id): View
    {
        $invoice = $this->invoiceRepository->findOrFail($id);

        return view('admin::invoices.edit', compact('invoice'));
    }

    public function update(int $id): RedirectResponse
    {
        $this->validate(request(), [
            'person_id'  => 'required|exists:persons,id',
            'items'      => 'sometimes|array',
            'items.*.product_id' => 'sometimes|required|exists:products,id',
            'items.*.quantity'   => 'sometimes|required|numeric|min:0',
            'items.*.price'      => 'sometimes|required|numeric|min:0',
            'items.*.total'      => 'sometimes|required|numeric|min:0',
        ]);

        Event::dispatch('invoice.update.before', $id);

        $invoice = $this->invoiceRepository->update(request()->all(), $id);

        Event::dispatch('invoice.update.after', $invoice);

        session()->flash('success', trans('admin::app.invoices.index.update-success'));

        return redirect()->route('admin.invoices.index');
    }

    public function destroy(int $id): JsonResponse
    {
        $this->invoiceRepository->findOrFail($id);

        try {
            Event::dispatch('invoice.delete.before', $id);

            $this->invoiceRepository->delete($id);

            Event::dispatch('invoice.delete.after', $id);

            return response()->json([
                'message' => trans('admin::app.invoices.index.delete-success'),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => trans('admin::app.invoices.index.delete-failed'),
            ], 400);
        }
    }

    public function massDestroy(MassDestroyRequest $massDestroyRequest): JsonResponse
    {
        $invoices = $this->invoiceRepository->findWhereIn('id', $massDestroyRequest->input('indices'));

        try {
            foreach ($invoices as $invoice) {
                Event::dispatch('invoice.delete.before', $invoice->id);
                $this->invoiceRepository->delete($invoice->id);
                Event::dispatch('invoice.delete.after', $invoice->id);
            }

            return response()->json([
                'message' => trans('admin::app.invoices.index.delete-success'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => trans('admin::app.invoices.index.delete-failed'),
            ], 400);
        }
    }

    public function print($id): Response|StreamedResponse
    {
        $invoice = $this->invoiceRepository->findOrFail($id);

        return $this->downloadPDF(
            view('admin::invoices.pdf', compact('invoice'))->render(),
            'Invoice_' . $invoice->invoice_number
        );
    }

    public function preview(int $id): View
    {
        $invoice = $this->invoiceRepository->findOrFail($id);

        return view('admin::invoices.pdf', compact('invoice'));
    }
}
