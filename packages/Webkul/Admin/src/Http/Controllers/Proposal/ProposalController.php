<?php

namespace Webkul\Admin\Http\Controllers\Proposal;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Event;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Webkul\Admin\Http\Controllers\Controller;
use Webkul\Contact\Repositories\PersonRepository;
use Webkul\Core\Traits\PDFHandler;
use Webkul\Lead\Repositories\LeadRepository;
use Webkul\Proposals\Repositories\ProposalRepository;

class ProposalController extends Controller
{
    use PDFHandler;

    public function __construct(
        protected ProposalRepository $proposalRepository,
        protected PersonRepository $personRepository,
        protected LeadRepository $leadRepository
    ) {}

    public function index(): View|JsonResponse
    {
        if (request()->ajax()) {
            return app()->make(\Webkul\Admin\DataGrids\Proposal\ProposalDataGrid::class)->toJson();
        }

        return view('admin::proposals.index');
    }

    public function create(): View
    {
        $persons = $this->personRepository->all();
        $leads = $this->leadRepository->all();

        return view('admin::proposals.create', compact('persons', 'leads'));
    }

    public function store(): RedirectResponse
    {
        $this->validate(request(), [
            'subject'      => 'required|string|max:255',
            'person_id'    => 'required|integer|exists:persons,id',
            'description'  => 'nullable|string',
            'total_amount' => 'nullable|numeric|min:0',
            'expired_at'   => 'nullable|date',
            'content'      => 'nullable|array',
        ]);

        Event::dispatch('admin.proposal.create.before', request()->all());

        $data = request()->all();
        $data['user_id'] = auth()->guard('user')->id();

        $proposal = $this->proposalRepository->create($data);

        Event::dispatch('admin.proposal.create.after', $proposal);

        session()->flash('success', trans('admin::app.proposals.create-success'));

        return redirect()->route('admin.proposals.index');
    }

    public function edit(int $id): View
    {
        $proposal = $this->proposalRepository->findOrFail($id);
        $persons = $this->personRepository->all();
        $leads = $this->leadRepository->all();

        return view('admin::proposals.edit', compact('proposal', 'persons', 'leads'));
    }

    public function update(int $id): RedirectResponse
    {
        $this->validate(request(), [
            'subject'      => 'required|string|max:255',
            'person_id'    => 'required|integer|exists:persons,id',
            'description'  => 'nullable|string',
            'total_amount' => 'nullable|numeric|min:0',
            'expired_at'   => 'nullable|date',
            'content'      => 'nullable|array',
        ]);

        Event::dispatch('admin.proposal.update.before', $id);

        $proposal = $this->proposalRepository->update(request()->all(), $id);

        Event::dispatch('admin.proposal.update.after', $proposal);

        session()->flash('success', trans('admin::app.proposals.update-success'));

        return redirect()->route('admin.proposals.index');
    }

    public function view(int $id): View
    {
        $proposal = $this->proposalRepository->findOrFail($id);

        return view('admin::proposals.view', compact('proposal'));
    }

    public function print(int $id): Response|StreamedResponse
    {
        $proposal = $this->proposalRepository->findOrFail($id);

        return $this->downloadPDF(
            view('admin::proposals.pdf', compact('proposal'))->render(),
            'proposal-' . $proposal->id
        );
    }

    public function destroy(int $id): JsonResponse
    {
        $proposal = $this->proposalRepository->findOrFail($id);

        Event::dispatch('admin.proposal.delete.before', $id);

        $this->proposalRepository->delete($id);

        Event::dispatch('admin.proposal.delete.after', $id);

        return response()->json([
            'message' => trans('admin::app.proposals.delete-success'),
        ]);
    }

    public function massDestroy(): JsonResponse
    {
        $ids = explode(',', request()->input('indices'));

        foreach ($ids as $id) {
            $proposal = $this->proposalRepository->find($id);

            if ($proposal) {
                Event::dispatch('admin.proposal.delete.before', $id);

                $this->proposalRepository->delete($id);

                Event::dispatch('admin.proposal.delete.after', $id);
            }
        }

        return response()->json([
            'message' => trans('admin::app.proposals.delete-success'),
        ]);
    }
}
