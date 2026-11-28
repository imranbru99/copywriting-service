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

        return back()->with('success', 'Thanks! Inkledger will follow up within one business day.');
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
            'website-copy' => [
                'title' => 'Website Copy',
                'summary' => 'Homepage, about, and service pages written from a locked brief.',
                'body' => 'Inkledger maps sections to offers and proof so every page has a job — not filler paragraphs.',
                'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1600&q=80',
            ],
            'product-descriptions' => [
                'title' => 'Product Descriptions',
                'summary' => 'SKU-level blurbs that match voice and specs.',
                'body' => 'We pull feature notes into benefit-led copy that retail and DTC teams can reuse.',
                'image' => 'https://images.unsplash.com/photo-1434030219089-0b0ac31eec0d?auto=format&fit=crop&w=1600&q=80',
            ],
            'email-sequences' => [
                'title' => 'Email Sequences',
                'summary' => 'Welcome, nurture, and launch flows with clear CTAs.',
                'body' => 'Sequences ship with subject lines, preview text, and revision round tracking.',
                'image' => 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?auto=format&fit=crop&w=1600&q=80',
            ],
            'brand-voice-guide' => [
                'title' => 'Brand Voice Guide',
                'summary' => 'Tone, banned phrases, and example lines for your team.',
                'body' => 'Guides keep freelancers and in-house writers aligned without rewriting everything.',
                'image' => 'https://images.unsplash.com/photo-1471107340929-a87cd0f5b5f3?auto=format&fit=crop&w=1600&q=80',
            ],
            'landing-pages' => [
                'title' => 'Landing Pages',
                'summary' => 'Offer-focused pages for campaigns and paid traffic.',
                'body' => 'We pair headline tests with proof blocks so launch teams can iterate.',
                'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80',
            ],
            'retainer-hours' => [
                'title' => 'Retainer Hours',
                'summary' => 'Monthly copy capacity with priority queue.',
                'body' => 'Ideal for brands that need steady drafts without re-scoping every week.',
                'image' => 'https://images.unsplash.com/photo-1501504905252-473c47e087f8?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
