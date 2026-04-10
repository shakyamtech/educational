@php
    $url = $getState();
    // This converts a normal YouTube link into an "Embed" link
    $embedUrl = str_replace(['watch?v=', 'youtu.be/'], ['embed/', 'embed/'], $url);
@endphp

<div class="aspect-video w-full">
    <iframe
        src="{{ $embedUrl }}"
        class="w-full h-full rounded-xl shadow-lg"
        frameborder="0"
        allowfullscreen>
    </iframe>
</div>
