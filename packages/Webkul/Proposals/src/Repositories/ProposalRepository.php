<?php

namespace Webkul\Proposals\Repositories;

use Illuminate\Container\Container;
use Webkul\Core\Eloquent\Repository;
use Webkul\Proposals\Contracts\Proposal;

class ProposalRepository extends Repository
{
    protected $fieldSearchable = [
        'subject',
        'description',
        'status',
        'person_id',
        'person.name',
        'user_id',
        'user.name',
        'lead_id',
    ];

    public function __construct(Container $container)
    {
        parent::__construct($container);
    }

    public function model(): string
    {
        return Proposal::class;
    }

    public function create(array $data)
    {
        event('proposal.create.before', $data);

        $proposal = parent::create($data);

        event('proposal.create.after', $proposal);

        return $proposal;
    }

    public function update(array $data, $id, $attributes = [])
    {
        $proposal = $this->find($id);

        event('proposal.update.before', $data);

        parent::update($data, $id);

        event('proposal.update.after', $proposal);

        return $this->find($id);
    }

    public function delete($id)
    {
        event('proposal.delete.before', $id);

        parent::delete($id);

        event('proposal.delete.after', $id);
    }
}
