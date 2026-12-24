<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PersonalInfo;
use App\Models\Skill;
use App\Models\Service;
use App\Models\Stat;
use App\Models\Project;
use App\Models\ResumeItem;
use App\Models\Testimonial;
use Illuminate\Http\JsonResponse;

class PortfolioController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'personal_info' => PersonalInfo::first(),
            'skills'        => Skill::all(),
            'services'      => Service::all(),
            'stats'         => Stat::all(),
            'projects'      => Project::all()->sortBy(function ($project) {
                $order = [
                'Education Platform',
                'Discover Islam',
                'Barka ERP & REST API',
                'Barka Global ERP & REST API',
                'Saleszawy CMS',
                'Melton Cloud Multi-Tenant SaaS Platform',
                'Melton Supermarket & Retail ERP',
                'Aqar Online Real Estate Platform',
                'Mashi Real Estate Platform',
                'The Vision Network MLM & Affiliate Platform',
                'Primo Studio Streaming Platform',
                'Elmenus SaaS Platform',
                'Elwazer Tours Platform',
                'Serv5 Company Website',
                'Grand Travel — Luxury Travel Platform',
                'Glovy — Parkinson\'s Aid Platform',
                'Blog Platform',
                'Mobile-Shopee E-Commerce',
                ];
                $index = array_search($project->title, $order, true);
                return $index === false ? count($order) + $project->id : $index;
            })->values(),
            'resume_items'  => ResumeItem::all(),
            'testimonials'  => Testimonial::all(),
        ]);
    }
}
