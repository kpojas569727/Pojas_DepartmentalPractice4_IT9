<div>
    <x-input-label for="mural_code" value="Mural Code (example: MUR-001)" />
    <x-text-input id="mural_code" name="mural_code" type="text" class="mt-1 block w-full" :value="old('mural_code', $inspection?->mural_code)" />
    <x-input-error :messages="$errors->get('mural_code')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="mural_name" value="Mural Name" />
    <x-text-input id="mural_name" name="mural_name" type="text" class="mt-1 block w-full" :value="old('mural_name', $inspection?->mural_name)" />
    <x-input-error :messages="$errors->get('mural_name')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="site_type" value="Site Type" />
    <select id="site_type" name="site_type" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        <option value="">-- Select Site Type --</option>
        @foreach (\App\Models\MuralInspection::SITE_TYPES as $siteType)
            <option value="{{ $siteType }}" @selected(old('site_type', $inspection?->site_type) === $siteType)>{{ $siteType }}</option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('site_type')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="inspection_date" value="Inspection Date" />
    <x-text-input id="inspection_date" name="inspection_date" type="date" class="mt-1 block w-full" :value="old('inspection_date', $inspection?->inspection_date?->format('Y-m-d'))" />
    <x-input-error :messages="$errors->get('inspection_date')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="condition" value="Condition" />
    <select id="condition" name="condition" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        <option value="">-- Select Condition --</option>
        @foreach (\App\Models\MuralInspection::CONDITIONS as $condition)
            <option value="{{ $condition }}" @selected(old('condition', $inspection?->condition) === $condition)>{{ $condition }}</option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('condition')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="affected_area_percent" value="Affected Area (%)" />
    <x-text-input id="affected_area_percent" name="affected_area_percent" type="text" inputmode="numeric" class="mt-1 block w-full" :value="old('affected_area_percent', $inspection?->affected_area_percent)" />
    <x-input-error :messages="$errors->get('affected_area_percent')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="inspection_notes" value="Inspection Notes" />
    <textarea id="inspection_notes" name="inspection_notes" rows="4" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('inspection_notes', $inspection?->inspection_notes) }}</textarea>
    <x-input-error :messages="$errors->get('inspection_notes')" class="mt-2" />
</div>

<p class="mt-4 text-sm text-gray-500">Follow-up priority is calculated automatically when you save.</p>