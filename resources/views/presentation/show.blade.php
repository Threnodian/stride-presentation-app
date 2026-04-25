<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $master->judul }} - Stride</title>
    
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- VS Code Like Syntax Highlighting (Highlight.js) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.8.0/styles/atom-one-dark-reasonable.min.css">
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        
        /* Markdown Content Styling */
        .markdown-content p { margin-bottom: 0.75rem; }
        .markdown-content p:last-child { margin-bottom: 0; }
        .markdown-content a { color: #6366f1; text-decoration: underline; font-weight: 500; }
        .markdown-content a:hover { color: #4f46e5; }
        .markdown-content strong { font-weight: 700; color: #111827; }
        .markdown-content em { font-style: italic; }
        .markdown-content ul { list-style-type: disc; padding-left: 1.5rem; margin-bottom: 0.75rem; }
        .markdown-content ol { list-style-type: decimal; padding-left: 1.5rem; margin-bottom: 0.75rem; }

        /* Custom Code Block Styling */
        .hljs {
            background: transparent !important;
            padding: 0 !important;
            font-family: 'Consolas', 'Monaco', 'Courier New', monospace;
            font-size: 14px;
        }
    </style>
</head>
<body class="bg-[#f6f8fa] text-[#24292f] antialiased min-h-screen" 
      x-data="{ 
          currentCount: {{ $details->count() }},
          checkUpdates() {
              fetch('/api/check-updates/{{ $master->url_presentation }}')
                  .then(res => res.json())
                  .then(data => {
                      if (data.count !== this.currentCount) {
                          window.location.reload(); // Refresh otomatis jika ada langkah yang berubah
                      }
                  })
          }
      }" 
      x-init="setInterval(() => checkUpdates(), 3000)"> 

    {{-- Top Navbar --}}
    <nav class="bg-white border-b border-gray-200 py-3 sticky top-0 z-40 shadow-sm">
        <div class="max-w-4xl mx-auto px-6 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <img src="{{ asset('images/logo.png') }}" alt="Stride Logo" class="h-7 w-auto object-contain">
                <span class="font-bold tracking-tight text-lg hidden sm:block">Stride.</span>
            </div>
            
            <div class="flex items-center gap-4 text-sm font-semibold text-gray-500">
                <span class="flex items-center gap-2 text-xs font-bold text-rose-500 tracking-wide uppercase">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-rose-500"></span>
                    </span>
                    Mode Presentasi
                </span>
                <span class="bg-indigo-50 text-indigo-700 border border-indigo-100 px-3 py-1.5 rounded-full flex items-center gap-1.5 text-xs tracking-wide">
                    <i class="fa-solid fa-book"></i> {{ $master->kode_matkul }}
                </span>
            </div>
        </div>
    </nav>

    {{-- Header --}}
    <header class="max-w-4xl mx-auto mt-12 mb-10 px-6">
        <h1 class="text-4xl md:text-5xl font-bold tracking-tight text-gray-900 mb-4">{{ $master->judul }}</h1>
        <div class="flex items-center text-sm font-medium text-gray-500 gap-4">
            <div class="flex items-center gap-1.5">
                <i class="fa-solid fa-user-pen text-gray-400"></i>
                <span>{{ $master->creator_email }}</span>
            </div>
            <div class="w-1 h-1 bg-gray-300 rounded-full"></div>
            <div class="flex items-center gap-1.5">
                <i class="fa-solid fa-layer-group text-gray-400"></i>
                <span>{{ $details->count() }} Langkah</span>
            </div>
        </div>
    </header>

    {{-- Content --}}
    <main class="max-w-4xl mx-auto px-6 pb-24 space-y-8">
        @forelse($details as $detail)
            <section class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden relative transition-all hover:shadow-md">
                {{-- Step Header --}}
                <div class="bg-gray-50/80 border-b border-gray-200 px-6 py-4 flex items-center gap-3">
                    <span class="bg-[#2da44e] text-white w-8 h-8 flex items-center justify-center rounded-lg font-bold shadow-sm">
                        {{ $detail->order_priority }}
                    </span>
                    <h3 class="text-lg font-bold text-gray-800">Langkah {{ $detail->order_priority }}</h3>
                </div>

                {{-- Step Details --}}
                <div class="p-6">
                    @if($detail->content_text)
                        <div class="markdown-content text-gray-700 mb-6 leading-relaxed">
                            {!! \Illuminate\Support\Str::markdown($detail->content_text) !!}
                        </div>
                    @endif

                    @if($detail->image_path)
                        <div class="rounded-lg overflow-hidden border border-gray-200 shadow-sm mb-6 bg-gray-50 flex justify-center">
                            <img src="{{ asset('storage/' . $detail->image_path) }}" alt="Gambar Langkah {{ $detail->order_priority }}" class="max-w-full h-auto object-contain max-h-[500px]">
                        </div>
                    @endif

                    @if($detail->content_code)
                        <div x-data="{ copied: false, code: `{{ str_replace('`', '\`', $detail->content_code) }}` }" class="rounded-lg overflow-hidden mb-6 shadow-lg border border-gray-800">
                            <div class="bg-gray-900 text-gray-400 text-[11px] uppercase tracking-wider font-semibold px-4 py-2 border-b border-gray-700 flex justify-between items-center">
                                <span class="flex items-center gap-2 text-indigo-400"><i class="fa-solid fa-code"></i> Code Snippet</span>
                                <button @click="navigator.clipboard.writeText(code); copied = true; setTimeout(() => copied = false, 2000)" class="hover:text-white transition flex items-center gap-1.5 focus:outline-none">
                                    <i class="fa-solid" :class="copied ? 'fa-check text-green-400' : 'fa-copy'"></i>
                                    <span x-text="copied ? 'Copied!' : 'Copy'"></span>
                                </button>
                            </div>
                            <pre class="!m-0 !rounded-none !border-0 text-sm bg-[#282c34] p-4"><code class="hljs">{{ $detail->content_code }}</code></pre>
                        </div>
                    @endif

                    @if($detail->external_url)
                        <div class="mt-2">
                            <a href="{{ $detail->external_url }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-50 text-indigo-700 text-sm font-semibold rounded-lg hover:bg-indigo-100 transition border border-indigo-100">
                                <i class="fa-solid fa-arrow-up-right-from-square"></i> Buka Link Referensi
                            </a>
                        </div>
                    @endif
                </div>
            </section>
        @empty
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-16 text-center">
                <i class="fa-solid fa-person-digging text-6xl text-gray-200 mb-5"></i>
                <h3 class="text-xl font-bold text-gray-700 mb-2">Belum Ada Langkah</h3>
                <p class="text-gray-500">Presentasi ini sedang dalam tahap penyusunan oleh kreator.</p>
            </div>
        @endforelse
    </main>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.8.0/highlight.min.js"></script>
    <script>hljs.highlightAll();</script>
</body>
</html>