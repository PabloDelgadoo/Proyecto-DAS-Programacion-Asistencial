@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navegación de páginas">
        <div class="flex items-center justify-between gap-2 sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center rounded-lg border border-slate-200 bg-slate-50 px-4 py-2 text-[13px] font-semibold text-slate-400">
                    Anterior
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                   class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-[13px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
                    Anterior
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                   class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-[13px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
                    Siguiente
                </a>
            @else
                <span class="inline-flex items-center rounded-lg border border-slate-200 bg-slate-50 px-4 py-2 text-[13px] font-semibold text-slate-400">
                    Siguiente
                </span>
            @endif
        </div>

        <div class="hidden items-center justify-between gap-2 sm:flex">
            <p class="text-[12.5px] text-slate-500">
                Mostrando
                @if ($paginator->firstItem())
                    <span class="font-semibold text-slate-700">{{ $paginator->firstItem() }}</span>
                    a
                    <span class="font-semibold text-slate-700">{{ $paginator->lastItem() }}</span>
                @else
                    {{ $paginator->count() }}
                @endif
                de
                <span class="font-semibold text-slate-700">{{ $paginator->total() }}</span>
                {{ $paginator->total() === 1 ? 'resultado' : 'resultados' }}
            </p>

            <span class="inline-flex overflow-hidden rounded-lg border border-slate-300 shadow-sm">
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true" aria-label="Anterior"
                          class="inline-flex items-center border-r border-slate-200 bg-slate-50 px-2 py-2 text-slate-300">
                        <i class="bi bi-chevron-left"></i>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Anterior"
                       class="inline-flex items-center border-r border-slate-200 bg-white px-2 py-2 text-slate-500 transition-colors hover:bg-slate-50 hover:text-slate-700">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                @endif

                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span aria-disabled="true"
                              class="inline-flex items-center border-r border-slate-200 bg-white px-3 py-2 text-[12.5px] text-slate-400">
                            {{ $element }}
                        </span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page"
                                      class="inline-flex items-center border-r border-teal-600 bg-teal-600 px-3 py-2 text-[12.5px] font-bold text-white">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" aria-label="Ir a la página {{ $page }}"
                                   class="inline-flex items-center border-r border-slate-200 bg-white px-3 py-2 text-[12.5px] font-semibold text-slate-600 transition-colors hover:bg-slate-50 hover:text-slate-800">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Siguiente"
                       class="inline-flex items-center bg-white px-2 py-2 text-slate-500 transition-colors hover:bg-slate-50 hover:text-slate-700">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                @else
                    <span aria-disabled="true" aria-label="Siguiente"
                          class="inline-flex items-center bg-slate-50 px-2 py-2 text-slate-300">
                        <i class="bi bi-chevron-right"></i>
                    </span>
                @endif
            </span>
        </div>
    </nav>
@endif
