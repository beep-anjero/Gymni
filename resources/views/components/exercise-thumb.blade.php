@props(['exercise'])

@if ($exercise->image_path)
    <img src="{{ asset($exercise->image_path) }}"
         alt="{{ $exercise->name }} exercise"
         loading="lazy"
         {{ $attributes->merge(['class' => 'shrink-0 bg-gray-100 object-cover']) }}>
@else
    <span {{ $attributes->merge(['class' => 'flex shrink-0 items-center justify-center bg-gray-100 text-gray-400']) }}>
        <x-icon name="dumbbell" class="h-1/2 w-1/2" />
    </span>
@endif
