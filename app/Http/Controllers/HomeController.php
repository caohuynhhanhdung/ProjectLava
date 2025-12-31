<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Services\HomeService;

class HomeController extends Controller
{
    protected $homeService;

    public function __construct(HomeService $homeService)
    {
        $this->homeService = $homeService;
    }

    public function index()
    {
        $userId = Auth::id();

        $counts   = $this->homeService->getCounts($userId);
        $completed = $this->homeService->getCompletedCount($userId);
        $recent   = $this->homeService->getRecentItems($userId);
        $progress = $this->homeService->getProgress($userId);

        return view(
            'main.home',
            array_merge($counts, $completed, $recent, $progress)
        );
    }
}
