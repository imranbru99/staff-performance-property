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

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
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
            'record' => [
                'title' => 'Staff Performance Property',
                'category' => 'Real estate',
                'blurb' => 'Property code, Address, Available, Keys ready, Property note, Reference',
                'body' => 'Beacontable records Staff Performance Property for Staff Performance Property in Dublin.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Staff Performance Property',
                'category' => 'Real estate',
                'blurb' => 'Account, Contact, Customer since, Quantity, Tax, Condition',
                'body' => 'Beacontable records Accounts · Staff Performance Property for Staff Performance Property in Dublin.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Beacontable',
                'category' => 'Real estate',
                'blurb' => 'Currency, Late fee, Money note, Net, Money state, Receipt sent',
                'body' => 'Beacontable records Money · Beacontable for Staff Performance Property in Dublin.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Dublin',
                'category' => 'Real estate',
                'blurb' => 'Skill, Overtime ok, Emergency contact, Language, Hired, Hours this week',
                'body' => 'Beacontable records Crew · Dublin for Staff Performance Property in Dublin.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Staff Performance Property',
                'category' => 'Real estate',
                'blurb' => 'Ships from, Supply note, Tax number, Lead days, Minimum order, Contract until',
                'body' => 'Beacontable records Suppliers · Staff Performance Property for Staff Performance Property in Dublin.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Beacontable',
                'category' => 'Real estate',
                'blurb' => 'Witness, Minutes, Cost impact, Visible to the team, Extra note, Closed',
                'body' => 'Beacontable records Diary · Beacontable for Staff Performance Property in Dublin.',
                'image' => '',
            ],
        ];
    }
}
