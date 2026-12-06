<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $website->business_name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-slate-800 antialiased">
    @php $s = $website->sections ?? []; @endphp

    <header class="bg-slate-900 text-white py-20 px-6">
        <div class="max-w-4xl mx-auto text-center">
            <p class="text-indigo-400 font-semibold text-sm uppercase tracking-widest mb-3">{{ $website->business_name }}</p>
            <h1 class="text-4xl md:text-5xl font-extrabold mb-6">{{ $s['hero']['heading'] ?? $website->business_name }}</h1>
            <p class="text-lg text-slate-300 max-w-2xl mx-auto mb-8">{{ $s['hero']['body'] ?? '' }}</p>
            @if(!empty($s['hero']['items']))
                <div class="flex flex-wrap justify-center gap-3">
                    @foreach($s['hero']['items'] as $badge)
                        <span class="bg-white/10 text-white text-xs font-medium px-4 py-1.5 rounded-full">{{ $badge }}</span>
                    @endforeach
                </div>
            @endif
        </div>
    </header>

    <section class="py-16 px-6 max-w-4xl mx-auto">
        <h2 class="text-2xl font-bold text-slate-900 mb-4">{{ $s['about']['heading'] ?? 'About Us' }}</h2>
        <p class="text-slate-600 leading-relaxed mb-4">{{ $s['about']['body'] ?? '' }}</p>
        @if(!empty($s['about']['items']))
            <ul class="list-disc list-inside text-slate-700 space-y-1">
                @foreach($s['about']['items'] as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
        @endif
    </section>

    <section class="bg-slate-50 py-16 px-6 border-y border-slate-200">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-2xl font-bold text-slate-900 mb-3">{{ $s['services']['heading'] ?? 'Offerings' }}</h2>
            <p class="text-slate-600 mb-8">{{ $s['services']['body'] ?? '' }}</p>
            @if(!empty($s['services']['items']))
                <div class="grid md:grid-cols-2 gap-4">
                    @foreach($s['services']['items'] as $service)
                        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm font-medium text-slate-800">
                            {{ $service }}
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <footer class="py-16 px-6 max-w-4xl mx-auto">
        <h2 class="text-2xl font-bold text-slate-900 mb-3">{{ $s['contact']['heading'] ?? 'Contact' }}</h2>
        <p class="text-slate-600 mb-4">{{ $s['contact']['body'] ?? '' }}</p>
        @if(!empty($s['contact']['items']))
            <div class="space-y-2 text-slate-800 font-medium">
                @foreach($s['contact']['items'] as $info)
                    <p>{{ $info }}</p>
                @endforeach
            </div>
        @endif
        <p class="text-xs text-slate-400 mt-12">&copy; {{ date('Y') }} {{ $website->business_name }}. Generated with verified business data.</p>
    </footer>
</body>
</html>
