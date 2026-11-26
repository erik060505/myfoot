
@if ($paginator->hasPages())
    <nav role="navigation"
         aria-label="Pagination Navigation"
         class="pagination-container">

        <div class="pagination-info">
            <span>
                Halaman
                <strong>{{ $paginator->currentPage() }}</strong>
                dari
                <strong>{{ $paginator->lastPage() }}</strong>
            </span>
        </div>

        <div class="pagination-controls">

            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <span class="page-btn page-disabled" aria-disabled="true">
                    <i class="fa-solid fa-chevron-left"></i>
                    <span class="page-label">Previous</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}"
                   class="page-btn"
                   rel="prev"
                   aria-label="Halaman sebelumnya">
                    <i class="fa-solid fa-chevron-left"></i>
                    <span class="page-label">Previous</span>
                </a>
            @endif

            {{-- Nomor halaman --}}
            @foreach ($elements as $element)

                {{-- Tanda elipsis --}}
                @if (is_string($element))
                    <span class="page-ellipsis">
                        {{ $element }}
                    </span>
                @endif

                {{-- Link halaman --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)

                        @if ($page == $paginator->currentPage())
                            <span class="page-number page-active"
                                  aria-current="page"
                                  aria-label="Halaman {{ $page }}">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                               class="page-number"
                               aria-label="Halaman {{ $page }}">
                                {{ $page }}
                            </a>
                        @endif

                    @endforeach
                @endif

            @endforeach

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"
                   class="page-btn"
                   rel="next"
                   aria-label="Halaman berikutnya">
                    <span class="page-label">Next</span>
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
            @else
                <span class="page-btn page-disabled" aria-disabled="true">
                    <span class="page-label">Next</span>
                    <i class="fa-solid fa-chevron-right"></i>
                </span>
            @endif

        </div>
    </nav>

    <style>
        .pagination-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            width: 100%;
            padding: 18px 0 2px;
            font-family: 'Inter', sans-serif;
        }

        .pagination-info {
            color: #737373;
            font-size: 12px;
        }

        .pagination-info strong {
            color: #171717;
            font-weight: 700;
        }

        .pagination-controls {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .page-btn,
        .page-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-width: 38px;
            height: 38px;
            padding: 0 12px;
            border: 1px solid #e5e5e5;
            border-radius: 8px;
            background: #ffffff;
            color: #404040;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            transition:
                background .2s ease,
                color .2s ease,
                border-color .2s ease,
                transform .2s ease;
        }

        .page-btn:hover,
        .page-number:hover {
            background: #f5f5f5;
            border-color: #a3a3a3;
            color: #171717;
        }

        .page-number:hover {
            transform: translateY(-1px);
        }

        .page-number.page-active {
            background: #171717;
            color: #ffffff;
            border-color: #171717;
            box-shadow: 0 3px 8px rgba(0, 0, 0, .12);
            cursor: default;
        }

        .page-btn.page-disabled {
            background: #f5f5f5;
            color: #a3a3a3;
            border-color: #eeeeee;
            cursor: not-allowed;
            pointer-events: none;
        }

        .page-ellipsis {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 22px;
            color: #737373;
            font-size: 13px;
        }

        .page-btn i {
            font-size: 10px;
        }

        @media (max-width: 600px) {
            .pagination-container {
                flex-direction: column;
                align-items: stretch;
                gap: 13px;
            }

            .pagination-info {
                text-align: center;
            }

            .pagination-controls {
                gap: 5px;
            }

            .page-btn,
            .page-number {
                min-width: 34px;
                height: 35px;
                padding: 0 9px;
                font-size: 11px;
            }

            .page-btn {
                gap: 6px;
            }

            .page-label {
                display: none;
            }

            .page-ellipsis {
                min-width: 14px;
            }
        }
    </style>
@endif
