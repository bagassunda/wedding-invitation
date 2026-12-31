<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PricingPackage;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;

class TestimonialController extends Controller
{
    /**
     * Display a listing of client testimonials for admin moderation.
     */
    public function index(Request $request)
    {
        $packages = PricingPackage::orderBy('order_position')->orderBy('id')->get();
        $status = $request->input('status', 'all');

        try {
            if (! Schema::hasTable('testimonials')) {
                $testimonials = new LengthAwarePaginator([], 0, 15);
                $stats = [
                    'total' => 0,
                    'approved' => 0,
                    'pending' => 0,
                    'featured' => 0,
                ];

                return view('admin.testimonials.index', compact('testimonials', 'stats', 'status', 'packages'));
            }

            $query = Testimonial::query();

            if ($status === 'pending') {
                $query->where('is_approved', false);
            } elseif ($status === 'approved') {
                $query->where('is_approved', true);
            } elseif ($status === 'featured') {
                $query->where('is_featured', true);
            }

            if ($request->filled('q')) {
                $q = $request->input('q');
                $query->where(function ($sub) use ($q) {
                    $sub->where('names', 'like', "%{$q}%")
                        ->orWhere('wedding_city', 'like', "%{$q}%")
                        ->orWhere('message', 'like', "%{$q}%")
                        ->orWhere('package_used', 'like', "%{$q}%");
                });
            }

            $testimonials = $query->orderByDesc('is_featured')->latest()->paginate(15)->withQueryString();

            $stats = [
                'total' => Testimonial::count(),
                'approved' => Testimonial::where('is_approved', true)->count(),
                'pending' => Testimonial::where('is_approved', false)->count(),
                'featured' => Testimonial::where('is_featured', true)->count(),
            ];
        } catch (\Throwable $e) {
            $testimonials = new LengthAwarePaginator([], 0, 15);
            $stats = [
                'total' => 0,
                'approved' => 0,
                'pending' => 0,
                'featured' => 0,
            ];
        }

        return view('admin.testimonials.index', compact('testimonials', 'stats', 'status', 'packages'));
    }

    /**
     * Store a newly created testimonial (Admin Manual Entry).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'names' => 'required|string|max:255',
            'wedding_city' => 'nullable|string|max:255',
            'package_used' => 'nullable|string|max:100',
            'rating' => 'required|integer|min:1|max:5',
            'message' => 'required|string|max:1000',
            'avatar_initials' => 'nullable|string|max:10',
            'is_approved' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
        ]);

        $validated['is_approved'] = $request->boolean('is_approved');
        $validated['is_featured'] = $request->boolean('is_featured');

        Testimonial::create($validated);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimoni klien berhasil ditambahkan!');
    }

    /**
     * Update the specified testimonial.
     */
    public function update(Request $request, Testimonial $testimonial)
    {
        $validated = $request->validate([
            'names' => 'required|string|max:255',
            'wedding_city' => 'nullable|string|max:255',
            'package_used' => 'nullable|string|max:100',
            'rating' => 'required|integer|min:1|max:5',
            'message' => 'required|string|max:1000',
            'avatar_initials' => 'nullable|string|max:10',
            'is_approved' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
        ]);

        $validated['is_approved'] = $request->boolean('is_approved');
        $validated['is_featured'] = $request->boolean('is_featured');

        $testimonial->update($validated);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimoni berhasil diperbarui!');
    }

    /**
     * Toggle testimonial approval status.
     */
    public function toggleApproval(Testimonial $testimonial)
    {
        $testimonial->update([
            'is_approved' => ! $testimonial->is_approved,
        ]);

        $statusText = $testimonial->is_approved ? 'disetujui & ditampilkan di web' : 'disembunyikan (pending)';

        return back()->with('success', "Status testimoni '{$testimonial->names}' berhasil diubah menjadi {$statusText}.");
    }

    /**
     * Toggle testimonial featured highlight status.
     */
    public function toggleFeatured(Testimonial $testimonial)
    {
        $testimonial->update([
            'is_featured' => ! $testimonial->is_featured,
        ]);

        $statusText = $testimonial->is_featured ? 'dijadikan sorotan utama' : 'dihapus dari sorotan utama';

        return back()->with('success', "Testimoni '{$testimonial->names}' berhasil {$statusText}.");
    }

    /**
     * Remove the specified testimonial.
     */
    public function destroy(Testimonial $testimonial)
    {
        $names = $testimonial->names;
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')->with('success', "Testimoni dari '{$names}' berhasil dihapus.");
    }
}
