<?php

namespace App\Http\Controllers;

use App\Models\Drink;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DrinkController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => 'nullable|string|max:100',
            'type' => ['nullable', Rule::in(Drink::TYPES)],
            'rating' => 'nullable|integer|between:1,5',
            'sort' => 'nullable|in:newest,oldest,best',
        ]);

        $query = Drink::where('user_id', $request->user()->id)
            ->when($filters['q'] ?? null, fn ($query, $q) => $query->where('name', 'like', "%{$q}%"))
            ->when($filters['type'] ?? null, fn ($query, $type) => $query->where('type', $type))
            ->when($filters['rating'] ?? null, fn ($query, $rating) => $query->where('rating', '>=', $rating));

        match ($filters['sort'] ?? 'newest') {
            'oldest' => $query->oldest('tasted_at'),
            'best' => $query->orderByDesc('rating')->latest('tasted_at'),
            default => $query->latest('tasted_at'),
        };

        return view('drinks.index', [
            'drinks' => $query->simplePaginate(10)->withQueryString(),
            'filters' => $filters,
        ]);
    }

    public function create()
    {
        return view('drinks.form', ['drink' => new Drink(['tasted_at' => today()])]);
    }

    public function store(Request $request)
    {
        Drink::create($this->validated($request) + ['user_id' => $request->user()->id]);

        return redirect()->route('drinks.index')->with('status', 'Nápoj byl přidán.');
    }

    public function edit(Request $request, Drink $drink)
    {
        $this->checkOwner($request, $drink);

        return view('drinks.form', ['drink' => $drink]);
    }

    public function update(Request $request, Drink $drink)
    {
        $this->checkOwner($request, $drink);
        $drink->update($this->validated($request));

        return redirect()->route('drinks.index')->with('status', 'Změny byly uloženy.');
    }

    public function destroy(Request $request, Drink $drink)
    {
        $this->checkOwner($request, $drink);
        $drink->delete();

        return redirect()->route('drinks.index')->with('status', 'Nápoj byl smazán.');
    }

    private function checkOwner(Request $request, Drink $drink): void
    {
        abort_unless((int) $drink->user_id === (int) $request->user()->id, 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'type' => ['required', Rule::in(Drink::TYPES)],
            'rating' => 'required|integer|between:1,5',
            'tasted_at' => 'required|date|before_or_equal:today',
            'note' => 'nullable|string|max:2000',
        ]);
    }
}
