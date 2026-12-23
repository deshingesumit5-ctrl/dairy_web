@extends('layouts.app')

@section('title', 'Centre Feature Configuration - Shriraj Dairy')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Centre Feature Configuration</h1>
            <p class="text-sm text-slate-500">Enable or disable modules independently for each Centre.</p>
        </div>

        <form method="GET" action="{{ route('centre-features.index') }}">
            <select name="centre_id" onchange="this.form.submit()" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-[#F97316] focus:outline-none">
                @foreach ($centres as $c)
                    <option value="{{ $c->id }}" {{ $selectedCentre?->id === $c->id ? 'selected' : '' }}>
                        {{ $c->name }} ({{ $c->centre_code }})
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    @if ($selectedCentre)
        <form method="POST" action="{{ route('centre-features.update', $selectedCentre) }}" class="bg-white rounded-2xl border border-orange-100 shadow-sm p-6 space-y-4" data-prevent-double-submit>
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($featureStates as $key => $info)
                    <label class="flex items-center justify-between rounded-xl border border-slate-200 p-4 hover:border-orange-200 cursor-pointer">
                        <span class="font-medium text-slate-800 text-sm">{{ $info['name'] }}</span>
                        <input type="checkbox" name="features[]" value="{{ $key }}" {{ $info['is_enabled'] ? 'checked' : '' }}
                               class="h-4 w-4 rounded border-slate-300 text-[#F97316] focus:ring-[#F97316]">
                    </label>
                @endforeach
            </div>
            @if (auth()->user()->isMainDairyAdmin())
                <div class="pt-4 flex justify-end">
                    <button type="submit" class="rounded-xl bg-[#F97316] px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-600">
                        Save Feature Configuration
                    </button>
                </div>
            @endif
        </form>
    @else
        <div class="bg-white rounded-2xl border border-orange-100 p-8 text-center text-slate-500">No centres available.</div>
    @endif
</div>
@endsection
