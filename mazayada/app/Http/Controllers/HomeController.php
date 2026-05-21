<?php

namespace App\Http\Controllers;

use App\Enums\AuctionStatus;
use App\Models\Auction;
use App\Models\Category;
use App\Models\Entity;
use App\Models\User;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $auctions = Auction::active()
            ->with(['entity', 'category', 'wilaya'])
            ->latest('start_time')
            ->limit(8)
            ->get();

        $categories = Category::where('is_active', true)->get();

        $stats = [
            'total_users' => User::count(),
            'active_auctions' => Auction::active()->count(),
            'total_bids' => \App\Models\Bid::count(),
            'total_wilayas' => 58,
        ];

        $entitiesCount = Entity::where('is_active', true)->count();

        return view('home', compact('auctions', 'categories', 'stats', 'entitiesCount'));
    }
}
