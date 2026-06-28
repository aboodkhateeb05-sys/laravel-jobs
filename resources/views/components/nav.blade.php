<!-- Current: "bg-gray-950/50 text-white", Default: "text-gray-300 hover:bg-white/5 hover:text-white" -->

@php
    $current = "bg-gray-950/50 text-white";
    $default = "text-gray-300 hover:bg-white/5 hover:text-white";
@endphp
    <a class="rounded-md {{ $active ? $current : $default }} px-3 py-2 text-sm font-medium text-white" {{ $attributes }}  >
        {{$slot}}
    </a>
