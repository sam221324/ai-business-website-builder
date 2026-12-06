<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Website - {{ $website->business_name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">
    <div class="bg-white border-b border-slate-200 sticky top-0 z-10">
        <div class="max-w-5xl mx-auto px-4 py-4 flex flex-wrap items-center justify-between gap-4">
            <div>
                <a href="{{ route('builder.index') }}" class="text-xs text-indigo-600 hover:underline">&larr; All Websites</a>
                <h1 class="text-xl font-bold text-slate-900">{{ $website->business_name }}</h1>
            </div>
            <div class="flex items-center gap-3">
                @if($website->is_published)
                    <a href="{{ route('builder.public', $website->slug) }}" target="_blank"
                        class="bg-emerald-50 text-emerald-700 border border-emerald-200 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-emerald-100">
                        Open Public URL (/site/{{ $website->slug }}) &nearr;
                    </a>
                @endif
                <form action="{{ route('builder.publish', $website->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg text-sm font-semibold">
                        {{ $website->is_published ? 'Republish Live' : 'Publish Website' }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="max-w-5xl mx-auto py-8 px-4 space-y-6">
        @if(session('status'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-lg text-sm font-medium">
                {{ session('status') }}
            </div>
        @endif

        @foreach(['hero' => 'Hero Banner', 'about' => 'About Section', 'services' => 'Services / Products', 'contact' => 'Contact & Location'] as $key => $label)
            @php $sec = $website->sections[$key] ?? ['heading' => '', 'body' => '', 'items' => []]; @endphp
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-slate-900">{{ $label }}</h2>
                    <span class="text-xs uppercase tracking-wider bg-slate-100 text-slate-600 px-2.5 py-1 rounded">Section: {{ $key }}</span>
                </div>

                <form action="{{ route('builder.section.update', $website->id) }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="section_key" value="{{ $key }}">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Heading</label>
                        <input type="text" name="heading" value="{{ $sec['heading'] ?? '' }}"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Main Text</label>
                        <textarea name="body" rows="3"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ $sec['body'] ?? '' }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Bullet Points (One per line)</label>
                        <textarea name="items" rows="3"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ implode("\n", $sec['items'] ?? []) }}</textarea>
                    </div>
                    <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold px-4 py-2 rounded-lg">
                        Save Section Changes
                    </button>
                </form>

                <form action="{{ route('builder.section.regenerate', $website->id) }}" method="POST" class="mt-4 pt-4 border-t border-slate-100 flex flex-wrap gap-2">
                    @csrf
                    <input type="hidden" name="section_key" value="{{ $key }}">
                    <input type="text" name="instruction" placeholder="Optional AI tweak (e.g., Make tone warmer, keep strictly factual)..."
                        class="flex-1 min-w-[220px] rounded-lg border border-slate-300 px-3 py-1.5 text-xs">
                    <button type="submit" class="bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 text-xs font-semibold px-3 py-1.5 rounded-lg">
                        &#10024; Regenerate Only This Section
                    </button>
                </form>
            </div>
        @endforeach
    </div>
</body>
</html>
