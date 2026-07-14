<x-admin::layouts>
    <x-slot:title>
        @lang('admin::app.proposals.view.title')
    </x-slot>

    {!! view_render_event('admin.proposals.view.before') !!}

    <div class="flex flex-col gap-4">
        <div class="scroll-reactive-sticky sticky top-[60px] z-[1000] flex items-center justify-between rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm shadow-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
            <div class="flex flex-col gap-2">
                <x-admin::breadcrumbs name="proposals.view" />

                <div class="text-xl font-bold dark:text-white">
                    @lang('admin::app.proposals.view.title')
                </div>
            </div>

            <div class="flex items-center gap-x-2.5">
                @if (bouncer()->hasPermission('proposals.edit'))
                    <a href="{{ route('admin.proposals.edit', $proposal->id) }}" class="transparent-button">
                        @lang('admin::app.proposals.view.edit-btn')
                    </a>
                @endif

                @if (bouncer()->hasPermission('proposals.print'))
                    <a href="{{ route('admin.proposals.print', $proposal->id) }}" class="primary-button">
                        @lang('admin::app.proposals.view.print-btn')
                    </a>
                @endif
            </div>
        </div>

        <div class="flex gap-2.5 max-xl:flex-wrap">
            <div class="flex flex-1 flex-col gap-2 max-xl:flex-auto">
                <div class="box-shadow rounded-lg border border-gray-300 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">@lang('admin::app.proposals.view.subject')</p>
                            <p class="font-semibold">{{ $proposal->subject }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">@lang('admin::app.proposals.view.status')</p>
                            <p>{!! view('admin::proposals.status-badge', ['status' => $proposal->status]) !!}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">@lang('admin::app.proposals.view.person')</p>
                            <p class="font-semibold">{{ $proposal->person?->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">@lang('admin::app.proposals.view.total-amount')</p>
                            <p class="font-semibold">{!! core()->formatBasePrice($proposal->total_amount, true) !!}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">@lang('admin::app.proposals.view.sales-person')</p>
                            <p class="font-semibold">{{ $proposal->user?->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">@lang('admin::app.proposals.view.expired-at')</p>
                            <p class="font-semibold">{{ $proposal->expired_at ? core()->formatDate($proposal->expired_at, 'd-m-Y') : '-' }}</p>
                        </div>
                    </div>

                    @if ($proposal->description)
                        <div class="mt-4">
                            <p class="text-sm text-gray-600 dark:text-gray-400">@lang('admin::app.proposals.view.description')</p>
                            <p>{{ $proposal->description }}</p>
                        </div>
                    @endif
                </div>

                @if ($proposal->content)
                    <div class="box-shadow rounded-lg border border-gray-300 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
                        <p class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                            @lang('admin::app.proposals.view.proposal-content')
                        </p>

                        @php
                            $sectionLabels = [
                                'executive_summary' => trans('admin::app.proposals.sections.executive-summary'),
                                'project_scope'     => trans('admin::app.proposals.sections.project-scope'),
                                'technical_specs'   => trans('admin::app.proposals.sections.technical-specs'),
                                'timeline'          => trans('admin::app.proposals.sections.timeline'),
                                'pricing'           => trans('admin::app.proposals.sections.pricing'),
                                'terms'             => trans('admin::app.proposals.sections.terms'),
                                'about_us'          => trans('admin::app.proposals.sections.about-us'),
                            ];
                        @endphp

                        @foreach ($proposal->content as $key => $sectionContent)
                            @if (!empty($sectionContent))
                                <div class="mb-4">
                                    <h3 class="text-sm font-semibold text-gray-800 dark:text-white">
                                        {{ $sectionLabels[$key] ?? $key }}
                                    </h3>
                                    <div class="mt-1 whitespace-pre-wrap text-sm text-gray-600 dark:text-gray-400">
                                        {{ $sectionContent }}
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    {!! view_render_event('admin.proposals.view.after') !!}
</x-admin::layouts>
