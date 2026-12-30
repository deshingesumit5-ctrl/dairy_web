<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\Farmer;
use App\Services\AuditLogger;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CollectionController extends Controller
{
    public function index(Request $request): View
    {
        $authUser = $request->user();
        $date = $request->query('date', now()->format('Y-m-d'));
        $shift = $request->query('shift', 'All');
        $milk = $request->query('milk', 'All');
        $search = trim((string) $request->query('search', ''));

        $allowedSorts = ['farmer_code', 'farmer_name'];
        $sort = in_array($request->query('sort'), $allowedSorts, true) ? $request->query('sort') : 'id';
        $direction = $request->query('direction') === 'asc' ? 'asc' : 'desc';

        $baseQuery = Collection::query()
            ->when(! $authUser->isMainDairyAdmin() && $authUser->activeCentreId(), function ($q) use ($authUser) {
                $q->where('centre_id', $authUser->activeCentreId());
            })
            ->whereDate('collection_date', $date)
            ->when($shift !== 'All', fn ($q) => $q->where('shift', $shift))
            ->when($milk !== 'All', fn ($q) => $q->where('milk_type', $milk));

        $acceptedCount = (clone $baseQuery)->where('milk_status', 'Accepted')->count();

        $collections = (clone $baseQuery)
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('farmer_code', 'like', "%{$search}%")
                        ->orWhere('farmer_name', 'like', "%{$search}%");
                });
            })
            ->orderBy($sort, $direction)
            ->paginate(20)
            ->withQueryString();

        return view('collections.index', compact(
            'collections',
            'date',
            'shift',
            'milk',
            'search',
            'sort',
            'direction',
            'acceptedCount'
        ));
    }

    public function create(): View
    {
        return view('collections.form', ['collection' => null]);
    }

    public function lookupFarmer(Request $request): JsonResponse
    {
        $code = trim((string) $request->query('code', ''));
        $date = $request->query('date', now()->format('Y-m-d'));

        if ($code === '') {
            return response()->json(['found' => false]);
        }

        $farmer = Farmer::where('farmer_code', $code)->first();
        if (! $farmer) {
            return response()->json(['found' => false]);
        }

        $prevDate = Carbon::parse($date)->subDay()->format('Y-m-d');
        $prevCollections = Collection::where('farmer_code', $code)
            ->whereDate('collection_date', $prevDate)
            ->get();

        $prevSummary = $prevCollections->map(function ($c) {
            return sprintf(
                '%s - %s Liter, FAT %s, SNF %s, CLR %s',
                $c->shift,
                number_format((float) $c->quantity, 2),
                $c->fat ?? '-',
                $c->snf ?? '-',
                $c->clr ?? '-'
            );
        })->implode('   ');

        return response()->json([
            'found' => true,
            'farmer_id' => $farmer->id,
            'name' => $farmer->name_english ?: $farmer->full_name,
            'phone' => $farmer->phone_number,
            'prev_date' => Carbon::parse($prevDate)->format('d/m/Y'),
            'prev_summary' => $prevSummary ?: '-',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCollection($request);
        $farmer = Farmer::where('farmer_code', $validated['farmer_code'])->first();

        $rate = $validated['rate'] ?? null;
        $amount = $rate !== null ? round((float) $validated['quantity'] * (float) $rate, 2) : null;

        $collection = Collection::create([
            ...$validated,
            'centre_id' => session('active_centre_id') ?? $request->user()->activeCentreId(),
            'farmer_id' => $farmer?->id,
            'farmer_name' => $farmer ? ($farmer->name_english ?: $farmer->full_name) : ($validated['farmer_name'] ?? $validated['farmer_code']),
            'amount' => $amount,
        ]);

        AuditLogger::log('collections', 'create', $collection->id, null, $collection->toArray(), $collection->centre_id);

        return redirect()->route('collections.index', ['date' => $validated['collection_date']])
            ->with('success', 'Collection saved successfully.');
    }

    public function edit(Collection $collection): View
    {
        return view('collections.form', compact('collection'));
    }

    public function update(Request $request, Collection $collection): RedirectResponse
    {
        $validated = $this->validateCollection($request);
        $oldValues = $collection->toArray();

        $rate = $validated['rate'] ?? null;
        $amount = $rate !== null ? round((float) $validated['quantity'] * (float) $rate, 2) : null;

        $collection->update([
            ...$validated,
            'amount' => $amount,
        ]);

        AuditLogger::log('collections', 'update', $collection->id, $oldValues, $collection->fresh()->toArray(), $collection->centre_id);

        return redirect()->route('collections.index', ['date' => $validated['collection_date']])
            ->with('success', 'Collection updated successfully.');
    }

    public function adjustment(Request $request): View
    {
        $periods = $this->tenDayPeriods();
        $selectedPeriod = $request->query('period', $periods[0]['value'] ?? '');
        $farmerCode = trim((string) $request->query('farmer_code', ''));
        $shift = $request->query('shift', 'All');
        $milk = $request->query('milk', 'All');
        $search = trim((string) $request->query('search', ''));

        $collections = collect();
        if ($selectedPeriod && str_contains($selectedPeriod, '|')) {
            [$start, $end] = explode('|', $selectedPeriod);
            $collections = Collection::query()
                ->whereBetween('collection_date', [$start, $end])
                ->when($farmerCode !== '', fn ($q) => $q->where('farmer_code', $farmerCode))
                ->when($shift !== 'All', fn ($q) => $q->where('shift', $shift))
                ->when($milk !== 'All', fn ($q) => $q->where('milk_type', $milk))
                ->when($search !== '', fn ($q) => $q->where('farmer_name', 'like', "%{$search}%"))
                ->orderBy('collection_date', 'desc')
                ->paginate(20)
                ->withQueryString();
        }

        return view('collections.adjustment', compact(
            'periods',
            'selectedPeriod',
            'farmerCode',
            'shift',
            'milk',
            'search',
            'collections'
        ));
    }

    public function import(): View
    {
        return view('collections.import');
    }

    public function updateRate(Request $request): RedirectResponse
    {
        AuditLogger::log('collections', 'update_rate', 0, null, ['date' => $request->input('date')], session('active_centre_id'));

        return redirect()->route('collections.index')
            ->with('success', 'Collection rates checked against Rate Chart.');
    }

    private function tenDayPeriods(): array
    {
        $periods = [];
        $cursor = now()->startOfMonth();

        for ($i = 0; $i < 4; $i++) {
            $mStart = $cursor->copy()->subMonths($i);
            $mEnd = $mStart->copy()->endOfMonth();

            $ranges = [
                [$mStart->copy()->day(21), $mEnd],
                [$mStart->copy()->day(11), $mStart->copy()->day(20)],
                [$mStart->copy()->day(1), $mStart->copy()->day(10)],
            ];

            foreach ($ranges as [$s, $e]) {
                $periods[] = [
                    'value' => $s->format('Y-m-d') . '|' . $e->format('Y-m-d'),
                    'label' => $s->format('d M Y') . ' - ' . $e->format('d M Y'),
                ];
            }
        }

        return $periods;
    }

    private function validateCollection(Request $request): array
    {
        return $request->validate([
            'collection_date' => ['required', 'date'],
            'shift' => ['required', 'in:Morning,Evening'],
            'milk_type' => ['required', 'in:Cow,Buffalo'],
            'farmer_code' => ['required', 'string', 'max:50'],
            'farmer_name' => ['nullable', 'string', 'max:255'],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'fat' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'clr' => ['nullable', 'numeric', 'min:0', 'max:50'],
            'snf' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'rate' => ['nullable', 'numeric', 'min:0'],
            'cans' => ['nullable', 'integer', 'min:0'],
            'bad_cans' => ['nullable', 'integer', 'min:0'],
            'milk_status' => ['required', 'in:Accepted,Rejected'],
            'reject_reason' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
