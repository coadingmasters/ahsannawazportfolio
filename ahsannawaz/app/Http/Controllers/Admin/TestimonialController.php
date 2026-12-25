<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TestimonialController extends Controller
{
    public function index(Request $request)
    {
        return $this->board($request);
    }

    public function create(Request $request)
    {
        return $this->board($request);
    }

    public function edit(Request $request, Testimonial $testimonial)
    {
        return $this->board($request, $testimonial);
    }

    /** The list, the numbers and the form are one page. Without a testimonial the form is empty. */
    private function board(Request $request, ?Testimonial $testimonial = null)
    {
        $all = Testimonial::ordered()->get();

        return view('admin.testimonials.index', [
            'testimonial' => $testimonial,
            'all' => $all,
            'rows' => $all
                ->when($request->query('source'), fn ($rows, $key) => $rows->filter(fn ($row) => Str::lower((string) $row->source) === $key))
                ->when($request->query('state'), fn ($rows, $key) => $rows->where('is_active', $key === 'shown')),
        ]);
    }

    /** The new order after rows were dragged. Rows that are not on the page keep their place. */
    public function order(Request $request)
    {
        $ids = $request->validate(['ids' => 'required|array', 'ids.*' => 'integer|distinct|exists:testimonials,id'])['ids'];
        $order = Testimonial::ordered()->pluck('id');
        $places = $order->filter(fn ($id) => in_array($id, $ids))->keys();
        $places->each(fn ($place, $i) => $order[$place] = (int) $ids[$i]);

        DB::transaction(fn () => $order->each(fn ($id, $i) => Testimonial::whereKey($id)->update(['sort_order' => $i + 1])));

        return response()->json(['ok' => true]);
    }

    public function store(Request $request)
    {
        $testimonial = Testimonial::create($this->read($request) + ['sort_order' => Testimonial::max('sort_order') + 1]);

        return redirect()->route('admin.testimonials.index')
            ->with('success', $testimonial->is_active ? 'The review is on your homepage now.' : 'The review is saved. It is hidden until you switch it on.');
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $old = $testimonial->avatar;
        $testimonial->update($this->read($request, $testimonial));

        if ($old && $old !== $testimonial->avatar) {
            Storage::disk('public')->delete($old);
        }

        return redirect()->route('admin.testimonials.index')->with('success', 'The review is saved.');
    }

    public function destroy(Testimonial $testimonial)
    {
        if ($testimonial->avatar) {
            Storage::disk('public')->delete($testimonial->avatar);
        }
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')->with('success', 'The review is deleted.');
    }

    public function toggleActive(Testimonial $testimonial)
    {
        $testimonial->update(['is_active' => ! $testimonial->is_active]);

        return response()->json(['is_active' => $testimonial->is_active]);
    }

    private function read(Request $request, ?Testimonial $testimonial = null): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'role' => 'nullable|string|max:120',
            'company' => 'nullable|string|max:120',
            'project' => 'nullable|string|max:80',
            'quote' => 'required|string|max:1000',
            'rating' => 'required|integer|min:1|max:5',
            'source' => ['required', Rule::in(array_keys(config('testimonials.sources')))],
            'link' => 'nullable|url:https,http|max:500',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        unset($data['avatar']);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('testimonials', 'public');
        } elseif ($testimonial && $request->boolean('no_photo')) {
            $data['avatar'] = null;
        }

        return $data;
    }
}
