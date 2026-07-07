<?php

namespace App\Http\Controllers;

use App\Services\StatistikService;

class StatistikController extends Controller
{
    protected $statistikService;

    public function __construct(StatistikService $service)
    {
        $this->statistikService = $service;
    }

    public function statistik()
    {
        return view('statistik.index', $this->statistikService->getStatistikData());
    }
}
