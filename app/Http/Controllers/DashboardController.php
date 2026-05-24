<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAnnouncements = Announcement::count();
        $totalCategories = Announcement::distinct('category')->count('category');
        $totalAdmins = User::count();
        $latestAnnouncement = Announcement::latestFirst()->first();

        return view('dashboard', compact(
            'totalAnnouncements',
            'totalCategories',
            'totalAdmins',
            'latestAnnouncement'
        ));
    }
}
