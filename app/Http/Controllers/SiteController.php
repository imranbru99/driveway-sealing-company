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

        return back()->with('success', 'Thanks! PitchLine will follow up within one business day.');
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
            'residential-sealcoating' => [
                'title' => 'Residential Sealcoating',
                'summary' => 'Two-coat coal-tar or asphalt emulsion systems that restore deep black curb appeal.',
                'body' => 'PitchLine edges weeds, scrub oil spots, fill cracks, and apply two even coats of commercial-grade sealer. We schedule around Ohio weather so the film cures before rain — typically ready for foot traffic overnight and vehicles the next day.',
                'image' => 'https://images.unsplash.com/photo-1570129477492-45c003edd2be?auto=format&fit=crop&w=1600&q=80',
            ],
            'crack-filling' => [
                'title' => 'Crack Filling',
                'summary' => 'Hot rubberized crack fill that blocks water before freeze-thaw damage spreads.',
                'body' => 'We clean and dry cracks, then fill with rubberized asphalt that flexes with Central Ohio winters. Sealing over open cracks is a wasted coat — crack fill is the first line of defense.',
                'image' => 'https://images.unsplash.com/photo-1504309092620-e3ed876d9b7f?auto=format&fit=crop&w=1600&q=80',
            ],
            'commercial-lots' => [
                'title' => 'Commercial Lot Sealcoating',
                'summary' => 'Phased sealcoating for offices, clinics, and retail pads with striping coordination.',
                'body' => 'We phase work by stall banks so tenants keep access, coordinate restriping, and document material lots for property managers who need clean invoices.',
                'image' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1600&q=80',
            ],
            'oil-spot-prep' => [
                'title' => 'Oil Spot Prep',
                'summary' => 'Degrease and prime oil-stained asphalt so sealer bonds instead of peeling.',
                'body' => 'Oil prevents adhesion. PitchLine scrubbers, primers, and spot treatments prepare stained areas before sealcoating — especially under garage aprons and dumpster pads.',
                'image' => 'https://images.unsplash.com/photo-1605276374104-dee2afd513a2?auto=format&fit=crop&w=1600&q=80',
            ],
            'hoa-streets' => [
                'title' => 'HOA Street Sealing',
                'summary' => 'Neighborhood street and alley sealcoating with resident notice plans.',
                'body' => 'We work with HOA boards on staging, door hangers, and weather windows so private streets get a uniform finish without chaos at the cul-de-sac.',
                'image' => 'https://images.unsplash.com/photo-1449844908441-88298767f95a?auto=format&fit=crop&w=1600&q=80',
            ],
            'asphalt-patching' => [
                'title' => 'Asphalt Patching',
                'summary' => 'Cold and hot patch repairs for potholes and failed edge areas before sealing.',
                'body' => 'Alligator sections and potholes need patch first. We cut square, compact, and level so the new seal sits on sound pavement — not over voids waiting to fail.',
                'image' => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
