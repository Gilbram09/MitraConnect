@props(['item' => null])

<div>
    <x-input-label for="step" value="Nomor Langkah" />
    <x-text-input id="step" name="step" type="number" min="1" class="mt-1 block w-full" :value="old('step', $item?->step)" required autofocus />
    <x-input-error class="mt-2" :messages="$errors->get('step')" />
</div>

<div class="mt-6">
    <x-input-label for="title" value="Judul" />
    <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $item?->title)" required />
    <x-input-error class="mt-2" :messages="$errors->get('title')" />
</div>

<div class="mt-6">
    <x-input-label for="description" value="Deskripsi" />
    <x-textarea id="description" name="description" rows="3" class="mt-1">{{ old('description', $item?->description) }}</x-textarea>
    <x-input-error class="mt-2" :messages="$errors->get('description')" />
</div>
