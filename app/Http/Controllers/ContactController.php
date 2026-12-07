<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactAcknowledgement;
use App\Mail\ContactMessage;
use App\Repositories\JobOfferRepository;
use App\Support\SafeUploadedFilename;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function __construct(private readonly JobOfferRepository $jobs) {}

    public function show(Request $request): View
    {
        $isCandidature = $request->query('motif') === 'candidature';
        $posteSlug = $isCandidature ? (string) $request->query('poste', '') : '';
        $poste = $posteSlug !== '' ? $this->jobs->findOpenBySlug($posteSlug) : null;

        return view('pages.contact', [
            'isCandidature' => $isCandidature,
            'posteSlug' => $poste ? $poste['slug'] : '',
            'posteTitle' => $poste['title'] ?? null,
        ]);
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['cv', 'website']);
        $data['poste'] = $this->posteLabel($data['poste'] ?? null);

        $cv = null;
        if ($request->hasFile('cv')) {
            $upload = $request->file('cv');
            $safeName = SafeUploadedFilename::forCv($upload);
            $storedPath = $upload->storeAs('private/cvs', $safeName, 'local');

            $cv = [
                'disk' => 'local',
                'path' => $storedPath,
                'name' => $safeName,
                'mime' => $upload->getMimeType() ?: 'application/octet-stream',
            ];
        }

        $inbox = $request->isCandidature()
            ? config('mail.recruitment.address')
            : config('mail.contact.address');

        try {
            Mail::to($inbox)->send(new ContactMessage($data, $cv));
            Mail::to($data['email'])->send(new ContactAcknowledgement($data));
        } catch (\Throwable $e) {
            if (is_array($cv) && isset($cv['path'])) {
                Storage::disk('local')->delete($cv['path']);
            }

            report($e);

            return back()
                ->withInput($request->except('cv'))
                ->withErrors([
                    'content' => 'Envoi impossible pour le moment. Réessayez plus tard.',
                ]);
        }

        $query = [];
        if ($request->isCandidature()) {
            $query['motif'] = 'candidature';
            if ($request->filled('poste')) {
                $query['poste'] = $request->string('poste')->toString();
            }
        }

        return redirect()
            ->route('contact.show', $query)
            ->with('status', 'Merci ! Votre message a bien été envoyé. Nous revenons vers vous rapidement.');
    }

    private function posteLabel(?string $slug): ?string
    {
        if ($slug === null || $slug === '') {
            return null;
        }

        return $this->jobs->findOpenBySlug($slug)['title'] ?? $slug;
    }
}
