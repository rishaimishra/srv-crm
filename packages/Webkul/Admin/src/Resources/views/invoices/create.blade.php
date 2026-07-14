<x-admin::layouts>
    <x-slot:title>
        @lang('admin::app.invoices.create.title')
    </x-slot>

    {!! view_render_event('admin.invoices.create.form.before') !!}

    <x-admin::form
        :action="route('admin.invoices.store')"
        method="POST"
    >
        <div class="flex flex-col gap-4">
            <div class="scroll-reactive-sticky sticky top-[60px] z-[1000] flex items-center justify-between rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm shadow-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                <div class="flex flex-col gap-2">
                    <x-admin::breadcrumbs name="invoices.create" />

                    <div class="text-xl font-bold dark:text-white">
                        @lang('admin::app.invoices.create.title')
                    </div>
                </div>

                <div class="flex items-center gap-x-2.5">
                    <div class="flex items-center gap-x-2.5">
                        {!! view_render_event('admin.invoices.create.save_button.before') !!}

                        <button type="submit" class="primary-button">
                            @lang('admin::app.invoices.create.save-btn')
                        </button>

                        {!! view_render_event('admin.invoices.create.save_button.after') !!}
                    </div>
                </div>
            </div>

            <div class="flex gap-2.5 max-xl:flex-wrap">
                <div class="flex flex-1 flex-col gap-2 max-xl:flex-auto">
                    <div class="box-shadow rounded-lg border border-gray-300 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
                        <p class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                            @lang('admin::app.invoices.create.invoice-info')
                        </p>

                        <input type="hidden" name="quote_id" value="{{ $quote?->id ?? old('quote_id') }}" />
                        <input type="hidden" name="user_id" value="{{ old('user_id', auth()->id()) }}" />

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label class="required">
                                @lang('admin::app.invoices.create.person')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="select"
                                name="person_id"
                                rules="required"
                                :value="old('person_id', $quote?->person_id ?? '')"
                            >
                                <option value="">@lang('admin::app.invoices.create.select-person')</option>
                                @foreach ($persons as $person)
                                    <option value="{{ $person->id }}" {{ (old('person_id', $quote?->person_id ?? '') == $person->id) ? 'selected' : '' }}>
                                        {{ $person->name }}
                                    </option>
                                @endforeach
                            </x-admin::form.control-group.control>

                            <x-admin::form.control-group.error control-name="person_id" />
                        </x-admin::form.control-group>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label>
                                @lang('admin::app.invoices.create.status')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control type="select" name="status">
                                <option value="draft" selected>@lang('admin::app.invoices.status.draft')</option>
                                <option value="pending">@lang('admin::app.invoices.status.pending')</option>
                                <option value="paid">@lang('admin::app.invoices.status.paid')</option>
                                <option value="overdue">@lang('admin::app.invoices.status.overdue')</option>
                                <option value="partially-paid">@lang('admin::app.invoices.status.partially-paid')</option>
                                <option value="cancelled">@lang('admin::app.invoices.status.cancelled')</option>
                            </x-admin::form.control-group.control>
                        </x-admin::form.control-group>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label>
                                @lang('admin::app.invoices.create.description')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="textarea"
                                name="description"
                                :value="old('description', $quote?->description ?? '')"
                            />
                        </x-admin::form.control-group>
                    </div>

                    <div class="box-shadow rounded-lg border border-gray-300 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
                        <p class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                            @lang('admin::app.invoices.create.address-info')
                        </p>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label>
                                @lang('admin::app.invoices.create.billing-address')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="textarea"
                                name="billing_address[address]"
                                :value="old('billing_address.address', $quote?->billing_address['address'] ?? '')"
                            />
                        </x-admin::form.control-group>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label>
                                @lang('admin::app.invoices.create.shipping-address')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="textarea"
                                name="shipping_address[address]"
                                :value="old('shipping_address.address', $quote?->shipping_address['address'] ?? '')"
                            />
                        </x-admin::form.control-group>
                    </div>
                </div>

                <div class="flex w-[360px] flex-col gap-2 max-xl:w-full">
                    <div class="box-shadow rounded-lg border border-gray-300 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
                        <p class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                            @lang('admin::app.invoices.create.total')
                        </p>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label>
                                @lang('admin::app.invoices.create.sub-total', ['symbol' => '$'])
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="number"
                                name="sub_total"
                                :value="old('sub_total', $quote?->sub_total ?? 0)"
                                step="0.0001"
                            />
                        </x-admin::form.control-group>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label>
                                @lang('admin::app.invoices.create.total-discount', ['symbol' => '$'])
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="number"
                                name="discount_amount"
                                :value="old('discount_amount', $quote?->discount_amount ?? 0)"
                                step="0.0001"
                            />
                        </x-admin::form.control-group>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label>
                                @lang('admin::app.invoices.create.total-tax', ['symbol' => '$'])
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="number"
                                name="tax_amount"
                                :value="old('tax_amount', $quote?->tax_amount ?? 0)"
                                step="0.0001"
                            />
                        </x-admin::form.control-group>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label>
                                @lang('admin::app.invoices.create.grand-total', ['symbol' => '$'])
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="number"
                                name="grand_total"
                                :value="old('grand_total', $quote?->grand_total ?? 0)"
                                step="0.0001"
                            />
                        </x-admin::form.control-group>
                    </div>
                </div>
            </div>
        </div>
    </x-admin::form>

    {!! view_render_event('admin.invoices.create.form.after') !!}
</x-admin::layouts>
