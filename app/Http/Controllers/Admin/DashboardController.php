<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $recipients = \App\Models\Recipient::with(['category'])->get();

        $category_stats = \App\Models\RecipientCategory::withCount('recipients')
            ->get()
            ->map(function($category) use ($recipients) {
                // Calculate total realization for this category based on total_individu
                $category->total_realisasi = $recipients->where('recipient_category_id', $category->id)
                    ->sum('total_individu');
                return $category;
            });

        $stats = [
            'total_penerima' => $recipients->count(),
            'total_sasaran' => $recipients->sum('total_individu'),
            'total_realisasi' => $category_stats->sum('total_realisasi'),
            'total_menu' => \App\Models\Menu::count(),
            'total_testimoni' => \App\Models\Testimonial::count(),
            'testimoni_pending' => \App\Models\Testimonial::where('status', 'pending')->count(),
            'total_post' => \App\Models\Post::count(),
        ];

        return view('admin.dashboard', compact('stats', 'category_stats'));
    }
}
