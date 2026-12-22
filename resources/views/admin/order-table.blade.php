<div class="table-responsive">
    <table class="table admin-table align-middle mb-0">
        <thead>
            <tr>
                <th scope="col">Mã đơn</th>
                <th scope="col">Người nhận</th>
                <th scope="col">Ngày đặt</th>
                <th scope="col">Tổng tiền</th>
                <th scope="col">Trạng thái</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td><a href="{{ route('admin.orders.show', $order->id) }}">#{{ $order->id }}</a></td>
                    <td>{{ $order->fullname }}</td>
                    <td>{{ $order->created_at }}</td>
                    <td>{{ \App\Support\StoreDisplay::money($order->total) }}</td>
                    <td>{{ \App\Support\StoreDisplay::ORDER_STATUS[$order->status] ?? $order->status }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Chưa có đơn hàng.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
