<?php

namespace App\Http\Controllers;

use App\Data\SiteData;
use App\Repositories\JobOfferRepository;
use Illuminate\View\View;

class RecrutementController extends Controller
{
    public function __invoke(JobOfferRepository $jobs): View
    {
        return view('pages.recrutement', [
            'recruitment' => SiteData::recruitment(),
            'openJobs' => $jobs->open(),
        ]);
    }
}
