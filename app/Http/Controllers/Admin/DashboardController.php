<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssistantQuestion;
use App\Models\AssistantTopic;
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
                'questions' => AssistantQuestion::count(),
                'topics' => AssistantTopic::published()->count(),
                'posts' => Post::published()->count(),
                'pages' => Page::published()->count(),
                'vacancies' => Vacancy::open()->count(),
            ],
            'questions' => AssistantQuestion::orderByDesc('hits')->latest('updated_at')->limit(6)->get(),
            'popular' => Post::published()->orderByDesc('views')->limit(6)->get(),
        ]);
    }
}
