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

        return back()->with('success', 'Thanks! Steadystride will follow up within one business day.');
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
            'balance-lab' => [
                'title' => 'Balance Lab',
                'summary' => 'Fall-prevention drills with coach spotting.',
                'body' => 'Balance labs train stance, weight shifts, and recovery steps in a supervised room.',
                'image' => 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1600&q=80',
            ],
            'chair-strength' => [
                'title' => 'Chair Strength',
                'summary' => 'Seated and stand options for functional power.',
                'body' => 'Chair strength builds legs, core, and grip with scalable resistance.',
                'image' => 'https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=1600&q=80',
            ],
            'mobility-flow' => [
                'title' => 'Mobility Flow',
                'summary' => 'Gentle range-of-motion sequences.',
                'body' => 'Mobility flows prioritize joints and breathing without floor-only expectations.',
                'image' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1600&q=80',
            ],
            'walking-club' => [
                'title' => 'Walking Club',
                'summary' => 'Neighborhood walks with pace options.',
                'body' => 'Walking clubs include warm-ups, route choices, and cool-downs for mixed abilities.',
                'image' => 'https://images.unsplash.com/photo-1476480862126-209bfaa8edc8?auto=format&fit=crop&w=1600&q=80',
            ],
            'caregiver-partner-session' => [
                'title' => 'Caregiver Partner Session',
                'summary' => 'Member + caregiver coaching together.',
                'body' => 'Partner sessions teach safe spotting and home exercise carryover.',
                'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1600&q=80',
            ],
            'home-visit-assessment' => [
                'title' => 'Home Visit Assessment',
                'summary' => 'In-home mobility and safety review.',
                'body' => 'Assessments note furniture paths, transfer needs, and starter exercise plans.',
                'image' => 'https://images.unsplash.com/photo-1581579438747-1dc4a2b3f0d0?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}