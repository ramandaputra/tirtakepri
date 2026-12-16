@props([
    'text' => '',
    'columns' => 2,
    'title' => 'Detail Wilayah Terdampak',
])

@php
    static $advisorySeq = 0;
    $advisorySeq++;
    $detailsId = 'advisory-details-'.$advisorySeq;
    $parsed = \App\Support\LandingContentDefaults::parseAdvisoryContent((string) $text);
    $items = $parsed['items'];
    $colCount = max(1, min(3, (int) $columns));
    $chunkSize = $items !== [] ? (int) ceil(count($items) / $colCount) : 1;
    $itemColumns = $items !== [] ? array_chunk($items, $chunkSize) : [];
    $gridColsClass = match (count($itemColumns)) {
        3 => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3',
        2 => 'grid-cols-1 sm:grid-cols-2',
        default => 'grid-cols-1',
    };
@endphp

<div class="flex flex-col gap-2.5">
    @if ($parsed['heading'] !== null)
        <span class="font-headline text-label-sm uppercase tracking-wider text-light-error">
            {{ $parsed['heading'] }}
        </span>
    @endif

    @foreach ($parsed['paragraphs'] as $paragraph)
        <p class="font-body text-body-md text-light-on-surface-variant leading-relaxed text-pretty">
            {{ $paragraph }}
        </p>
    @endforeach

    @if ($items !== [])
        <div class="pt-1" data-advisory-details>
            <button
                type="button"
                data-advisory-toggle
                data-advisory-title="{{ $title }}"
                aria-haspopup="dialog"
                aria-controls="advisory-detail-modal"
                aria-expanded="false"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded border border-light-outline-variant bg-light-surface-container-low text-light-primary font-body text-label-sm hover:border-light-primary hover:bg-light-surface-container transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary"
            >
                <span class="material-symbols-outlined text-body-lg" aria-hidden="true">list_alt</span>
                <span>Lihat Detail ({{ count($items) }} Wilayah Terdampak)</span>
            </button>

            <div
                id="{{ $detailsId }}"
                data-advisory-panel
                hidden
                class="hidden flex-col gap-3"
            >
                @if ($parsed['list_title'] !== null)
                    <div class="flex items-center justify-between gap-2 pb-2 border-b border-light-outline-variant">
                        <span class="font-headline text-label-lg text-light-on-surface">
                            {{ $parsed['list_title'] }}
                        </span>
                        <span class="font-mono text-label-sm text-light-on-surface-variant tabular-nums">
                            {{ count($items) }} wilayah
                        </span>
                    </div>
                @endif
                <div class="grid {{ $gridColsClass }} gap-x-6 gap-y-2 items-start">
                    @foreach ($itemColumns as $columnItems)
                        <ol class="list-none flex flex-col divide-y divide-light-outline-variant/60">
                            @foreach ($columnItems as $item)
                                <li class="py-1.5 first:pt-0 last:pb-0 flex items-baseline gap-2.5">
                                    @if ($item['number'] !== null)
                                        <span class="w-6 shrink-0 text-right font-mono text-label-sm text-light-primary tabular-nums">{{ $item['number'] }}</span>
                                    @endif
                                    <span class="flex-1 font-body text-body-md text-light-on-surface leading-snug">{{ $item['text'] }}</span>
                                </li>
                            @endforeach
                        </ol>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>
