<x-filament-widgets::widget>
    <x-filament::section>
        <h2 style="font-size:20px; font-weight:bold; margin-bottom:15px;">
            Student Videos
        </h2>

        <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:20px;">
            @foreach($videos as $video)
                <div>
                    <p><strong>{{ $video->title }}</strong></p>

                    <video width="100%" controls>
                        <source src="{{ asset($video->video) }}" type="video/mp4">
                    </video>
                </div>
            @endforeach
        </div>

    </x-filament::section>
</x-filament-widgets::widget>
