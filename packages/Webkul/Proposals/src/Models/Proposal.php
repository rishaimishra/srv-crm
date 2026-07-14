<?php

namespace Webkul\Proposals\Models;

use Illuminate\Database\Eloquent\Model;
use Webkul\Contact\Models\PersonProxy;
use Webkul\Lead\Models\LeadProxy;
use Webkul\Proposals\Contracts\Proposal as ProposalContract;
use Webkul\User\Models\UserProxy;

class Proposal extends Model implements ProposalContract
{
    protected $table = 'proposals';

    protected $casts = [
        'content'     => 'array',
        'expired_at'  => 'datetime',
        'total_amount' => 'decimal:4',
    ];

    protected $fillable = [
        'subject',
        'description',
        'status',
        'total_amount',
        'expired_at',
        'lead_id',
        'person_id',
        'user_id',
        'content',
        'template',
    ];

    public function lead()
    {
        return $this->belongsTo(LeadProxy::modelClass());
    }

    public function person()
    {
        return $this->belongsTo(PersonProxy::modelClass());
    }

    public function user()
    {
        return $this->belongsTo(UserProxy::modelClass());
    }
}
