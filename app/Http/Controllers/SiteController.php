<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Kilnlather will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'candle-pours' => [
                'title' => 'Candle Pours',
                'summary' => 'Soy and blend pours with wick and cure notes.',
                'body' => 'Kilnlather logs pour temp and cure windows so burn tests stay repeatable.',
                'image' => 'https://images.unsplash.com/photo-1603006905003-be475563bc59?auto=format&fit=crop&w=1600&q=80',
            ],
            'soap-batches' => [
                'title' => 'Soap Batches',
                'summary' => 'Cold-process bars with cure calendars.',
                'body' => 'Soap jobs track saponification dates so bars ship only when ready.',
                'image' => 'https://images.unsplash.com/photo-1608571423902-eed4a5adaeb8?auto=format&fit=crop&w=1600&q=80',
            ],
            'scent-rd' => [
                'title' => 'Scent R&D',
                'summary' => 'Sample blends with approval locks for wholesale.',
                'body' => 'Approved scents freeze formulas before scale-up.',
                'image' => 'https://images.unsplash.com/photo-1602607350154-c0a4a0b5c1f0?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-label' => [
                'title' => 'Private Label',
                'summary' => 'Branded labels and MOQ runs for retailers.',
                'body' => 'Private-label jobs include artwork proofs and case minimums.',
                'image' => 'https://images.unsplash.com/photo-1556228578-0d85b1a4d571?auto=format&fit=crop&w=1600&q=80',
            ],
            'wholesale-cases' => [
                'title' => 'Wholesale Cases',
                'summary' => 'Case packs with lot codes for buyers.',
                'body' => 'Cases reconcile to invoices before dispatch.',
                'image' => 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?auto=format&fit=crop&w=1600&q=80',
            ],
            'gift-assortments' => [
                'title' => 'Gift Assortments',
                'summary' => 'Seasonal mixes with packing lists.',
                'body' => 'Assortments prevent overpacking bestsellers into every box.',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
