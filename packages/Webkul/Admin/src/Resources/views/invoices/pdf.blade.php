<!DOCTYPE html>
<html lang="{{ $locale = app()->getLocale() }}" dir="{{ in_array($locale, ['fa', 'ar']) ? 'rtl' : 'ltr' }}">
<head>
    <meta http-equiv="Cache-control" content="no-cache">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

    @php
        $fontFamily = in_array($locale, ['en', 'ar', 'fa', 'tr'])
            ? ['regular' => 'DejaVu Sans', 'bold' => 'DejaVu Sans']
            : ['regular' => 'DejaVu Sans', 'bold' => 'DejaVu Sans'];

        $logoPath = public_path('images/srv01technology_logo.jpg');
        $logoSrc = file_exists($logoPath)
            ? 'data:image/jpeg;base64,' . base64_encode(file_get_contents($logoPath))
            : null;
    @endphp

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: {{ $fontFamily['regular'] }}; }
        body { font-size: 10px; color: #091341; font-family: "{{ $fontFamily['regular'] }}"; }
        b, th { font-family: "{{ $fontFamily['bold'] }}"; }
        .page-content { padding: 12px; }

        .page-header {
            border-bottom: 1px solid #E9EFFC;
            text-align: center;
            font-size: 24px;
            text-transform: uppercase;
            color: #000DBB;
            padding: 24px 0;
            margin: 0;
        }

        .logo-container {
            position: absolute;
            top: 20px;
            left: 20px;
            max-width: 120px;
        }

        .logo-container img {
            max-width: 100%;
            height: auto;
        }

        .logo-container.rtl {
            left: auto;
            right: 20px;
        }

        .invoice-meta { margin-top: 16px; margin-bottom: 16px; }
        .invoice-meta table { width: 100%; }
        .invoice-meta td { padding: 2px 18px; border: none; vertical-align: top; }

        .address-section table { width: 100%; border-spacing: 0; border-collapse: separate; margin-bottom: 16px; }
        .address-section table th {
            background-color: #E9EFFC;
            color: #000DBB;
            padding: 6px 18px;
            text-align: left;
        }
        .address-section table td { padding: 9px 18px; border-bottom: 1px solid #E9EFFC; vertical-align: top; }

        table.items { width: 100%; border-spacing: 1px 0; border-collapse: separate; margin-bottom: 16px; }
        table.items thead th {
            background-color: #E9EFFC;
            color: #000DBB;
            padding: 6px 18px;
            text-align: left;
        }
        table.items tbody td {
            padding: 9px 18px;
            border-bottom: 1px solid #E9EFFC;
            text-align: left;
            vertical-align: top;
        }

        .summary { width: 100%; display: inline-block; }
        .summary table {
            float: right;
            width: 250px;
            padding: 5px 0;
            background-color: #E9EFFC;
        }
        .summary table td { padding: 5px 10px; }
        .summary table td:nth-child(2) { text-align: center; }
        .summary table td:nth-child(3) { text-align: right; }

        .bank-details { margin-top: 24px; clear: both; }
        .bank-details table { width: 100%; }
        .bank-details td { padding: 2px 18px; border: none; vertical-align: top; }

        .signature { margin-top: 48px; text-align: right; padding-right: 24px; }
        .amount-words { margin-top: 12px; font-style: italic; color: #555; }
        .status-badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-draft { background: #E9EFFC; color: #666; }
        .status-pending { background: #FFF3CD; color: #856404; }
        .status-paid { background: #D4EDDA; color: #155724; }
        .status-overdue { background: #F8D7DA; color: #721C24; }
        .status-partially-paid { background: #D1ECF1; color: #0C5460; }
        .status-cancelled { background: #E2E3E5; color: #383D41; }
    </style>
</head>
<body>
    <div class="page">
        @if ($logoSrc)
            <div class="logo-container {{ in_array($locale, ['fa', 'ar']) ? 'rtl' : '' }}">
                <img src="{{ $logoSrc }}" alt="Company Logo" />
            </div>
        @endif

        <div class="page-header">
            <b>@lang('admin::app.invoices.pdf.title')</b>
        </div>

        <div class="page-content">
            <div class="invoice-meta">
                <table>
                    <tr>
                        <td style="width: 50%;">
                            <b>@lang('admin::app.invoices.pdf.invoice-number'):</b>
                            <span>#{{ $invoice->invoice_number }}</span>
                        </td>
                        <td style="width: 50%;">
                            <b>@lang('admin::app.invoices.pdf.person'):</b>
                            <span>{{ $invoice->person->name }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 50%;">
                            <b>@lang('admin::app.invoices.pdf.invoice-date'):</b>
                            <span>{{ core()->formatDate($invoice->created_at, 'd-m-Y') }}</span>
                        </td>
                        <td style="width: 50%;">
                            <b>@lang('admin::app.invoices.pdf.sales-person'):</b>
                            <span>{{ $invoice->user->name }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 50%;">
                            <b>@lang('admin::app.invoices.pdf.due-date'):</b>
                            <span>{{ $invoice->due_date ? core()->formatDate($invoice->due_date, 'd-m-Y') : '-' }}</span>
                        </td>
                        <td style="width: 50%;">
                            <b>@lang('admin::app.invoices.pdf.status'):</b>
                            <span class="status-badge status-{{ $invoice->status }}">
                                @lang('admin::app.invoices.status.' . $invoice->status)
                            </span>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="address-section">
                <table>
                    <thead>
                        <tr>
                            @if ($invoice->billing_address)
                                <th style="width: 50%;">
                                    <b>@lang('admin::app.invoices.pdf.bill-from')</b>
                                </th>
                            @endif
                            <th style="width: 50%;">
                                <b>@lang('admin::app.invoices.pdf.bill-to')</b>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            @if ($invoice->billing_address)
                                <td style="width: 50%;">
                                    <div><strong>{{ $invoice->billing_address['company_name'] ?? $invoice->person?->organization?->name ?? '' }}</strong></div>
                                    <div>{{ $invoice->billing_address['address'] ?? '' }}</div>
                                    <div>{{ ($invoice->billing_address['postcode'] ?? '') . ' ' . ($invoice->billing_address['city'] ?? '') }}</div>
                                    <div>{{ $invoice->billing_address['state'] ?? '' }}</div>
                                    <div>{{ core()->country_name($invoice->billing_address['country'] ?? '') }}</div>
                                    @if (! empty($invoice->billing_address['phone']))
                                        <div>@lang('admin::app.invoices.pdf.phone'): {{ $invoice->billing_address['phone'] }}</div>
                                    @endif
                                    @if (! empty($invoice->billing_address['email']))
                                        <div>@lang('admin::app.invoices.pdf.email'): {{ $invoice->billing_address['email'] }}</div>
                                    @endif
                                </td>
                            @endif
                            <td style="width: 50%;">
                                <div><strong>{{ $invoice->person->name }}</strong></div>
                                @if ($invoice->person->organization)
                                    <div>{{ $invoice->person->organization->name }}</div>
                                @endif
                                @if ($invoice->shipping_address)
                                    <div>{{ $invoice->shipping_address['address'] ?? '' }}</div>
                                    <div>{{ ($invoice->shipping_address['postcode'] ?? '') . ' ' . ($invoice->shipping_address['city'] ?? '') }}</div>
                                    <div>{{ $invoice->shipping_address['state'] ?? '' }}</div>
                                    <div>{{ core()->country_name($invoice->shipping_address['country'] ?? '') }}</div>
                                @endif
                                @if (! empty($invoice->person->contact_numbers))
                                    <div>@lang('admin::app.invoices.pdf.phone'): {{ implode(', ', array_column($invoice->person->contact_numbers, 'value')) }}</div>
                                @endif
                                @if (! empty($invoice->person->emails))
                                    <div>@lang('admin::app.invoices.pdf.email'): {{ implode(', ', array_column($invoice->person->emails, 'value')) }}</div>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            @if ($invoice->description)
                <table class="items">
                    <thead>
                        <tr>
                            <th>@lang('admin::app.invoices.pdf.description')</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="padding: 9px 18px;">{{ $invoice->description }}</td>
                        </tr>
                    </tbody>
                </table>
            @endif

            <div class="items">
                <table class="items">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>@lang('admin::app.invoices.pdf.item-details')</th>
                            <th>@lang('admin::app.invoices.pdf.hsn')</th>
                            <th>@lang('admin::app.invoices.pdf.qty')</th>
                            <th>@lang('admin::app.invoices.pdf.rate')</th>
                            <th>@lang('admin::app.invoices.pdf.amount')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($invoice->items as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->sku }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{!! core()->formatBasePrice($item->price, true) !!}</td>
                                <td>{!! core()->formatBasePrice($item->total, true) !!}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="summary">
                <table>
                    <tbody>
                        <tr>
                            <td>@lang('admin::app.invoices.pdf.sub-total')</td>
                            <td>-</td>
                            <td>{!! core()->formatBasePrice($invoice->sub_total, true) !!}</td>
                        </tr>
                        @if ((float) $invoice->tax_amount)
                            <tr>
                                <td>@lang('admin::app.invoices.pdf.tax')</td>
                                <td>-</td>
                                <td>{!! core()->formatBasePrice($invoice->tax_amount, true) !!}</td>
                            </tr>
                        @endif
                        @if ((float) $invoice->discount_amount)
                            <tr>
                                <td>@lang('admin::app.invoices.pdf.discount')</td>
                                <td>-</td>
                                <td>-{!! core()->formatBasePrice($invoice->discount_amount, true) !!}</td>
                            </tr>
                        @endif
                        @if ((float) $invoice->adjustment_amount)
                            <tr>
                                <td>@lang('admin::app.invoices.pdf.adjustment')</td>
                                <td>-</td>
                                <td>{!! core()->formatBasePrice($invoice->adjustment_amount, true) !!}</td>
                            </tr>
                        @endif
                        <tr>
                            <td><strong>@lang('admin::app.invoices.pdf.grand-total')</strong></td>
                            <td><strong>-</strong></td>
                            <td><strong>{!! core()->formatBasePrice($invoice->grand_total, true) !!}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div style="clear: both;"></div>

            @if ($invoice->notes)
                <div class="bank-details">
                    <table>
                        <tr>
                            <td style="padding: 2px 18px; border: none;">
                                <b>@lang('admin::app.invoices.pdf.notes'):</b><br>
                                {{ $invoice->notes }}
                            </td>
                        </tr>
                    </table>
                </div>
            @endif

            <div class="signature">
                <hr style="width: 200px; margin-left: auto; border: 1px solid #E9EFFC; margin-bottom: 4px;">
                <small>@lang('admin::app.invoices.pdf.authorized-signature')</small>
            </div>
        </div>
    </div>
</body>
</html>
