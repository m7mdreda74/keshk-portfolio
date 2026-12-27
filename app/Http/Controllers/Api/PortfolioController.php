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
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PortfolioController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'personal_info' => PersonalInfo::first(),
            'skills'        => Skill::all(),
            'services'      => Service::all(),
            'stats'         => Stat::all(),
            'projects'      => Project::all()->sort(function ($a, $b) {
                // Order by end date in the description date prefix,
                // e.g. "(Aug 2026 – Present)" / "(Oct 2026 – Dec 2026)":
                // newest first, Present first. Ties keep the curated
                // order below, then id, so ordering is stable.
                $endKey = function ($project) {
                    if (!preg_match('/^\([A-Z][a-z]{2} \d{4} – (Present|[A-Z][a-z]{2} \d{4})\)/', (string) $project->description, $m)) {
                        return 0;
                    }
                    if ($m[1] === 'Present') {
                        return PHP_INT_MAX;
                    }
                    $months = ['Jan'=>1,'Feb'=>2,'Mar'=>3,'Apr'=>4,'May'=>5,'Jun'=>6,'Jul'=>7,'Aug'=>8,'Sep'=>9,'Oct'=>10,'Nov'=>11,'Dec'=>12];
                    [$mon, $year] = explode(' ', $m[1]);
                    return ((int) $year) * 12 + ($months[$mon] ?? 0);
                };
                $tieOrder = [
                    'Education Platform',
                    'Discover Islam',
                    'Barka ERP & REST API',
                    'Barka Global ERP & REST API',
                    'Saleszawy CMS',
                    'MatchIn',
                    'Melton Cloud Multi-Tenant SaaS Platform',
                    'Melton Supermarket & Retail ERP',
                    'WorkWise',
                    'Aqar Online Real Estate Platform',
                    'Mashi Real Estate Platform',
                    'Primo Studio Streaming Platform',
                    'Serv5 Company Website',
                    'The Vision Network MLM & Affiliate Platform',
                    'Elmenus SaaS Platform',
                    'Elwazer Tours Platform',
                    'Grand Travel — Luxury Travel Platform',
                    'Glovy — Parkinson\'s Aid Platform',
                    'Mobile-Shopee E-Commerce',
                    'Blog Platform',
                ];
                $tie = function ($project) use ($tieOrder) {
                    $index = array_search($project->title, $tieOrder, true);
                    return $index === false ? count($tieOrder) : $index;
                };
                return [$endKey($b), $tie($a), $a->id] <=> [$endKey($a), $tie($b), $b->id];
            })->values()->map(function ($project) {
                // Serve screenshots as resized files instead of inline base64
                // (audit 2026-12-26: API was 1.35MB, mostly base64 images).
                if ($project->image) {
                    // Direct static URL for the pre-optimized file (round-2
                    // audit: /api/project-image added a 302 + session cookie
                    // per image). Hash in the filename busts caches on admin
                    // edits; new uploads without an optimized file keep the
                    // API route as fallback.
                    $hash = substr(md5((string) $project->updated_at . $project->image), 0, 8);
                    $opt = 'assets/img/portfolio-opt/opt-' . $project->id . '-' . $hash . '.svg';
                    $project->image = is_file(public_path($opt))
                        ? '/' . $opt
                        : '/api/project-image/' . $project->id . '?v=' . $hash;
                }
                return $project;
            }),
            'resume_items'  => ResumeItem::all(),
            'testimonials'  => Testimonial::all(),
        ]);
    }

    /**
     * Serve a project screenshot resized to the requested width as WebP
     * (JPEG fallback), so cards never download multi-MB originals.
     * The stored value (base64 data URI or public path) is untouched,
     * keeping admin image editing exactly as before.
     */
    public function image(Request $request, Project $project): Response|\Illuminate\Http\RedirectResponse
    {
        $width = max(240, min(1600, (int) $request->query('w', 800)));
        $stored = (string) $project->image;

        // Pre-optimized WebP (1200w) shipped in the repo, keyed by a hash of
        // the stored value: an admin image edit changes the hash, so stale
        // optimized files are never served for new uploads.
        $hash = substr(md5((string) $project->updated_at . $stored), 0, 8);
        $opt = 'assets/img/portfolio-opt/opt-' . $project->id . '-' . $hash . '.svg';
        if (is_file(public_path($opt))) {
            return redirect('/' . $opt, 302)
                ->header('Cache-Control', 'public, max-age=31536000, immutable');
        }

        if (str_starts_with($stored, 'data:')) {
            $binary = base64_decode(substr($stored, strpos($stored, ',') + 1), true);
        } else {
            $path = public_path(ltrim($stored, '/'));
            $binary = is_file($path) ? file_get_contents($path) : false;
        }
        abort_if($binary === false || $binary === '', 404);

        $etag = '"' . md5($binary . $width) . '"';
        if ($request->header('If-None-Match') === $etag) {
            return response('', 304)->header('ETag', $etag);
        }

        if (!function_exists('imagecreatefromstring')) {
            // No GD on this runtime: serve the stored original as a file
            // (still avoids inline base64; admin edits keep working).
            $mime = str_starts_with($stored, 'data:')
                ? substr($stored, 5, strpos($stored, ';') - 5)
                : (mime_content_type(public_path(ltrim($stored, '/'))) ?: 'image/jpeg');
            return response($binary, 200, [
                'Content-Type' => $mime,
                'Cache-Control' => 'public, max-age=86400',
                'ETag' => $etag,
            ]);
        }
        $src = @imagecreatefromstring($binary);
        if ($src === false) {
            return response($binary, 200, ['Content-Type' => 'image/jpeg']);
        }
        $sw = imagesx($src);
        $sh = imagesy($src);
        if ($sw > $width) {
            $dst = imagescale($src, $width, (int) round($sh * $width / $sw));
            if ($dst !== false) {
                imagedestroy($src);
                $src = $dst;
            }
        }
        ob_start();
        if (function_exists('imagewebp')) {
            imagewebp($src, null, 82);
            $type = 'image/webp';
        } else {
            imagejpeg($src, null, 85);
            $type = 'image/jpeg';
        }
        $out = ob_get_clean();
        imagedestroy($src);

        return response($out, 200, [
            'Content-Type' => $type,
            'Cache-Control' => 'public, max-age=31536000, immutable',
            'ETag' => $etag,
        ]);
    }
}
