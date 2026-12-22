@if ($result['pages'] > 1)
    <nav class="my-4" aria-label="Phân trang">
        <ul class="pagination flex-wrap justify-content-center align-items-center mb-0">
            @if ($result['page'] > 1)
                <li class="page-item">
                    <a class="page-link" href="{{ request()->fullUrlWithQuery([($pageKey ?? 'page') => $result['page'] - 1]) }}">Trang trước</a>
                </li>
            @endif
            <li class="mx-3 small" aria-current="page">Trang {{ $result['page'] }} / {{ $result['pages'] }}</li>
            @if ($result['page'] < $result['pages'])
                <li class="page-item">
                    <a class="page-link" href="{{ request()->fullUrlWithQuery([($pageKey ?? 'page') => $result['page'] + 1]) }}">Trang sau</a>
                </li>
            @endif
        </ul>
    </nav>
@endif
