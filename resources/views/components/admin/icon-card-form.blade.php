@props(['item' => null])

<div>
    <x-input-label for="icon" value="Icon" />
    <select id="icon" name="icon" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500" required>
        <option value="">Pilih icon</option>
        @foreach (\App\Support\Icons::OPTIONS as $key => $label)
            <option value="{{ $key }}" @selected(old('icon', $item?->icon) === $key)>{{ $label }} ({{ $key }})</option>
        @endforeach
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('icon')" />
</div>

<div class="mt-6">
    <x-input-label for="title" value="Judul" />
    <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $item?->title)" required autofocus />
    <x-input-error class="mt-2" :messages="$errors->get('title')" />
</div>

<div class="mt-6">
    <x-input-label for="description" value="Deskripsi" />
    <x-textarea id="description" name="description" rows="3" class="mt-1">{{ old('description', $item?->description) }}</x-textarea>
    <x-input-error class="mt-2" :messages="$errors->get('description')" />
</div>
