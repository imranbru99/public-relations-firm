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

        return back()->with('success', 'Thanks! Signalcraft will follow up within one business day.');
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
            'media-relations' => [
                'title' => 'Media Relations',
                'summary' => 'Ongoing desks with pitch logs and weekly coverage notes.',
                'body' => 'Signalcraft maintains reporter lists, pitch cadence, and hit tracking on the campaign card.',
                'image' => 'https://images.unsplash.com/photo-1556761175-4b46a572b786?auto=format&fit=crop&w=1600&q=80',
            ],
            'launch-campaign' => [
                'title' => 'Launch Campaign',
                'summary' => 'Time-boxed launch narratives with embargo plans and assets.',
                'body' => 'Launch sprints include media kits, spokesperson prep, and day-of runbooks.',
                'image' => 'https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1600&q=80',
            ],
            'crisis-communications' => [
                'title' => 'Crisis Communications',
                'summary' => 'On-call retainers with holding statements and escalation maps.',
                'body' => 'Crisis desks log every draft and decision so legal and leadership stay aligned.',
                'image' => 'https://images.unsplash.com/photo-1492724441997-5dc865305da7?auto=format&fit=crop&w=1600&q=80',
            ],
            'thought-leadership' => [
                'title' => 'Thought Leadership',
                'summary' => 'Bylines, podcast bookings, and speaking pipelines.',
                'body' => 'Thought-leadership desks pair story angles with realistic desk targets.',
                'image' => 'https://images.unsplash.com/photo-1432888498266-38ffec0b7e3d?auto=format&fit=crop&w=1600&q=80',
            ],
            'influencer-coordination' => [
                'title' => 'Influencer Coordination',
                'summary' => 'Creator briefs and disclosure-ready campaign notes.',
                'body' => 'Influencer work shares the same narrative brief as earned media.',
                'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1600&q=80',
            ],
            'narrative-workshop' => [
                'title' => 'Narrative Workshop',
                'summary' => 'Half-day sessions that lock brand story and proof points.',
                'body' => 'Workshops leave a one-pager your team can reuse for sales and PR.',
                'image' => 'https://images.unsplash.com/photo-1475721027785-f74eccf877e2?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
