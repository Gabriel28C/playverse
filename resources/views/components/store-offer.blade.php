@props(['offer'])

<article @class(['pv-store-offer', 'is-recommended' => $offer->is_recommended])>
    <span class="pv-store-mark" style="--store-color: {{ $offer->store_color }}" aria-hidden="true">
        {{ $offer->store_initials }}
    </span>

    <div class="pv-store-info">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="pv-store-name">{{ $offer->store_name }}</span>
            @if ($offer->is_recommended)
                <span class="pv-badge pv-badge-lime"><i class="bi bi-stars"></i>Recomendado</span>
            @endif
        </div>
        <div class="pv-store-meta">
            <x-platform-badge :platform="$offer->platform" />
            @if ($offer->note)
                <span>{{ $offer->note }}</span>
            @endif
        </div>
    </div>

    <div class="pv-store-side">
        <div class="pv-store-price">
            <strong @class(['text-lime' => $offer->isFree()])>{{ $offer->price_label }}</strong>
            @if ($offer->price !== null && ! $offer->isFree())
                <span>Precio de referencia</span>
            @endif
        </div>
        <a href="{{ $offer->url }}" class="btn btn-soft btn-sm" target="_blank" rel="noopener noreferrer">
            Ir a la tienda <i class="bi bi-box-arrow-up-right"></i>
        </a>
    </div>
</article>
