<x-admin::layouts>
    <x-slot:title>
        @lang('admin::app.invoices.index.title')
    </x-slot>

    <v-invoice>
        <div class="flex flex-col gap-4">
            <div class="scroll-reactive-sticky sticky top-[60px] z-[1000] flex items-center justify-between rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm shadow-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                <div class="flex flex-col gap-2">
                    <x-admin::breadcrumbs name="invoices" />

                    <div class="text-xl font-bold dark:text-white">
                        @lang('admin::app.invoices.index.title')
                    </div>
                </div>

                <div class="flex items-center gap-x-2.5">
                    <div class="flex items-center gap-x-2.5">
                        {!! view_render_event('admin.invoices.index.create_button.before') !!}

                        @if (bouncer()->hasPermission('invoices.create'))
                            <a
                                href="{{ route('admin.invoices.create') }}"
                                class="primary-button"
                            >
                                @lang('admin::app.invoices.index.create-btn')
                            </a>
                        @endif

                        {!! view_render_event('admin.invoices.index.create_button.after') !!}
                    </div>
                </div>
            </div>

            {!! view_render_event('admin.invoices.index.datagrid.before') !!}

            <x-admin::datagrid :src="route('admin.invoices.index')" />

            {!! view_render_event('admin.invoices.index.datagrid.after') !!}
        </div>
    </v-invoice>

    @pushOnce('scripts')
        <script
            type="text/x-template"
            id="v-invoice-template"
        >
            <div class="flex flex-col gap-4">
                <div class="scroll-reactive-sticky sticky top-[60px] z-[1000] flex items-center justify-between rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm shadow-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                    <div class="flex flex-col gap-2">
                        <x-admin::breadcrumbs name="invoices" />

                        <div class="text-xl font-bold dark:text-white">
                            @lang('admin::app.invoices.index.title')
                        </div>
                    </div>

                    <div class="flex items-center gap-x-2.5">
                        <div class="flex items-center gap-x-2.5">
                            {!! view_render_event('admin.invoices.index.create_button.before') !!}

                            @if (bouncer()->hasPermission('invoices.create'))
                                <a
                                    href="{{ route('admin.invoices.create') }}"
                                    class="primary-button"
                                >
                                    @lang('admin::app.invoices.index.create-btn')
                                </a>
                            @endif

                            {!! view_render_event('admin.invoices.index.create_button.after') !!}
                        </div>
                    </div>
                </div>

                {!! view_render_event('admin.invoices.index.datagrid.before') !!}

                <x-admin::datagrid :src="route('admin.invoices.index')" />

                {!! view_render_event('admin.invoices.index.datagrid.after') !!}
            </div>
        </script>

        <script type="module">
            app.component('v-invoice', {
                template: '#v-invoice-template',
            });
        </script>
    @endPushOnce
</x-admin::layouts>
