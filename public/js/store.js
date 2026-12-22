document.addEventListener('submit', function (event) {
    const question = event.target.dataset.confirm;
    if (question && !window.confirm(question)) {
        event.preventDefault();
    }
});

// Thêm danh mục ngay tại biểu mẫu sản phẩm, giữ nguyên ảnh và các ô đã điền.
const quickCategory = document.getElementById('quick-category');
if (quickCategory) {
    const modal = document.getElementById('add-category');
    const error = document.getElementById('category-error');
    const submit = quickCategory.querySelector('[type="submit"]');
    modal.addEventListener('shown.bs.modal', function () {
        error.textContent = '';
        document.getElementById('category-name').focus();
    });
    quickCategory.addEventListener('submit', async function (event) {
        event.preventDefault();
        if (submit.disabled) return;
        submit.disabled = true;
        error.textContent = '';
        try {
            const response = await fetch(quickCategory.action, {
                method: 'POST',
                headers: { Accept: 'application/json' },
                body: new FormData(quickCategory),
            });
            const result = await response.json();
            if (!response.ok) {
                error.textContent = result.errors?.name?.[0] || result.message || 'Không thể thêm danh mục.';
                return;
            }
            const select = document.getElementById('category');
            select.add(new Option(result.name, result.name));
            select.value = result.name;
            quickCategory.reset();
            bootstrap.Modal.getInstance(modal).hide();
        } catch {
            error.textContent = 'Không thể kết nối với máy chủ. Vui lòng thử lại.';
        } finally {
            submit.disabled = false;
        }
    });
}

// So sánh với cả số lượng đã có trong giỏ. PHP kiểm tra lại khi ghi dữ liệu.
const quantities = document.querySelectorAll('.quantity-input');
for (const field of quantities) {
    const message = document.createElement('small');
    message.className = 'd-block text-danger mt-1';
    message.setAttribute('role', 'alert');
    field.after(message);

    function checkStock() {
        const stock = Number(field.max);
        const inCart = Number(field.dataset.inCart || 0);
        const desired = Number(field.value) + inCart;
        let problem = '';
        if (desired > stock) {
            problem = 'Kho chỉ còn ' + stock + ' sản phẩm.';
            if (inCart > 0) problem += ' Giỏ đã có ' + inCart + '.';
        }
        message.textContent = problem;
        field.setCustomValidity(problem);
        field.classList.toggle('is-invalid', problem !== '');
    }
    field.addEventListener('input', checkStock);
    field.addEventListener('invalid', checkStock);
    checkStock();
}

// Nếu đang sửa giỏ, yêu cầu lưu số lượng trước khi sang bước đặt hàng.
const checkout = document.getElementById('checkout-link');
if (checkout) {
    checkout.addEventListener('click', function (event) {
        const form = document.getElementById('cart-quantities');
        if (!form.reportValidity()) {
            event.preventDefault();
            return;
        }
        for (const field of quantities) {
            if (field.value !== field.defaultValue) {
                event.preventDefault();
                form.requestSubmit();
                return;
            }
        }
    });
}

const minPrice = document.getElementById('min_price');
const maxPrice = document.getElementById('max_price');
if (minPrice && maxPrice) {
    function checkPrices() {
        const reversed = minPrice.value && maxPrice.value && Number(minPrice.value) > Number(maxPrice.value);
        maxPrice.setCustomValidity(reversed ? 'Giá đến phải lớn hơn hoặc bằng giá từ.' : '');
    }
    minPrice.addEventListener('input', checkPrices);
    maxPrice.addEventListener('input', checkPrices);
    checkPrices();
}

// Xem ảnh ngay trên máy. Chỉ khi lưu biểu mẫu, tệp mới được gửi đến Laravel.
const editor = document.getElementById('product-editor');
if (editor) {
    const form = editor.elements;
    const photo = document.getElementById('upload-preview');
    const label = document.getElementById('upload-label');
    const reset = document.getElementById('reset-upload');
    const initialPhoto = photo.src;
    const initialLabel = label.textContent;
    let localPhoto = '';

    function updatePhoto() {
        if (localPhoto) URL.revokeObjectURL(localPhoto);
        const file = form.image.files[0];
        form.image.setCustomValidity('');
        if (file && (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 5242880)) {
            form.image.setCustomValidity('Chọn ảnh JPG, PNG hoặc WebP tối đa 5 MB.');
            form.image.reportValidity();
        }
        localPhoto = file && form.image.validity.valid ? URL.createObjectURL(file) : '';
        photo.src = localPhoto || initialPhoto;
        label.textContent = localPhoto ? file.name : initialLabel;
        reset.hidden = !file;
    }
    form.image.addEventListener('change', updatePhoto);
    reset.addEventListener('click', function () {
        form.image.value = '';
        updatePhoto();
    });

    document.getElementById('show-draft').addEventListener('click', function () {
        document.getElementById('draft-image').src = photo.src;
        document.getElementById('draft-category').textContent = form.category.value || 'Chưa phân loại';
        document.getElementById('draft-name').textContent = form.namedItem('name').value || 'Tên sản phẩm';
        document.getElementById('draft-price').textContent = Number(form.price.value).toLocaleString('vi-VN') + ' ₫';
        document.getElementById('draft-description').textContent = form.description.value || 'Chưa có mô tả';
        const status = document.getElementById('is_active').checked ? 'Hiển thị' : 'Đã ẩn';
        document.getElementById('draft-status').textContent = status + ' · Tồn kho ' + Number(form.stock.value);
    });
}
