<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Recipient;
use App\Models\RecipientCategory;
use App\Models\Menu;
use App\Models\Gallery;
use App\Models\Testimonial;
use App\Models\Post;

class LandingController extends Controller
{
    public function index()
    {
        $recipients = Recipient::with(['category'])->get();

        $total_penerima = $recipients->sum('total_individu');

        $stats = [
            'total_penerima_data' => $recipients->count(),
            'total_sasaran' => $total_penerima,
            'total_realisasi' => $total_penerima,
            'total_porsi' => $total_penerima * 22, // porsi per bulan
        ];

        $category_stats = RecipientCategory::withCount('recipients')
            ->get()
            ->map(function($category) use ($recipients) {
                $category->total_penerima = $recipients->where('recipient_category_id', $category->id)
                    ->sum('total_individu');
                return $category;
            });

        $settings = \App\Models\Setting::pluck('value', 'key');

        // Get daily rotating menus - one per category
        // Fetch categories dynamically from the database
        $categories = RecipientCategory::pluck('name');
        
        $menus = collect();
        $today = now()->toDateString(); // Get today's date (Y-m-d format)
        
        foreach ($categories as $category) {
            // Get menu for today's date and specific category
            $todayMenu = Menu::where('kategori', $category)
                ->whereDate('tanggal_menu', $today)
                ->first();
            
            if ($todayMenu) {
                $menus->push($todayMenu);
            }
        }
        $galleries = Gallery::latest()->take(9)->get();
        $testimonials = Testimonial::where('status', 'approved')->latest()->take(10)->get();
        $posts = Post::latest()->take(3)->get();

        $paginatedRecipients = Recipient::with(['category'])->latest('updated_at')->paginate(5);

        return view('welcome', compact('stats', 'category_stats', 'settings', 'menus', 'galleries', 'testimonials', 'posts', 'paginatedRecipients', 'categories'));
    }

    public function postsIndex()
    {
        $settings = \App\Models\Setting::pluck('value', 'key');
        $posts = Post::latest()->simplePaginate(9);
        
        return view('posts.index', compact('posts', 'settings'));
    }

    public function show(Post $post)
    {
        $settings = \App\Models\Setting::pluck('value', 'key');
        $recent_posts = Post::where('id', '!=', $post->id)->latest()->take(5)->get();
        
        return view('posts.show', compact('post', 'settings', 'recent_posts'));
    }
}
