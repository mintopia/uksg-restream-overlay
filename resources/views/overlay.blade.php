<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>UKSG Overlay</title>

        <script>
            window.pusherConfig = {
                appKey: '{{ env('VITE_REVERB_APP_KEY') }}',
                host: '{{ env('VITE_REVERB_HOST') }}',
                port: {{ env('VITE_REVERB_PORT') }},
                scheme: '{{ env('VITE_REVERB_SCHEME') }}',
            };
        </script>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body>
        <div id="container">
            <div id="host" @if($host->name === null) style="display: none;" @endif>
                @if ($host->name !== null)
                    {{ $host->name }}
                    @if ($host->pronouns !== null)
                        <span class="pronouns">{{ $host->pronouns }}</span>
                    @endif
                @endif
            </div>
            <div id="comm1" @if($comm1->name === null) style="display: none;" @endif>
                @if ($comm1->name !== null)
                    {{ $comm1->name }}
                    @if ($comm1->pronouns !== null)
                        <span class="pronouns">{{ $comm1->pronouns }}</span>
                    @endif
                @endif
            </div>
            <div id="comm2" @if($comm2->name === null) style="display: none;" @endif>
                @if ($comm2->name !== null)
                    {{ $comm2->name }}
                    @if ($comm2->pronouns !== null)
                        <span class="pronouns">{{ $comm2->pronouns }}</span>
                    @endif
                @endif
            </div>
        </div>
    </body>
</html>
