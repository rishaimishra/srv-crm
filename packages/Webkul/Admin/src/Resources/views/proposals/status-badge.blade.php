<span class="badge badge-{{ $status }}" style="padding: 4px 8px; border-radius: 3px; font-size: 11px; font-weight: 600; text-transform: uppercase;
    @switch($status)
        @case('draft') background: #E9EFFC; color: #666; @break
        @case('pending') background: #FFF3CD; color: #856404; @break
        @case('sent') background: #D1ECF1; color: #0C5460; @break
        @case('accepted') background: #D4EDDA; color: #155724; @break
        @case('rejected') background: #F8D7DA; color: #721C24; @break
        @case('cancelled') background: #E2E3E5; color: #383D41; @break
        @default background: #E9EFFC; color: #666; @endswitch
">
    {{ __('admin::app.proposals.status.' . $status) }}
</span>
