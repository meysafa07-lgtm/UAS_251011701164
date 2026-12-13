<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CampaignController extends Controller
{
    public function home(Request $request)
    {
        $query = Campaign::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('id_campaign', 'like', "%{$search}%")
                  ->orWhere('nama_produk', 'like', "%{$search}%")
                  ->orWhere('platform', 'like', "%{$search}%");
            });
        }

        if ($request->filled('platform')) {
            $query->where('platform', $request->platform);
        }

        $campaigns = $query->latest()->get();
        $platforms = Campaign::select('platform')->distinct()->pluck('platform');

        return view('frontend.index', compact('campaigns', 'platforms'));
    }

    public function index()
    {
        $campaigns = Campaign::latest()->get();
        return view('campaigns.index', compact('campaigns'));
    }

    public function create()
    {
        return view('campaigns.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_campaign' => ['required', 'string', 'max:50', 'unique:campaigns,id_campaign'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_produk' => ['required', 'string', 'max:150'],
            'platform' => ['required', 'string', 'max:100'],
            'durasi' => ['required', 'string', 'max:100'],
            'biaya' => ['required', 'numeric', 'min:0'],
        ], [
            'id_campaign.required' => 'ID Campaign wajib diisi.',
            'id_campaign.unique' => 'ID Campaign sudah terdaftar.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'nama_produk.required' => 'Nama Produk wajib diisi.',
            'platform.required' => 'Platform wajib diisi.',
            'durasi.required' => 'Durasi wajib diisi.',
            'biaya.required' => 'Biaya wajib diisi.',
            'biaya.numeric' => 'Biaya harus berupa angka.',
            'biaya.min' => 'Biaya tidak boleh kurang dari 0.',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('campaigns', 'public');
        }

        Campaign::create($validated);

        return redirect()->route('campaigns.index')->with('success', 'Data campaign berhasil ditambahkan.');
    }

    public function edit(Campaign $campaign)
    {
        return view('campaigns.edit', compact('campaign'));
    }

    public function update(Request $request, Campaign $campaign)
    {
        $validated = $request->validate([
            'id_campaign' => ['required', 'string', 'max:50', 'unique:campaigns,id_campaign,' . $campaign->id],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_produk' => ['required', 'string', 'max:150'],
            'platform' => ['required', 'string', 'max:100'],
            'durasi' => ['required', 'string', 'max:100'],
            'biaya' => ['required', 'numeric', 'min:0'],
        ], [
            'id_campaign.required' => 'ID Campaign wajib diisi.',
            'id_campaign.unique' => 'ID Campaign sudah terdaftar.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'nama_produk.required' => 'Nama Produk wajib diisi.',
            'platform.required' => 'Platform wajib diisi.',
            'durasi.required' => 'Durasi wajib diisi.',
            'biaya.required' => 'Biaya wajib diisi.',
            'biaya.numeric' => 'Biaya harus berupa angka.',
            'biaya.min' => 'Biaya tidak boleh kurang dari 0.',
        ]);

        if ($request->hasFile('gambar')) {
            if ($campaign->gambar && Storage::disk('public')->exists($campaign->gambar)) {
                Storage::disk('public')->delete($campaign->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('campaigns', 'public');
        }

        $campaign->update($validated);

        return redirect()->route('campaigns.index')->with('success', 'Data campaign berhasil diperbarui.');
    }

    public function destroy(Campaign $campaign)
    {
        if ($campaign->gambar && Storage::disk('public')->exists($campaign->gambar)) {
            Storage::disk('public')->delete($campaign->gambar);
        }

        $campaign->delete();

        return redirect()->route('campaigns.index')->with('success', 'Data campaign berhasil dihapus.');
    }

    public function exportPdf()
    {
        $campaigns = Campaign::orderBy('id_campaign')->get();
        $totalBiaya = $campaigns->sum('biaya');

        $pdf = Pdf::loadView('campaigns.pdf', compact('campaigns', 'totalBiaya'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-campaign-iklan-251011701164.pdf');
    }
}