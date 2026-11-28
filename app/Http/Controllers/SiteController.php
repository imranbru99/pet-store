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

        return back()->with('success', 'Thanks! Wagledger will follow up within one business day.');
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
            'pet-floor-retail' => [
                'title' => 'Pet Floor Retail',
                'summary' => 'Guided shopping for food, treats, and gear with stock checks.',
                'body' => 'Wagledger staff confirm on-hand bags and note compatible treats so diet plans stay consistent.',
                'image' => 'https://images.unsplash.com/photo-1583337130417-3346a1be7dee?auto=format&fit=crop&w=1600&q=80',
            ],
            'nutrition-desk' => [
                'title' => 'Nutrition Desk',
                'summary' => 'Diet transition plans with protein and calorie notes.',
                'body' => 'Nutrition desks document current food, target bag, and transition days so tummies are not shocked overnight.',
                'image' => 'https://images.unsplash.com/photo-1450778869180-41d0601e046e?auto=format&fit=crop&w=1600&q=80',
            ],
            'enrichment-desk' => [
                'title' => 'Enrichment Desk',
                'summary' => 'Puzzle toys and chews matched to energy level and chew strength.',
                'body' => 'Enrichment picks reduce boredom shredding — we match toys to the dog in front of us, not the display.',
                'image' => 'https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=1600&q=80',
            ],
            'grooming-visit' => [
                'title' => 'Grooming Visit',
                'summary' => 'Bath, brush, and trim appointments with coat notes.',
                'body' => 'Groom visits store coat type, sensitivity notes, and pickup windows on the appointment record.',
                'image' => 'https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?auto=format&fit=crop&w=1600&q=80',
            ],
            'special-diet-order' => [
                'title' => 'Special Diet Order',
                'summary' => 'Prescription-adjacent and limited-ingredient bags ordered with ETA.',
                'body' => 'Special diets include vendor ETAs and hold tags so sensitive pets are not left without a bridge bag.',
                'image' => 'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1600&q=80',
            ],
            'bag-hold-autoship' => [
                'title' => 'Bag Hold / Auto-Ship',
                'summary' => 'Repeating bag holds with pickup reminders.',
                'body' => 'Auto-ship style holds keep favorite SKUs reserved and invoiced on a cadence pet parents can trust.',
                'image' => 'https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
