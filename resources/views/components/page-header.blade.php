@props([
    'title',
    'subtitle' => null,
    'badge' => null,
    'badgeColor' => 'navy', // navy, amber, emerald, sky, purple, rose
    'breadcrumb' => [],
    'backUrl' => null,
    'backLabel' => 'Kembali',
])

<div class="relative mb-6 sm:mb-8">
    {{-- Back Button (Optional) --}}
    @if($backUrl)
        <div class="mb-3.5">
            <a href="{{ $backUrl }}"
               class="group inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-white border border-slate-200/90 text-xs font-semibold text-slate-600 hover:text-navy hover:border-navy/40 hover:bg-slate-50 shadow-xs hover:shadow-sm transition-all duration-200">
                <svg class="w-3.5 h-3.5 text-slate-400 group-hover:-translate-x-0.5 group-hover:text-navy transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>{{ $backLabel }}</span>
            </a>
        </div>
    @endif

    {{-- Main Header Card --}}
    <div class="relative bg-white rounded-2xl sm:rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-sm transition-all duration-300 p-5 sm:p-6 lg:p-7">
        {{-- Decorative background container with overflow-hidden --}}
        <div class="absolute inset-0 rounded-2xl sm:rounded-3xl overflow-hidden pointer-events-none">
            {{-- Top decorative gradient line --}}
            <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-navy via-sky-500 to-gold"></div>

            {{-- Subtle decorative ambient background glows --}}
            <div class="absolute -top-14 -right-14 w-52 h-52 bg-gradient-to-br from-navy/5 via-sky-500/5 to-transparent rounded-full blur-2xl"></div>
            <div class="absolute -bottom-10 right-1/4 w-36 h-36 bg-gold/10 rounded-full blur-xl"></div>
        </div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 sm:gap-5">
            {{-- Left column: Icon + Breadcrumbs + Title + Subtitle --}}
            <div class="flex items-start sm:items-center gap-4 sm:gap-5 min-w-0 flex-1">
                {{-- Icon Badge Box --}}
                @if(isset($icon))
                    <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-gradient-to-br from-navy via-navy to-navy-deep text-white shadow-md shadow-navy/20 flex items-center justify-center shrink-0 border border-white/20 ring-4 ring-navy/5 transition-transform duration-300 hover:scale-105">
                        {{ $icon }}
                    </div>
                @endif

                <div class="min-w-0 flex-1">
                    {{-- Breadcrumbs / Category Badge --}}
                    <div class="flex flex-wrap items-center gap-2 mb-1 sm:mb-1.5">
                        @if(!empty($breadcrumb))
                            <nav class="flex items-center gap-1.5 text-[11px] font-semibold text-slate-400 tracking-wide">
                                @foreach($breadcrumb as $item)
                                    @if(isset($item['url']) && !$loop->last)
                                        <a href="{{ $item['url'] }}" class="hover:text-navy transition-colors">{{ $item['label'] }}</a>
                                        <svg class="w-3 h-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                                        </svg>
                                    @else
                                        <span class="text-slate-500 font-bold">{{ $item['label'] }}</span>
                                    @endif
                                @endforeach
                            </nav>
                        @endif
                    </div>

                    {{-- Title --}}
                    <h1 class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-slate-800 tracking-tight leading-tight flex items-center gap-2">
                        {{ $title }}
                    </h1>

                    {{-- Subtitle / Description --}}
                    @if($subtitle)
                        <p class="text-slate-500 text-xs sm:text-sm mt-1 max-w-2xl leading-relaxed">
                            {{ $subtitle }}
                        </p>
                    @endif
                </div>
            </div>

            {{-- Right column: Actions slot --}}
            @if(isset($actions))
                <div class="flex flex-wrap items-center gap-2 sm:gap-2.5 sm:self-center shrink-0 pt-3.5 lg:pt-0 border-t lg:border-t-0 border-slate-100">
                    {{ $actions }}
                </div>
            @endif
        </div>
    </div>
</div>
