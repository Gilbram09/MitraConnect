@props(['item' => null])

<div>
    <x-input-label for="question" value="Pertanyaan" />
    <x-text-input id="question" name="question" type="text" class="mt-1 block w-full" :value="old('question', $item?->question)" required autofocus />
    <x-input-error class="mt-2" :messages="$errors->get('question')" />
</div>

<div class="mt-6">
    <x-input-label for="answer" value="Jawaban" />
    <x-textarea id="answer" name="answer" rows="4" class="mt-1">{{ old('answer', $item?->answer) }}</x-textarea>
    <x-input-error class="mt-2" :messages="$errors->get('answer')" />
</div>
