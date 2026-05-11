@if ($paginator->hasPages())
    <nav style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px;">
        
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span style="padding: 10px 20px; border: 3px solid #333; background: #111; color: #666; font-weight: 900; text-transform: uppercase; cursor: not-allowed;">
                &laquo; PREVIOUS
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" style="padding: 10px 20px; border: 3px solid #fff; background: var(--primary); color: #000; font-weight: 900; text-transform: uppercase; text-decoration: none; box-shadow: 4px 4px 0px #fff;" onmouseover="this.style.transform='translate(-2px, -2px)'; this.style.boxShadow='6px 6px 0px #fff';" onmouseout="this.style.transform='translate(0, 0)'; this.style.boxShadow='4px 4px 0px #fff';">
                &laquo; PREVIOUS
            </a>
        @endif

        {{-- Page Numbers (Optional, but good for context) --}}
        <div style="color: #fff; font-weight: 900; font-size: 1.2rem; background: #000; border: 2px solid #fff; padding: 5px 15px;">
            PAGE {{ $paginator->currentPage() }} OF {{ $paginator->lastPage() }}
        </div>

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" style="padding: 10px 20px; border: 3px solid #fff; background: var(--primary); color: #000; font-weight: 900; text-transform: uppercase; text-decoration: none; box-shadow: 4px 4px 0px #fff;" onmouseover="this.style.transform='translate(-2px, -2px)'; this.style.boxShadow='6px 6px 0px #fff';" onmouseout="this.style.transform='translate(0, 0)'; this.style.boxShadow='4px 4px 0px #fff';">
                NEXT &raquo;
            </a>
        @else
            <span style="padding: 10px 20px; border: 3px solid #333; background: #111; color: #666; font-weight: 900; text-transform: uppercase; cursor: not-allowed;">
                NEXT &raquo;
            </span>
        @endif
        
    </nav>
@endif
