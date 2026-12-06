<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Business Website Builder</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
    <div class="max-w-4xl mx-auto py-10 px-4">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 mb-8">
            <h1 class="text-3xl font-bold text-slate-900 mb-2">AI Business Website Builder</h1>
            <p class="text-slate-600 mb-6">Enter your business details, upload documents, or provide links. Zero hallucination—we verify facts first before generating your site.</p>

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('builder.analyze') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Business Name *</label>
                    <input type="text" name="business_name" required placeholder="e.g., Sunrise Artisan Bakery"
                        class="w-full rounded-lg border border-slate-300 px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Website / Profile URLs (Optional, one per line)</label>
                    <textarea name="urls" rows="2" placeholder="https://example.com&#10;https://instagram.com/yourbusiness"
                        class="w-full rounded-lg border border-slate-300 px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:outline-none"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Business Notes, Menu, Services, Contact Info (Optional)</label>
                    <textarea name="notes" rows="4" placeholder="Paste brochure text, phone number, address, working hours, or service list..."
                        class="w-full rounded-lg border border-slate-300 px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:outline-none"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Upload Document (.txt, .csv, .json, .md)</label>
                    <input type="file" name="business_file" accept=".txt,.csv,.json,.md,.html"
                        class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                </div>

                <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-6 rounded-lg transition">
                    Analyze Sources & Check Facts &rarr;
                </button>
            </form>
        </div>

        @if($websites->count())
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <h2 class="text-lg font-bold text-slate-900 mb-4">Saved Websites (MySQL)</h2>
            <div class="divide-y divide-slate-100">
                @foreach($websites as $site)
                <div class="py-3 flex items-center justify-between">
                    <div>
                        <p class="font-semibold text-slate-800">{{ $site->business_name }}</p>
                        <p class="text-xs text-slate-500">Slug: /site/{{ $site->slug }} &bull; {{ $site->is_published ? 'Published' : 'Draft' }}</p>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('builder.edit', $site->id) }}" class="text-sm text-indigo-600 font-medium hover:underline">Edit</a>
                        @if($site->is_published)
                            <a href="{{ route('builder.public', $site->slug) }}" target="_blank" class="text-sm text-emerald-600 font-medium hover:underline">View Live &nearr;</a>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</body>
</html>
