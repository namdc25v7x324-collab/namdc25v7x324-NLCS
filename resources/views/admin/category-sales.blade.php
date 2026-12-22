<section class="content-panel mb-4" aria-labelledby="sales">
    <div class="d-flex flex-wrap justify-content-between mb-3">
        <h2 class="h5" id="sales">Doanh thu theo nhóm hành lý</h2>
        <span class="text-secondary">{{ $sales->sum('units') }} sản phẩm đã giao</span>
    </div>
    @forelse ($sales as $row)
        @php($percent = $revenue > 0 ? 100 * $row->revenue / $revenue : 0)
        <div class="row align-items-center gy-1 mb-3">
            <div class="col-6 col-lg-3 fw-semibold">{{ $row->category }} · {{ $row->units }} chiếc</div>
            <div class="col-6 col-lg-3 order-lg-last text-end">{{ \App\Support\StoreDisplay::money($row->revenue) }}</div>
            <div class="col-lg-6 d-flex align-items-center gap-2">
                <div class="progress flex-grow-1" aria-hidden="true" style="height: 9px">
                    <div class="progress-bar bg-success" style="width: {{ $percent }}%"></div>
                </div>
                <small>{{ number_format($percent, 1, ',', '.') }}%</small>
            </div>
        </div>
    @empty
        <p class="mb-0">Chưa phát sinh đơn đã giao.</p>
    @endforelse
</section>
