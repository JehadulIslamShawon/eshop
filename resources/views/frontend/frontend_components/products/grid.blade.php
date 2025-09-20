<div class="grid">
    <div class="product-pic">
        <img src="{{ asset('uploads/thumbnail_photo') }}/{{ $relatedproduct->thumbnail }}" alt="image_not_found" alt>
        <span
            class="theme-badge-2">{{ round(100 - ($relatedproduct->discount_price / $relatedproduct->regular_price) * 100, 2) }}%
            off</span>
    </div>
    <div class="details">
        <h4><a href="#">{{ $relatedproduct->name }}</a></h4>
        <p><a href="#">{{ $relatedproduct->short_description }} </a></p>
        <div class="rating">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
        </div>
        <span class="price">
            @if ($relatedproduct->discount_price)
                <ins>
                    <span class="woocommerce-Price-amount amount">
                        <bdi>
                            <span class="woocommerce-Price-currencySymbol">$</span>{{ $relatedproduct->discount_price }}
                        </bdi>
                    </span>
                </ins>
                <del aria-hidden="true">
                    <span class="woocommerce-Price-amount amount">
                        <bdi>
                            <span class="woocommerce-Price-currencySymbol">$</span>{{ $relatedproduct->regular_price }}
                        </bdi>
                    </span>
                </del>
            @else
                <ins>
                    <span class="woocommerce-Price-amount amount">
                        <bdi>
                            <span class="woocommerce-Price-currencySymbol">$</span>{{ $relatedproduct->regular_price }}
                        </bdi>
                    </span>
                </ins>
            @endif


        </span>
        <div class="add-cart-area">
            <button class="add-to-cart">Add to cart</button>
        </div>
    </div>
</div>
