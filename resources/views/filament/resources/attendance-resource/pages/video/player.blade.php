@php
    $url = $getState();

    // This looks for the unique 11-digit Video ID in any link style
    preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match);

    $videoId = $match[1] ?? null;
    $embedUrl = $videoId ? "https://www.youtube.com/embed/{$videoId}" : null;
@endphp

<div class="aspect-video w-full overflow-hidden rounded-xl shadow-lg bg-black">
    @if($embedUrl)
        <iframe
            src="{{ $embedUrl }}"
            class="w-full h-full"
            frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
            allowfullscreen>
        </iframe>
    @else
        <div class="flex items-center justify-center h-full text-white">
            <p>Please enter a valid YouTube link in the admin panel.</p>
        </div>
    @endif
</div>
