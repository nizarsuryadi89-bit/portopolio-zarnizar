<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\Post;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class LandingPageController extends Controller
{
    public function kulapos(): View
    {
        return $this->page('kulapos', ['kasir', 'kulapos', 'offline', 'penjualan']);
    }

    public function services(): View
    {
        return $this->page('services', ['sistem', 'stok', 'erp', 'website', 'aplikasi']);
    }

    /**
     * @param  list<string>  $keywords
     */
    private function page(string $page, array $keywords): View
    {
        $relatedPosts = Post::where('is_published', true)
            ->where(function (Builder $query) use ($keywords): void {
                foreach ($keywords as $keyword) {
                    $query->orWhere('title', 'like', '%'.$keyword.'%');
                }
            })
            ->orderByDesc('published_at')->orderByDesc('id')->take(3)->get();

        $portfolios = $page === 'services'
            ? Portfolio::where('is_active', true)->whereNotNull('slug')->where('slug', '!=', '')->orderBy('sort_order')->latest()->take(6)->get()
            : collect();

        $caseStudyUrls = [];

        if ($page === 'services') {
            $sastiPortfolio = $portfolios->first(fn (Portfolio $item): bool => str_contains(strtolower($item->slug.' '.$item->title), 'sasti'));
            $coreErpPortfolio = $portfolios->first(fn (Portfolio $item): bool => str_contains(strtolower($item->slug.' '.$item->title), 'core-erp')
                || str_contains(strtolower($item->title), 'core erp'));

            $caseStudyUrls = [
                'sasti' => $sastiPortfolio ? route('portfolio.show', $sastiPortfolio->slug) : route('gtk2026'),
                'kulapos' => route('kulapos'),
                'core_erp' => $coreErpPortfolio ? route('portfolio.show', $coreErpPortfolio->slug) : '#pengalaman',
            ];
        }

        return view('marketing.'.$page, [
            'settings' => Setting::pluck('value', 'key')->toArray(),
            'relatedPosts' => $relatedPosts,
            'portfolios' => $portfolios,
            'caseStudyUrls' => $caseStudyUrls,
        ]);
    }
}
