<!DOCTYPE html>
<html lang="{{ $locale = app()->getLocale() }}" dir="{{ in_array($locale, ['fa', 'ar']) ? 'rtl' : 'ltr' }}">
<head>
    <meta http-equiv="Cache-control" content="no-cache">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

    @php
        $fontFamily = ['regular' => 'DejaVu Sans', 'bold' => 'DejaVu Sans'];

        $logoPath = public_path('images/srv01technology_logo.jpg');
        $logoSrc = file_exists($logoPath)
            ? 'data:image/jpeg;base64,' . base64_encode(file_get_contents($logoPath))
            : null;
    @endphp

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: {{ $fontFamily['regular'] }}; }
        body { font-size: 10px; color: #091341; font-family: "{{ $fontFamily['regular'] }}"; }
        b, th, h1, h2, h3, h4 { font-family: "{{ $fontFamily['bold'] }}"; }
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

        .proposal-meta { margin-top: 16px; margin-bottom: 16px; }
        .proposal-meta table { width: 100%; }
        .proposal-meta td { padding: 2px 18px; border: none; vertical-align: top; }

        .section {
            margin-bottom: 20px;
            page-break-inside: avoid;
        }

        .section-title {
            background-color: #E9EFFC;
            color: #000DBB;
            padding: 8px 18px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .section-content {
            padding: 4px 18px 8px;
            line-height: 1.6;
            white-space: pre-wrap;
        }

        table.info { width: 100%; border-spacing: 0; border-collapse: separate; margin-bottom: 16px; }
        table.info td { padding: 4px 18px; border-bottom: 1px solid #E9EFFC; vertical-align: top; }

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
        .status-sent { background: #D1ECF1; color: #0C5460; }
        .status-accepted { background: #D4EDDA; color: #155724; }
        .status-rejected { background: #F8D7DA; color: #721C24; }
        .status-cancelled { background: #E2E3E5; color: #383D41; }

        .signature {
            margin-top: 48px;
            text-align: right;
            padding-right: 24px;
        }

        .signature hr {
            width: 200px;
            margin-left: auto;
            border: 1px solid #E9EFFC;
            margin-bottom: 4px;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8px;
            color: #999;
            padding: 8px;
            border-top: 1px solid #E9EFFC;
        }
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
            <b>@lang('admin::app.proposals.pdf.title')</b>
        </div>

        <div class="page-content">
            <div class="proposal-meta">
                <table>
                    <tr>
                        <td style="width: 50%;">
                            <b>@lang('admin::app.proposals.pdf.proposal-id'):</b>
                            <span>#{{ $proposal->id }}</span>
                        </td>
                        <td style="width: 50%;">
                            <b>@lang('admin::app.proposals.pdf.person'):</b>
                            <span>{{ $proposal->person->name }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 50%;">
                            <b>@lang('admin::app.proposals.pdf.date'):</b>
                            <span>{{ core()->formatDate($proposal->created_at, 'd-m-Y') }}</span>
                        </td>
                        <td style="width: 50%;">
                            <b>@lang('admin::app.proposals.pdf.sales-person'):</b>
                            <span>{{ $proposal->user?->name }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 50%;">
                            <b>@lang('admin::app.proposals.pdf.expired-at'):</b>
                            <span>{{ $proposal->expired_at ? core()->formatDate($proposal->expired_at, 'd-m-Y') : '-' }}</span>
                        </td>
                        <td style="width: 50%;">
                            <b>@lang('admin::app.proposals.pdf.status'):</b>
                            <span class="status-badge status-{{ $proposal->status }}">
                                @lang('admin::app.proposals.status.' . $proposal->status)
                            </span>
                        </td>
                    </tr>
                </table>
            </div>

            <table class="info">
                <tr>
                    <td style="width: 50%;"><b>@lang('admin::app.proposals.pdf.subject')</b></td>
                    <td style="width: 50%;">{{ $proposal->subject }}</td>
                </tr>
                @if ($proposal->total_amount > 0)
                    <tr>
                        <td style="width: 50%;"><b>@lang('admin::app.proposals.pdf.total-amount')</b></td>
                        <td style="width: 50%;">{!! core()->formatBasePrice($proposal->total_amount, true) !!}</td>
                    </tr>
                @endif
                @if ($proposal->lead)
                    <tr>
                        <td style="width: 50%;"><b>@lang('admin::app.proposals.pdf.lead')</b></td>
                        <td style="width: 50%;">{{ $proposal->lead->title }}</td>
                    </tr>
                @endif
            </table>

            @if ($proposal->description)
                <div class="section">
                    <div class="section-title">@lang('admin::app.proposals.pdf.description')</div>
                    <div class="section-content">{{ $proposal->description }}</div>
                </div>
            @endif

            @if ($proposal->content)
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
                        <div class="section">
                            <div class="section-title">{{ $sectionLabels[$key] ?? $key }}</div>
                            <div class="section-content">{{ $sectionContent }}</div>
                        </div>
                    @endif
                @endforeach
            @endif

            <div class="signature">
                <hr>
                <small>@lang('admin::app.proposals.pdf.authorized-signature')</small>
            </div>
        </div>
    </div>

    <div class="footer">
        @lang('admin::app.proposals.pdf.generated-on', ['date' => now()->format('d-m-Y H:i')])
    </div>
</body>
</html>
