<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fact Verification - {{ $businessName }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
    <div class="max-w-3xl mx-auto py-10 px-4">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
            <span class="inline-block bg-amber-100 text-amber-800 text-xs font-semibold px-3 py-1 rounded-full mb-3">Step 2: Anti-Hallucination Check</span>
            <h1 class="text-2xl font-bold text-slate-900 mb-2">Verify Facts for "{{ $businessName }}"</h1>
            <p class="text-slate-600 mb-6">Before generating your website, please resolve any conflicts or missing details below so no information is ever guessed.</p>

            @if(count($warnings))
                <div class="bg-amber-50 border border-amber-200 rounded-lg p-4 mb-6">
                    <p class="font-semibold text-amber-900 text-sm mb-1">Source Notices:</p>
                    <ul class="list-disc list-inside text-sm text-amber-800 space-y-1">
                        @foreach($warnings as $w)
                            <li>{{ $w }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('builder.generate') }}" method="POST" class="space-y-5">
                @csrf
                <input type="hidden" name="business_name" value="{{ $businessName }}">
                <input type="hidden" name="collected_text" value="{{ $collectedText }}">

                @if(!empty($analysis['duplicate_businesses']))
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <label class="block text-sm font-bold text-blue-900 mb-1">Multiple Businesses Detected — Which one is yours?</label>
                    <p class="text-xs text-blue-700 mb-2">{{ implode(' | ', $analysis['duplicate_businesses']) }}</p>
                    <input type="text" name="clarifications[selected_branch]" placeholder="Specify city, branch, or owner name..."
                        class="w-full rounded-lg border border-blue-300 px-3 py-2 text-sm">
                </div>
                @endif

                @if(!empty($analysis['conflicts']))
                <div class="bg-rose-50 border border-rose-200 rounded-lg p-4 space-y-3">
                    <p class="text-sm font-bold text-rose-900">Conflicting Information Found Across Sources:</p>
                    @foreach($analysis['conflicts'] as $idx => $conflict)
                        <div>
                            <label class="block text-xs font-semibold text-rose-800 mb-1">
                                {{ $conflict['field'] ?? 'Conflict' }} ({{ implode(' vs ', $conflict['options'] ?? []) }})
                            </label>
                            <input type="text" name="clarifications[conflict_{{ $idx }}]" placeholder="Enter the single correct value..."
                                class="w-full rounded-lg border border-rose-300 px-3 py-2 text-sm">
                        </div>
                    @endforeach
                </div>
                @endif

                <div class="space-y-4">
                    <p class="text-sm font-bold text-slate-800">Missing or Unverified Details (Leave blank to omit from site):</p>
                    @foreach($analysis['missing_questions'] as $qIdx => $question)
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">{{ $question }}</label>
                            <input type="text" name="clarifications[answer_{{ $qIdx }}]" placeholder="Your verified answer..."
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        </div>
                    @endforeach
                </div>

                <div class="flex items-center justify-between pt-4">
                    <a href="{{ route('builder.index') }}" class="text-sm text-slate-500 hover:underline">&larr; Back</a>
                    <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 px-6 rounded-lg transition">
                        Generate Verified Website &rarr;
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
