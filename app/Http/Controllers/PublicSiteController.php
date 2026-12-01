<?php

namespace App\Http\Controllers;

use App\Models\ArtWork;
use App\Models\Page;
use App\Models\SiteResource;
use Illuminate\View\View;

class PublicSiteController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'page' => $this->page('home'),
            'featuredResources' => SiteResource::published()->latest('published_at')->take(1)->get(),
            'heroArtworks' => ArtWork::published()->ordered()->take(3)->get(),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', ['page' => $this->page('about-anowara')]);
    }

    public function artTherapy(): View
    {
        return view('pages.standard', ['page' => $this->page('art-therapy')]);
    }

    public function neurodiversity(): View
    {
        return view('pages.standard', ['page' => $this->page('neurodiversity')]);
    }

    public function myArt(): View
    {
        return view('pages.my-art', [
            'page' => $this->page('my-art'),
            'artworks' => ArtWork::published()->ordered()->get(),
        ]);
    }

    public function resources(): View
    {
        return view('pages.resources', [
            'page' => $this->page('resources'),
            'resources' => SiteResource::published()->latest('published_at')->get(),
        ]);
    }

    public function contact(): View
    {
        return view('pages.contact', ['page' => $this->page('contact')]);
    }

    private function page(string $slug): Page
    {
        return Page::query()->published()->with('sections')->where('slug', $slug)->firstOrFail();
    }
}
