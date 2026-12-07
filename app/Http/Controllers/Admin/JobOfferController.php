<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\JobOfferRequest;
use App\Repositories\JobOfferRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class JobOfferController extends Controller
{
    public function __construct(private readonly JobOfferRepository $jobs) {}

    public function index(): View
    {
        return view('admin.jobs.index', ['jobs' => $this->jobs->all()]);
    }

    public function create(): View
    {
        return view('admin.jobs.form', [
            'job' => [
                'title' => '', 'pole' => '', 'contract' => 'CDI', 'schedule' => 'Temps plein',
                'location' => 'Antananarivo', 'lead' => '', 'missions' => [], 'profile' => [], 'open' => true,
            ],
        ]);
    }

    public function store(JobOfferRequest $request): RedirectResponse
    {
        $job = $this->jobs->create($request->validated());

        return redirect()->route('admin.jobs.index')
            ->with('status', "Offre « {$job['title']} » créée.");
    }

    public function edit(int $id): View
    {
        return view('admin.jobs.form', ['job' => $this->findOrFail($id)]);
    }

    public function update(JobOfferRequest $request, int $id): RedirectResponse
    {
        $this->findOrFail($id);
        $this->jobs->update($id, $request->validated());

        return redirect()->route('admin.jobs.index')->with('status', 'Offre mise à jour.');
    }

    public function toggle(int $id): RedirectResponse
    {
        $job = $this->findOrFail($id);
        $this->jobs->setOpen($id, ! $job['open']);

        return back()->with('status', $job['open'] ? 'Offre dépubliée.' : 'Offre publiée.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $job = $this->findOrFail($id);
        $this->jobs->delete($id);

        return redirect()->route('admin.jobs.index')
            ->with('status', "Offre « {$job['title']} » supprimée.");
    }

    /**
     * @return array<string, mixed>
     */
    private function findOrFail(int $id): array
    {
        return $this->jobs->find($id) ?? abort(404);
    }
}
