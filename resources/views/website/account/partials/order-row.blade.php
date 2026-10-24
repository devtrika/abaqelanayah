@php($money = $order->total->convert($order->currency, $order->currency_rate)->format($order->currency))
<a href="{{ route('account.orders.show', $order) }}" class="sf-order-row">
    <span class="sf-order-row__id">#{{ $order->id }}</span>
    <span class="sf-order-row__date">{{ $order->created_at->translatedFormat('j M Y') }}</span>
    <span class="sf-status sf-status--{{ $order->status }}">{{ $order->status() }}</span>
    <strong class="sf-order-row__total">{{ $money }}</strong>
    <i class="fa-solid fa-chevron-{{ is_rtl() ? 'left' : 'right' }}"></i>
</a>
