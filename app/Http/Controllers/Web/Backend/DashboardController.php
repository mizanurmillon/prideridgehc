<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\OpenJobs;
use App\Models\Properties;
use App\Models\PropertyType;
use App\Models\Review;
use App\Models\Service;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index() {
        $totalUsers = User::where('role', '!=', 'admin')->count();
        $totalProperty_type = PropertyType::where('status', 'active')->count();
        $totalProperties = Properties::where('status', 'active')->count();
        $totalJob = OpenJobs::where('status', 'active')->count();
        $totalService = Service::where('status', 'active')->count();
        $totalTeam = Team::where('status', 'active')->count();
        $totalFeedback = Review::where('status', 'active')->count();
        $totalBlog = Blog::where('status', 'active')->count();
        return view('backend.layouts.index', compact('totalUsers', 'totalProperty_type', 'totalProperties','totalJob','totalService','totalTeam','totalFeedback','totalBlog'));
    }
}
