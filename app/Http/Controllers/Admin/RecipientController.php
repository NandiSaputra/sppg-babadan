<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Recipient;
use App\Models\RecipientCategory;
use Illuminate\Support\Facades\DB;

class RecipientController extends Controller
{
    public function index(Request $request)
    {
        $query = Recipient::with(['category']);

        // Search by name
        if ($request->has('search') && $request->search != '') {
            $query->where('nama_penerima', 'like', '%' . $request->search . '%');
        }

        // Filter by category
        if ($request->has('category') && $request->category != '') {
            $query->where('recipient_category_id', $request->category);
        }

        // Clone query for totals AFTER filters but BEFORE pagination
        $totalsQuery = clone $query;
        
        // Total Sasaran (Sum of all individual categories)
        $total_sasaran = $totalsQuery->sum(DB::raw('jumlah_siswa + jumlah_guru + jumlah_tendik + jumlah_lainnya'));

        $recipients = $query->latest('updated_at')->paginate(10)->withQueryString();
        $categories = RecipientCategory::all();

        return view('admin.recipients.index', compact('recipients', 'categories', 'total_sasaran'));
    }

    public function create()
    {
        $categories = RecipientCategory::all();
        return view('admin.recipients.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_penerima' => 'required|string|max:255',
            'recipient_category_id' => 'required|exists:recipient_categories,id',
            'jumlah_siswa' => 'nullable|integer|min:0',
            'jumlah_guru' => 'nullable|integer|min:0',
            'jumlah_tendik' => 'nullable|integer|min:0',
            'jumlah_lainnya' => 'nullable|integer|min:0',
            'jumlah_kategori' => 'nullable|integer|min:0',
        ]);

        // Create recipient
        $jumlahLainnya = ($validated['jumlah_kategori'] ?? 0) > 0 ? $validated['jumlah_kategori'] : ($validated['jumlah_lainnya'] ?? 0);
        
        Recipient::create([
            'nama_penerima' => $validated['nama_penerima'],
            'recipient_category_id' => $validated['recipient_category_id'],
            'jumlah_siswa' => $validated['jumlah_siswa'] ?? 0,
            'jumlah_guru' => $validated['jumlah_guru'] ?? 0,
            'jumlah_tendik' => $validated['jumlah_tendik'] ?? 0,
            'jumlah_lainnya' => $jumlahLainnya,
        ]);

        return redirect()->route('admin.recipients.index')->with('success', 'Penerima berhasil ditambahkan.');
    }

    public function edit(Recipient $recipient)
    {
        $categories = RecipientCategory::all();
        return view('admin.recipients.edit', compact('recipient', 'categories'));
    }

    public function update(Request $request, Recipient $recipient)
    {
        $validated = $request->validate([
            'nama_penerima' => 'required|string|max:255',
            'recipient_category_id' => 'required|exists:recipient_categories,id',
            'jumlah_siswa' => 'nullable|integer|min:0',
            'jumlah_guru' => 'nullable|integer|min:0',
            'jumlah_tendik' => 'nullable|integer|min:0',
            'jumlah_lainnya' => 'nullable|integer|min:0',
            'jumlah_kategori' => 'nullable|integer|min:0',
        ]);

        // Update recipient basic info
        $jumlahLainnya = ($validated['jumlah_kategori'] ?? 0) > 0 ? $validated['jumlah_kategori'] : ($validated['jumlah_lainnya'] ?? 0);

        $recipient->update([
            'nama_penerima' => $validated['nama_penerima'],
            'recipient_category_id' => $validated['recipient_category_id'],
            'jumlah_siswa' => $validated['jumlah_siswa'] ?? 0,
            'jumlah_guru' => $validated['jumlah_guru'] ?? 0,
            'jumlah_tendik' => $validated['jumlah_tendik'] ?? 0,
            'jumlah_lainnya' => $jumlahLainnya,
        ]);

        return redirect()->route('admin.recipients.index')->with('success', 'Penerima berhasil diperbarui.');
    }

    public function destroy(Recipient $recipient)
    {
        $recipient->delete();
        return redirect()->route('admin.recipients.index')->with('success', 'Penerima berhasil dihapus.');
    }
}
