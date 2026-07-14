<x-admin::layouts>
    <x-slot:title>
        @lang('admin::app.proposals.edit.title')
    </x-slot>

    {!! view_render_event('admin.proposals.edit.form.before') !!}

    <x-admin::form
        :action="route('admin.proposals.update', $proposal->id)"
        method="PUT"
    >
        <div class="flex flex-col gap-4">
            <div class="scroll-reactive-sticky sticky top-[60px] z-[1000] flex items-center justify-between rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm shadow-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                <div class="flex flex-col gap-2">
                    <x-admin::breadcrumbs name="proposals.edit" />

                    <div class="text-xl font-bold dark:text-white">
                        @lang('admin::app.proposals.edit.title')
                    </div>
                </div>

                <div class="flex items-center gap-x-2.5">
                    <div class="flex items-center gap-x-2.5">
                        {!! view_render_event('admin.proposals.edit.save_button.before') !!}

                        <button type="submit" class="primary-button">
                            @lang('admin::app.proposals.edit.save-btn')
                        </button>

                        {!! view_render_event('admin.proposals.edit.save_button.after') !!}
                    </div>
                </div>
            </div>

            <div class="flex gap-2.5 max-xl:flex-wrap">
                <div class="flex flex-1 flex-col gap-2 max-xl:flex-auto">
                    <div class="box-shadow rounded-lg border border-gray-300 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
                        <p class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                            @lang('admin::app.proposals.edit.proposal-info')
                        </p>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label class="required">
                                @lang('admin::app.proposals.edit.subject')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="text"
                                name="subject"
                                rules="required"
                                :value="old('subject', $proposal->subject)"
                            />

                            <x-admin::form.control-group.error control-name="subject" />
                        </x-admin::form.control-group>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label class="required">
                                @lang('admin::app.proposals.edit.person')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="select"
                                name="person_id"
                                rules="required"
                                :value="old('person_id', $proposal->person_id)"
                            >
                                <option value="">@lang('admin::app.proposals.edit.select-person')</option>
                                @foreach ($persons ?? [] as $person)
                                    <option value="{{ $person->id }}" {{ (old('person_id', $proposal->person_id) == $person->id) ? 'selected' : '' }}>
                                        {{ $person->name }}
                                    </option>
                                @endforeach
                            </x-admin::form.control-group.control>

                            <x-admin::form.control-group.error control-name="person_id" />
                        </x-admin::form.control-group>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label>
                                @lang('admin::app.proposals.edit.lead')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="select"
                                name="lead_id"
                                :value="old('lead_id', $proposal->lead_id)"
                            >
                                <option value="">@lang('admin::app.proposals.edit.select-lead')</option>
                                @foreach ($leads ?? [] as $lead)
                                    <option value="{{ $lead->id }}" {{ (old('lead_id', $proposal->lead_id) == $lead->id) ? 'selected' : '' }}>
                                        {{ $lead->title }}
                                    </option>
                                @endforeach
                            </x-admin::form.control-group.control>

                            <x-admin::form.control-group.error control-name="lead_id" />
                        </x-admin::form.control-group>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label>
                                @lang('admin::app.proposals.edit.status')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control type="select" name="status">
                                <option value="draft" {{ $proposal->status == 'draft' ? 'selected' : '' }}>@lang('admin::app.proposals.status.draft')</option>
                                <option value="pending" {{ $proposal->status == 'pending' ? 'selected' : '' }}>@lang('admin::app.proposals.status.pending')</option>
                                <option value="sent" {{ $proposal->status == 'sent' ? 'selected' : '' }}>@lang('admin::app.proposals.status.sent')</option>
                                <option value="accepted" {{ $proposal->status == 'accepted' ? 'selected' : '' }}>@lang('admin::app.proposals.status.accepted')</option>
                                <option value="rejected" {{ $proposal->status == 'rejected' ? 'selected' : '' }}>@lang('admin::app.proposals.status.rejected')</option>
                                <option value="cancelled" {{ $proposal->status == 'cancelled' ? 'selected' : '' }}>@lang('admin::app.proposals.status.cancelled')</option>
                            </x-admin::form.control-group.control>
                        </x-admin::form.control-group>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label>
                                @lang('admin::app.proposals.edit.total-amount')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="text"
                                name="total_amount"
                                :value="old('total_amount', $proposal->total_amount)"
                            />

                            <x-admin::form.control-group.error control-name="total_amount" />
                        </x-admin::form.control-group>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label>
                                @lang('admin::app.proposals.edit.expired-at')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="datetime"
                                name="expired_at"
                                :value="old('expired_at', $proposal->expired_at)"
                            />

                            <x-admin::form.control-group.error control-name="expired_at" />
                        </x-admin::form.control-group>

                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label>
                                @lang('admin::app.proposals.edit.description')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="textarea"
                                name="description"
                                :value="old('description', $proposal->description)"
                            />

                            <x-admin::form.control-group.error control-name="description" />
                        </x-admin::form.control-group>
                    </div>

                    <div class="box-shadow rounded-lg border border-gray-300 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
                        <p class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                            @lang('admin::app.proposals.edit.proposal-content')
                        </p>

                        @php
                            $content = old('content', $proposal->content ?? []);
                            $sections = [
                                'executive_summary' => trans('admin::app.proposals.sections.executive-summary'),
                                'project_scope'     => trans('admin::app.proposals.sections.project-scope'),
                                'technical_specs'   => trans('admin::app.proposals.sections.technical-specs'),
                                'timeline'          => trans('admin::app.proposals.sections.timeline'),
                                'pricing'           => trans('admin::app.proposals.sections.pricing'),
                                'terms'             => trans('admin::app.proposals.sections.terms'),
                                'about_us'          => trans('admin::app.proposals.sections.about-us'),
                            ];
                        @endphp

                        @foreach ($sections as $key => $label)
                            <x-admin::form.control-group>
                                <x-admin::form.control-group.label>
                                    {{ $label }}
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="textarea"
                                    :name="'content[' . $key . ']'"
                                    :value="old('content.' . $key, $content[$key] ?? '')"
                                    rows="4"
                                />

                                <x-admin::form.control-group.error :control-name="'content.' . $key" />
                            </x-admin::form.control-group>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </x-admin::form>

    {!! view_render_event('admin.proposals.edit.form.after') !!}
</x-admin::layouts>
