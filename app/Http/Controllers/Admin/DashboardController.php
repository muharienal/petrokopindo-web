<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\JobApplication;
use App\Models\Page;
use App\Models\Post;
use App\Models\Vacancy;
use Illuminate\Support\Facades\Gate;

class DashboardController extends Controller
{
    public function __invoke()
    {
        if (Gate::allows('wbs')) {
            return redirect()->route('admin.wbs.index');
        }

        return view('admin.dashboard', [
            'counts' => [
                'inquiries' => Inquiry::where('status', 'baru')->count(),
                'applications' => JobApplication::where('status', 'baru')->count(),
                'posts' => Post::published()->count(),
                'pages' => Page::published()->count(),
                'vacancies' => Vacancy::open()->count(),
            ],
            'inquiries' => Inquiry::latest()->limit(6)->get(),
            'popular' => Post::published()->orderByDesc('views')->limit(6)->get(),
        ]);
    }
}
