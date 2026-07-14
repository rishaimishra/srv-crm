<x-admin::layouts>
    <x-slot:title>
        @lang('admin::app.proposals.index.title')
    </x-slot>

    <v-proposal>
        <div class="flex flex-col gap-4">
            <div class="scroll-reactive-sticky sticky top-[60px] z-[1000] flex items-center justify-between rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm shadow-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                <div class="flex flex-col gap-2">
                    <x-admin::breadcrumbs name="proposals" />

                    <div class="text-xl font-bold dark:text-white">
                        @lang('admin::app.proposals.index.title')
                    </div>
                </div>

                <div class="flex items-center gap-x-2.5">
                    <div class="flex items-center gap-x-2.5">
                        {!! view_render_event('admin.proposals.index.create_button.before') !!}

                        @if (bouncer()->hasPermission('proposals.create'))
                            <a
                                href="{{ route('admin.proposals.create') }}"
                                class="primary-button"
                            >
                                @lang('admin::app.proposals.index.create-btn')
                            </a>
                        @endif

                        {!! view_render_event('admin.proposals.index.create_button.after') !!}
                    </div>
                </div>
            </div>

            {!! view_render_event('admin.proposals.index.datagrid.before') !!}

            <x-admin::datagrid :src="route('admin.proposals.index')" />

            {!! view_render_event('admin.proposals.index.datagrid.after') !!}
        </div>
    </v-proposal>

    @pushOnce('scripts')
        <script
            type="text/x-template"
            id="v-proposal-template"
        >
            <div class="flex flex-col gap-4">
                <div class="scroll-reactive-sticky sticky top-[60px] z-[1000] flex items-center justify-between rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm shadow-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                    <div class="flex flex-col gap-2">
                        <x-admin::breadcrumbs name="proposals" />

                        <div class="text-xl font-bold dark:text-white">
                            @lang('admin::app.proposals.index.title')
                        </div>
                    </div>

                    <div class="flex items-center gap-x-2.5">
                        <div class="flex items-center gap-x-2.5">
                            {!! view_render_event('admin.proposals.index.create_button.before') !!}

                            @if (bouncer()->hasPermission('proposals.create'))
                                <a
                                    href="{{ route('admin.proposals.create') }}"
                                    class="primary-button"
                                >
                                    @lang('admin::app.proposals.index.create-btn')
                                </a>
                            @endif

                            {!! view_render_event('admin.proposals.index.create_button.after') !!}
                        </div>
                    </div>
                </div>

                {!! view_render_event('admin.proposals.index.datagrid.before') !!}

                <x-admin::datagrid :src="route('admin.proposals.index')" />

                {!! view_render_event('admin.proposals.index.datagrid.after') !!}
            </div>
        </script>

        <script type="module">
            app.component('v-proposal', {
                template: '#v-proposal-template',
            });
        </script>
    @endPushOnce
</x-admin::layouts>
