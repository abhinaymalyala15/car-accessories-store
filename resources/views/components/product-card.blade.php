@props(['product', 'showDiscount' => false, 'discountPercent' => null, 'showRating' => false])
<x-ui.product-card :product="$product" :showDiscount="$showDiscount" :discountPercent="$discountPercent ?? null" :showRating="$showRating" />
