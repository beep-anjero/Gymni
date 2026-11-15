@props([
    'width' => '180px',
    'class' => '',
])

<img
    src="{{ asset('images/gymni-logo.png') }}"
    alt="Gymni"
    style="width: {{ $width }}; height: auto;"
    class="object-contain {{ $class }}"
>
