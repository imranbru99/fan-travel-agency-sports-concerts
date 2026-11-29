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

        return back()->with('success', 'Thanks! Roarcrowd will follow up within one business day.');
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
            'fan-travel-brief' => [
                'title' => 'Fan Travel Brief',
                'summary' => 'Event type, headcount, and budget.',
                'body' => 'Roarcrowd stores seat preferences and the first hotel hold on one board.',
                'image' => 'https://images.unsplash.com/photo-1459749411175-047df1506169?auto=format&fit=crop&w=1600&q=80',
            ],
            'sports-away-package' => [
                'title' => 'Sports Away Package',
                'summary' => 'Away games with lodging and transit.',
                'body' => 'Sports jobs publish gate times and meetup points.',
                'image' => 'https://images.unsplash.com/photo-1487180144351-b8472da7d491?auto=format&fit=crop&w=1600&q=80',
            ],
            'concert-city-stack' => [
                'title' => 'Concert City Stack',
                'summary' => 'Show nights with walkable stays.',
                'body' => 'Concert jobs attach venue notes and transfer windows.',
                'image' => 'https://images.unsplash.com/photo-1506157786151-b8491531f063?auto=format&fit=crop&w=1600&q=80',
            ],
            'ticket-hotel-bundle' => [
                'title' => 'Ticket-Hotel Bundle',
                'summary' => 'Seats and rooms in one deposit plan.',
                'body' => 'Bundle jobs store allotments and cutoff dates.',
                'image' => 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?auto=format&fit=crop&w=1600&q=80',
            ],
            'group-meetup-desk' => [
                'title' => 'Group Meetup Desk',
                'summary' => 'Crew assembly and photo plans.',
                'body' => 'Meetup jobs publish locations and rain backups.',
                'image' => 'https://images.unsplash.com/photo-1524368536910-94bf50428285?auto=format&fit=crop&w=1600&q=80',
            ],
            'trip-week-support' => [
                'title' => 'Trip-Week Support',
                'summary' => 'Day-of changes with status boards.',
                'body' => 'Support jobs flag urgency and the next supplier callback.',
                'image' => 'https://images.unsplash.com/photo-1598974357801-cbca100e65e3?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
