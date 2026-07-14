<x-admin::layouts>
    <x-slot:title>
        @lang('admin::app.invoices.edit.title') - {{ $invoice->invoice_number }}
    </x-slot>

    {!! view_render_event('admin.invoices.edit.form.before') !!}

    <x-admin::form
        :action="route('admin.invoices.update', $invoice->id)"
        method="PUT"
    >
        <div class="flex flex-col gap-4">
            <div class="scroll-reactive-sticky sticky top-[60px] z-[1000] flex items-center justify-between rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm shadow-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                <div class="flex flex-col gap-2">
                    <x-admin::breadcrumbs
                        name="invoices.edit"
                        :entity="$invoice"
                    />

                    <div class="text-xl font-bold dark:text-white">
                        @lang('admin::app.invoices.edit.title') - {{ $invoice->invoice_number }}
                    </div>
                </div>

                <div class="flex items-center gap-x-2.5">
                    <div class="flex items-center gap-x-2.5">
                        {!! view_render_event('admin.invoices.edit.save_button.before') !!}

                        <button type="submit" class="primary-button">
                            @lang('admin::app.invoices.edit.save-btn')
                        </button>

                        {!! view_render_event('admin.invoices.edit.save_button.after') !!}
                    </div>
                </div>
            </div>

            <div class="flex gap-2.5 max-xl:flex-wrap">
                <div class="flex flex-1 flex-col gap-2 max-xl:flex-auto">
                    <div class="box-shadow rounded-lg border border-gray-300 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
                        <p class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                            @lang('admin::app.invoices.edit.invoice-info')
                        </p>

                        <div class="mb-4">
                            <span class="font-semibold">@lang('admin::app.invoices.edit.invoice-number'):</span>
                            <span>{{ $invoice->invoice_number }}</span>
                        </div>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label>
                                @lang('admin::app.invoices.edit.status')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control type="select" name="status">
                                @foreach (['draft', 'pending', 'paid', 'overdue', 'partially-paid', 'cancelled'] as $status)
                                    <option value="{{ $status }}" {{ $invoice->status === $status ? 'selected' : '' }}>
                                        @lang('admin::app.invoices.status.' . $status)
                                    </option>
                                @endforeach
                            </x-admin::form.control-group.control>
                        </x-admin::form.control-group>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label>
                                @lang('admin::app.invoices.edit.description')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="textarea"
                                name="description"
                                :value="$invoice->description"
                            />
                        </x-admin::form.control-group>
                    </div>
                </div>

                <div class="flex w-[360px] flex-col gap-2 max-xl:w-full">
                    <div class="box-shadow rounded-lg border border-gray-300 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
                        <p class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                            @lang('admin::app.invoices.edit.total')
                        </p>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label>
                                @lang('admin::app.invoices.edit.sub-total', ['symbol' => '$'])
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="number"
                                name="sub_total"
                                :value="$invoice->sub_total"
                                step="0.0001"
                            />
                        </x-admin::form.control-group>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label>
                                @lang('admin::app.invoices.edit.discount', ['symbol' => '$'])
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="number"
                                name="discount_amount"
                                :value="$invoice->discount_amount"
                                step="0.0001"
                            />
                        </x-admin::form.control-group>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label>
                                @lang('admin::app.invoices.edit.tax', ['symbol' => '$'])
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="number"
                                name="tax_amount"
                                :value="$invoice->tax_amount"
                                step="0.0001"
                            />
                        </x-admin::form.control-group>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label>
                                @lang('admin::app.invoices.edit.grand-total', ['symbol' => '$'])
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="number"
                                name="grand_total"
                                :value="$invoice->grand_total"
                                step="0.0001"
                            />
                        </x-admin::form.control-group>
                    </div>
                </div>
            </div>
        </div>
    </x-admin::form>

    {!! view_render_event('admin.invoices.edit.form.after') !!}
</x-admin::layouts>
