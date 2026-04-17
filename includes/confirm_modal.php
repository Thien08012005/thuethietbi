<!-- 
    Hộp thoại xác nhận dùng cho hệ thống CHO THUÊ THIẾT BỊ
-->
<div class="modal fade" id="petConfirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">

            <div class="modal-header border-0 bg-light rounded-top-4 py-3">
                <h5 class="modal-title fw-bold text-dark" id="confirmModalLabel">
                    <i class="fa-solid fa-circle-question text-warning me-2"></i> Xác nhận thao tác
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body py-4 px-4">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-opacity-10 bg-warning p-3 rounded-circle me-3">
                        <i class="fa-solid fa-triangle-exclamation text-warning fs-4"></i>
                    </div>
                    <div>
                        <p id="confirmMessage" class="mb-0 text-secondary fw-medium">
                            Bạn có chắc chắn muốn thực hiện thao tác với thiết bị này không?
                        </p>
                    </div>
                </div>
            </div>

            <div class="modal-footer border-0 bg-light rounded-bottom-4 py-3">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                    Hủy bỏ
                </button>
                <a id="confirmBtn" href="#" class="btn rounded-pill px-4 shadow-sm" style="background-color: #34C9A5; color: white;">
                    Đồng ý !
                </a>
            </div>

        </div>
    </div>
</div>

<script>
function showConfirmModal(message, url, type = 'primary') {
    const modal = new bootstrap.Modal(document.getElementById('petConfirmModal'));
    const msgElement = document.getElementById('confirmMessage');
    const btnElement = document.getElementById('confirmBtn');

    msgElement.innerText = message;
    btnElement.setAttribute('href', url);

    if (type === 'danger') {
        btnElement.style.backgroundColor = '#dc3545';
    } else {
        btnElement.style.backgroundColor = '#34C9A5';
    }

    modal.show();
}
</script>

<style>
#petConfirmModal .modal-content {
    animation: modalFadeIn 0.3s ease-out;
}

@keyframes modalFadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

#confirmBtn:hover {
    filter: brightness(90%);
    transform: translateY(-1px);
    transition: 0.2s;
}
</style>