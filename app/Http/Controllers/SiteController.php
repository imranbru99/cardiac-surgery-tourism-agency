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

        return back()->with('success', 'Thanks! Myoraft will follow up within one business day.');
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
            'cardiology-brief' => [
                'title' => 'Cardiology Brief',
                'summary' => 'Goals, imaging, and companions.',
                'body' => 'Myoraft stores clinic windows and the first aftercare hold on one board.',
                'image' => 'https://images.unsplash.com/photo-1599643478517-5b6e4c75e8c5?auto=format&fit=crop&w=1600&q=80',
            ],
            'clinic-match-desk' => [
                'title' => 'Clinic Match Desk',
                'summary' => 'Clinics sequenced for the case.',
                'body' => 'Match jobs publish OR times and clearance notes.',
                'image' => 'https://images.unsplash.com/photo-1505118380757-91f785d2ba5d?auto=format&fit=crop&w=1600&q=80',
            ],
            'procedure-stack' => [
                'title' => 'Procedure Stack',
                'summary' => 'Days sequenced by recovery pace.',
                'body' => 'Procedure jobs store aftercare notes and schedule backups.',
                'image' => 'https://images.unsplash.com/photo-1505142468610-359e7d316be0?auto=format&fit=crop&w=1600&q=80',
            ],
            'records-packet-routing' => [
                'title' => 'Records Packet Routing',
                'summary' => 'Imaging, packs, and handoffs.',
                'body' => 'Records jobs publish delivery windows and inventory credits.',
                'image' => 'https://images.unsplash.com/photo-1520250265492-8b4653f88ae4?auto=format&fit=crop&w=1600&q=80',
            ],
            'recovery-lodging' => [
                'title' => 'Recovery Lodging',
                'summary' => 'Hotel and clinic windows.',
                'body' => 'Lodging jobs attach maps and quiet-room holds.',
                'image' => 'https://images.unsplash.com/photo-1501426026826-31c667bdf23d?auto=format&fit=crop&w=1600&q=80',
            ],
            'aftercare-week-support' => [
                'title' => 'Aftercare-Week Support',
                'summary' => 'Day-of changes with status boards.',
                'body' => 'Support jobs flag urgency and the next coordinator callback.',
                'image' => 'https://images.unsplash.com/photo-1524492412937-b28074a5d7da?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
