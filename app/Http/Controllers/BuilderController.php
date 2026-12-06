<?php

namespace App\Http\Controllers;

use App\Models\Website;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class BuilderController extends Controller
{
    public function index()
    {
        $websites = Website::latest()->get();
        return view('builder.index', compact('websites'));
    }

    public function analyze(Request $request)
    {
        $request->validate([
            'business_name' => 'required|string|max:255',
            'urls' => 'nullable|string',
            'notes' => 'nullable|string',
            'business_file' => 'nullable|file|max:5120',
        ]);

        $businessName = trim($request->input('business_name'));
        $collectedText = "Business Name: {$businessName}\n";
        $warnings = [];
        $blockedUrls = [];

        if ($request->filled('notes')) {
            $collectedText .= "\n--- User Notes ---\n" . trim($request->input('notes')) . "\n";
        }

        if ($request->hasFile('business_file')) {
            $file = $request->file('business_file');
            $ext = strtolower($file->getClientOriginalExtension());
            if (in_array($ext, ['txt', 'csv', 'json', 'md', 'html'])) {
                $content = file_get_contents($file->getRealPath());
                $collectedText .= "\n--- Uploaded File ({$file->getClientOriginalName()}) ---\n" . mb_substr($content, 0, 12000) . "\n";
            } else {
                $warnings[] = "Uploaded file '{$file->getClientOriginalName()}' is binary ({$ext}). Please paste key text details in notes if needed.";
            }
        }

        $urls = preg_split('/[\r\n,]+/', (string) $request->input('urls'), -1, PREG_SPLIT_NO_EMPTY);
        foreach ($urls as $rawUrl) {
            $url = trim($rawUrl);
            if (!filter_var($url, FILTER_VALIDATE_URL)) {
                continue;
            }

            if (preg_match('/(instagram\.com|facebook\.com|linkedin\.com|x\.com|twitter\.com)/i', $url)) {
                $blockedUrls[] = $url;
                $warnings[] = "Social site blocked automated scraping: {$url}. Paste bio/contact details manually below.";
                continue;
            }

            try {
                $res = Http::timeout(8)->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120.0.0.0 Safari/537.36'
                ])->get($url);

                if ($res->successful()) {
                    $plain = trim(preg_replace('/\s+/', ' ', strip_tags($res->body())));
                    $collectedText .= "\n--- Source URL ({$url}) ---\n" . mb_substr($plain, 0, 8000) . "\n";
                } else {
                    $warnings[] = "Could not fetch {$url} (HTTP {$res->status()}).";
                }
            } catch (\Exception $e) {
                $warnings[] = "Connection failed for {$url}.";
            }
        }

        try {
            $searchRes = Http::timeout(8)->withHeaders([
                'User-Agent' => 'Mozilla/5.0'
            ])->get('https://html.duckduckgo.com/html/', ['q' => $businessName]);

            if ($searchRes->successful()) {
                $searchPlain = trim(preg_replace('/\s+/', ' ', strip_tags($searchRes->body())));
                $collectedText .= "\n--- Web Search Snippets ---\n" . mb_substr($searchPlain, 0, 6000) . "\n";
            }
        } catch (\Exception $e) {
            $warnings[] = "Web search lookup timed out; relying on provided sources.";
        }

        $analysis = $this->callGeminiForAnalysis($businessName, $collectedText);

        return view('builder.clarify', [
            'businessName' => $businessName,
            'collectedText' => $collectedText,
            'warnings' => $warnings,
            'blockedUrls' => $blockedUrls,
            'analysis' => $analysis,
        ]);
    }

    public function generate(Request $request)
    {
        $businessName = $request->input('business_name');
        $collectedText = $request->input('collected_text');
        $clarifications = $request->input('clarifications', []);

        $verifiedFacts = "Verified Business Name: {$businessName}\n";
        foreach ($clarifications as $key => $val) {
            if (trim((string) $val) !== '') {
                $verifiedFacts .= ucfirst(str_replace('_', ' ', $key)) . ": " . trim($val) . "\n";
            }
        }

        $fullContext = $verifiedFacts . "\n--- Raw Verified Sources ---\n" . $collectedText;
        $sections = $this->callGeminiForWebsite($businessName, $fullContext);

        $slug = Str::slug($businessName) . '-' . Str::lower(Str::random(4));

        $website = Website::create([
            'business_name' => $businessName,
            'slug' => $slug,
            'raw_sources' => $fullContext,
            'sections' => $sections,
            'is_published' => false,
        ]);

        return redirect()->route('builder.edit', $website->id);
    }

    public function edit(Website $website)
    {
        return view('builder.edit', compact('website'));
    }

    public function updateSection(Request $request, Website $website)
    {
        $sectionKey = $request->input('section_key');
        $sections = $website->sections ?? [];

        if (isset($sections[$sectionKey])) {
            $sections[$sectionKey]['heading'] = $request->input('heading', $sections[$sectionKey]['heading']);
            $sections[$sectionKey]['body'] = $request->input('body', $sections[$sectionKey]['body']);
            if ($request->has('items')) {
                $lines = array_filter(array_map('trim', explode("\n", $request->input('items'))));
                $sections[$sectionKey]['items'] = array_values($lines);
            }
            $website->update(['sections' => $sections]);
        }

        return back()->with('status', 'Section updated in MySQL.');
    }

    public function regenerateSection(Request $request, Website $website)
    {
        $sectionKey = $request->input('section_key');
        $instruction = $request->input('instruction', 'Make it clearer and more engaging using only verified facts.');
        $sections = $website->sections ?? [];

        if (isset($sections[$sectionKey])) {
            $newSection = $this->callGeminiForSingleSection(
                $website->business_name,
                $sectionKey,
                $sections[$sectionKey],
                $website->raw_sources,
                $instruction
            );
            $sections[$sectionKey] = $newSection;
            $website->update(['sections' => $sections]);
        }

        return back()->with('status', ucfirst($sectionKey) . ' section regenerated.');
    }

    public function publish(Website $website)
    {
        $website->update(['is_published' => true]);
        return back()->with('status', 'Website published to public URL!');
    }

    public function showPublic(string $slug)
    {
        $website = Website::where('slug', $slug)->where('is_published', true)->firstOrFail();
        return view('builder.public', compact('website'));
    }

    private function callGeminiForAnalysis(string $businessName, string $context): array
    {
        $prompt = "You are a strict fact-checking business analyst. Analyze the provided text for '{$businessName}'.\n"
            . "RULES:\n"
            . "1. NEVER invent facts.\n"
            . "2. Detect if there are multiple distinct businesses/branches with the same name.\n"
            . "3. Detect any conflicting facts across sources (e.g., two different phone numbers, addresses, or hours).\n"
            . "4. Identify critical missing website facts (e.g., phone, email, address, services, hours) that are not clearly present.\n"
            . "Return ONLY valid JSON with this exact structure:\n"
            . '{"duplicate_businesses": ["..."], "conflicts": [{"field": "Phone", "options": ["num1", "num2"]}], "missing_questions": ["What is the exact phone number?", "What is the physical address?"]}';

        $data = $this->requestGeminiJson($prompt . "\n\nSOURCES:\n" . $context);

        return [
            'duplicate_businesses' => $data['duplicate_businesses'] ?? [],
            'conflicts' => $data['conflicts'] ?? [],
            'missing_questions' => $data['missing_questions'] ?? [
                'Confirm the primary phone number or contact email:',
                'Confirm the business address or service area:',
                'List key products or services offered:'
            ],
        ];
    }

    private function callGeminiForWebsite(string $businessName, string $context): array
    {
        $prompt = "Build structured website content for '{$businessName}' strictly from the verified facts below.\n"
            . "GOLDEN RULE: Never invent or guess any fact, price, phone number, or claim not supported by the text. If a detail is omitted, keep copy general and truthful.\n"
            . "Return ONLY valid JSON with keys: hero, about, services, contact. Each key must contain 'heading', 'body', and 'items' (array of strings).\n"
            . "Example format:\n"
            . '{"hero":{"heading":"...","body":"...","items":["Tagline point"]},"about":{"heading":"About Us","body":"...","items":[]},"services":{"heading":"Our Offerings","body":"...","items":["Service 1","Service 2"]},"contact":{"heading":"Contact & Hours","body":"...","items":["Address: ...","Phone: ..."]}}';

        $data = $this->requestGeminiJson($prompt . "\n\nVERIFIED DATA:\n" . $context);

        return [
            'hero' => $data['hero'] ?? ['heading' => $businessName, 'body' => 'Welcome to ' . $businessName, 'items' => []],
            'about' => $data['about'] ?? ['heading' => 'About Us', 'body' => 'Information verified from business records.', 'items' => []],
            'services' => $data['services'] ?? ['heading' => 'What We Offer', 'body' => 'Core offerings and services.', 'items' => []],
            'contact' => $data['contact'] ?? ['heading' => 'Contact Us', 'body' => 'Reach out to us directly.', 'items' => []],
        ];
    }

    private function callGeminiForSingleSection(string $businessName, string $sectionKey, array $current, string $rawSources, string $instruction): array
    {
        $prompt = "Rewrite ONLY the '{$sectionKey}' website section for '{$businessName}'.\n"
            . "Instruction: {$instruction}\n"
            . "GOLDEN RULE: Never invent facts not present in the verified sources.\n"
            . "Current section JSON: " . json_encode($current) . "\n"
            . "Return ONLY valid JSON with keys 'heading', 'body', and 'items' (array of strings).";

        $data = $this->requestGeminiJson($prompt . "\n\nVERIFIED SOURCES:\n" . $rawSources);

        return [
            'heading' => $data['heading'] ?? $current['heading'],
            'body' => $data['body'] ?? $current['body'],
            'items' => $data['items'] ?? ($current['items'] ?? []),
        ];
    }

    private function requestGeminiJson(string $prompt): array
    {
        $apiKey = env('GEMINI_API_KEY');
        if (!$apiKey) {
            return [];
        }

        try {
            $response = Http::timeout(25)->post(
                "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}",
                [
                    'contents' => [
                        ['parts' => [['text' => $prompt]]]
                    ],
                    'generationConfig' => [
                        'responseMimeType' => 'application/json',
                        'temperature' => 0.2,
                    ]
                ]
            );

            if ($response->successful()) {
                $raw = $response->json('candidates.0.content.parts.0.text', '{}');
                $decoded = json_decode($raw, true);
                return is_array($decoded) ? $decoded : [];
            }
        } catch (\Exception $e) {
            return [];
        }

        return [];
    }
}
