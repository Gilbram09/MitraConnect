@props(['item' => null])

<div>
    <x-input-label for="name" value="Nama" />
    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $item?->name)" required autofocus />
    <x-input-error class="mt-2" :messages="$errors->get('name')" />
</div>

<div class="mt-6">
    <x-input-label for="business" value="Nama Usaha" />
    <x-text-input id="business" name="business" type="text" class="mt-1 block w-full" :value="old('business', $item?->business)" />
    <x-input-error class="mt-2" :messages="$errors->get('business')" />
</div>

<div class="mt-6">
    <x-input-label for="review" value="Ulasan" />
    <x-textarea id="review" name="review" rows="4" class="mt-1">{{ old('review', $item?->review) }}</x-textarea>
    <x-input-error class="mt-2" :messages="$errors->get('review')" />
</div>

<div class="mt-6">
    <x-input-label for="photo" value="Foto" />

    @if ($item?->photo)
        <img src="{{ asset('storage/'.$item->photo) }}" alt="{{ $item->name }}" class="mt-2 h-16 w-16 rounded-full border border-gray-200 object-cover">
    @endif

    <input id="photo" name="photo" type="file" accept="image/*" class="mt-2 block w-full text-sm text-gray-600 file:mr-4 file:rounded-lg file:border-0 file:bg-gray-100 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-gray-700 hover:file:bg-gray-200">
    <x-input-error class="mt-2" :messages="$errors->get('photo')" />
</div>
