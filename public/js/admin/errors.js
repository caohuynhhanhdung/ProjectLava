// modal.js

// ==== Lấy các element modal ====
const modal = document.getElementById('modal');
const modalTitle = document.getElementById('modalTitle');
const modalDesc = document.getElementById('modalDesc');
const modalCategory = document.getElementById('modalCategory');
const modalLevel = document.getElementById('modalLevel');
const modalReporter = document.getElementById('modalReporter');
const modalDate = document.getElementById('modalDate');
const modalStatus = document.getElementById('modalStatus');
const modalHandler = document.getElementById('modalHandler');

const closeModal = document.getElementById('closeModal');
const closeModalBtn = document.getElementById('closeModalBtn');

// ==== Lấy tất cả nút "Xem chi tiết" trong bảng ====
const viewBtns = document.querySelectorAll('button[title="Xem chi tiết"]');

// ==== Hàm trả về class màu theo Mức độ ====
function getLevelColor(level) {
    switch(level.trim()) {
        case 'Cao': return 'bg-orange-100 text-orange-800';
        case 'Trung bình': return 'bg-yellow-100 text-yellow-800';
        case 'Thấp': return 'bg-blue-100 text-blue-800';
        case 'Nghiêm trọng': return 'bg-red-100 text-red-800';
        default: return 'bg-gray-100 text-gray-800';
    }
}

// ==== Hàm trả về class màu theo Trạng thái ====
function getStatusColor(status) {
    switch(status.trim()) {
        case 'Mới': return 'bg-purple-100 text-purple-800';
        case 'Đang xử lý': return 'bg-blue-100 text-blue-800';
        case 'Đã giải quyết': return 'bg-green-100 text-green-800';
        default: return 'bg-gray-100 text-gray-800';
    }
}

// ==== Mở modal khi click nút "Xem chi tiết" ====
viewBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        const row = btn.closest('tr'); // dòng chứa nút
        modal.dataset.errorId = row.dataset.id;
        // Lấy dữ liệu từ các cột
        const titleText = row.querySelector('td:nth-child(1) p.text-sm').textContent;
        const descText = row.querySelector('td:nth-child(1) p.text-xs').textContent;
        const categoryText = row.querySelector('td:nth-child(2) span').textContent;
        const levelText = row.querySelector('td:nth-child(3) span').textContent;
        const statusText = row.querySelector('td:nth-child(4) span').textContent;
        const reporterText = row.querySelector('td:nth-child(5)').textContent;
        const dateText = row.querySelector('td:nth-child(6)').textContent;
        const handlerText = "Admin"; // nếu bạn có cột Người xử lý, lấy tương tự

        // Điền dữ liệu vào modal
        modalTitle.textContent = titleText;
        modalDesc.textContent = descText;
        modalCategory.textContent = categoryText;
        modalLevel.textContent = levelText;
        modalStatus.textContent = statusText;
        modalReporter.textContent = reporterText;
        modalDate.textContent = dateText;
        modalHandler.textContent = handlerText;

        // Gán màu dựa vào giá trị
        modalLevel.className = `inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium whitespace-nowrap ${getLevelColor(levelText)}`;
        modalStatus.className = `inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium whitespace-nowrap ${getStatusColor(statusText)}`;
        
        const statusMap = {
            "Mới": "new",
            "Đang xử lý": "in-progress",
            "Đã giải quyết": "resolved"
        };

        document.getElementById("modalStatusSelect").value =
            statusMap[statusText.trim()];

        // Hiển thị modal
        modal.classList.remove('hidden');
    });
});
const modalStatusSelect = document.getElementById('modalStatusSelect');

modalStatusSelect.addEventListener('change', () => {

    const mapText = {
        new: 'Mới',
        'in-progress': 'Đang xử lý',
        resolved: 'Đã giải quyết'
    };

    const text = mapText[modalStatusSelect.value];

    modalStatus.textContent = text;
    modalStatus.className =
        `inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium whitespace-nowrap
        ${getStatusColor(text)}`;
});

// ==== Đóng modal khi click nút "X" hoặc "Đóng" ====
// closeModal.addEventListener('click', () => modal.classList.add('hidden'));
//closeModalBtn.addEventListener('click', () => modal.classList.add('hidden'));
closeModal.addEventListener('click', closeAndSave);
closeModalBtn.addEventListener('click', closeAndSave);

// ==== Đóng modal khi click nền đen ====
modal.addEventListener('click', (e) => {
    if (e.target.id === 'modal') {
        modal.classList.add('hidden');
    }
});

// ======================================================
// ==== THÊM HÀM LƯU TRẠNG THÁI & ĐÓNG MODAL (NEW) ====
// ======================================================

function closeAndSave() {

    const statusSelect = document.getElementById('modalStatusSelect');
    const errorId = modal.dataset.errorId;
    if (!errorId) {
        modal.classList.add('hidden');
        return;
    }

    const mapText = {
        new: 'Mới',
        'in-progress': 'Đang xử lý',
        resolved: 'Đã giải quyết'
    };

    const newText = mapText[statusSelect.value];

    // ===== 1. UPDATE TABLE TRƯỚC =====
    const row = document.querySelector(`tr[data-id="${errorId}"]`);
    if (row) {
        const badge = row.children[3]?.querySelector('span');
        if (badge) {
            badge.innerText = newText;
            badge.className =
                `inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium whitespace-nowrap
                ${getStatusColor(newText)}`;
        }
    }

    // ===== 2. ĐÓNG MODAL NGAY =====
    modal.classList.add('hidden');

    // ===== 3. GỬI REQUEST LƯU DB (BACKGROUND) =====
    fetch(`/admin/errors/${errorId}/update-status`, {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute('content'),
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            status: statusSelect.value
        })
    })
    .then(res => {
        if (!res.ok) throw new Error('Update failed');
        return res.json();
    })
    .catch(err => {
        console.error(err);
        alert('❌ Không thể lưu trạng thái (DB)');
    });
}




let currentLevel = "all";
let currentStatus = "all";

document.addEventListener("click", (e) => {

    const filterBtn = e.target.closest(".filter-btn");
    if (!filterBtn) return;
    e.preventDefault();

    const isLevel  = filterBtn.classList.contains("level-btn");
    const isStatus = filterBtn.classList.contains("status-btn");

    // ================= RESET TRONG GROUP =================
    const groupBtns = document.querySelectorAll(
        isLevel ? ".level-btn" : ".status-btn"
    );

    groupBtns.forEach(btn => {

        const text = btn.innerText.trim();

        // ----- TẤT CẢ -----
        if (text === "Tất cả") {
            btn.classList.remove("bg-gray-900", "text-white");
            btn.classList.add("bg-gray-100", "text-gray-700", "hover:bg-gray-200");
            return;
        }

        // ----- NGHIÊM TRỌNG -----
        if (text === "Nghiêm trọng") {
            btn.classList.remove("bg-red-200");
            btn.classList.add("bg-red-100", "hover:bg-red-200");
            return;
        }

        // ----- CAO -----
        if (text === "Cao") {
            btn.classList.remove("bg-orange-200");
            btn.classList.add("bg-orange-100", "hover:bg-orange-200");
            return;
        }

        // ----- TRUNG BÌNH -----
        if (text === "Trung bình") {
            btn.classList.remove("bg-yellow-200");
            btn.classList.add("bg-yellow-100", "hover:bg-yellow-200");
            return;
        }

        // ----- THẤP -----
        if (text === "Thấp") {
            btn.classList.remove("bg-blue-200");
            btn.classList.add("bg-blue-100", "hover:bg-blue-200");
            return;
        }

        // ----- MỚI -----
        if (text === "Mới") {
            btn.classList.remove("bg-purple-200");
            btn.classList.add("bg-purple-100", "hover:bg-purple-200");
            return;
        }

        // ----- ĐANG XỬ LÝ -----
        if (text === "Đang xử lý") {
            btn.classList.remove("bg-blue-200");
            btn.classList.add("bg-blue-100", "hover:bg-blue-200");
            return;
        }

        // ----- ĐÃ GIẢI QUYẾT -----
        if (text === "Đã giải quyết") {
            btn.classList.remove("bg-green-200");
            btn.classList.add("bg-green-100", "hover:bg-green-200");
            return;
        }

    });

    // ================= SET ACTIVE BUTTON =================
    const activeText = filterBtn.innerText.trim();

    // TẤT CẢ
    if (activeText === "Tất cả") {
        filterBtn.classList.remove("bg-gray-100", "text-gray-700", "hover:bg-gray-200");
        filterBtn.classList.add("bg-gray-900", "text-white");
    }

    // NGHIÊM TRỌNG
    if (activeText === "Nghiêm trọng") {
        filterBtn.classList.remove("bg-red-100", "hover:bg-red-200");
        filterBtn.classList.add("bg-red-200");
    }

    // CAO
    if (activeText === "Cao") {
        filterBtn.classList.remove("bg-orange-100", "hover:bg-orange-200");
        filterBtn.classList.add("bg-orange-200");
    }

    // TRUNG BÌNH
    if (activeText === "Trung bình") {
        filterBtn.classList.remove("bg-yellow-100", "hover:bg-yellow-200");
        filterBtn.classList.add("bg-yellow-200");
    }

    // THẤP
    if (activeText === "Thấp") {
        filterBtn.classList.remove("bg-blue-100", "hover:bg-blue-200");
        filterBtn.classList.add("bg-blue-200");
    }

    // MỚI
    if (activeText === "Mới") {
        filterBtn.classList.remove("bg-purple-100", "hover:bg-purple-200");
        filterBtn.classList.add("bg-purple-200");
    }

    // ĐANG XỬ LÝ
    if (activeText === "Đang xử lý") {
        filterBtn.classList.remove("bg-blue-100", "hover:bg-blue-200");
        filterBtn.classList.add("bg-blue-200");
    }

    // ĐÃ GIẢI QUYẾT
    if (activeText === "Đã giải quyết") {
        filterBtn.classList.remove("bg-green-100", "hover:bg-green-200");
        filterBtn.classList.add("bg-green-200");
    }

    // ================= UPDATE FILTER VALUE =================
    const value = activeText;

    if (isLevel)
        currentLevel = value === "Tất cả" ? "all" : value;

    if (isStatus)
        currentStatus = value === "Tất cả" ? "all" : value;

    // ================= FILTER TABLE =================
    const rows = document.querySelectorAll("tbody tr");

    rows.forEach(row => {

        const level  = row.children[2].innerText.trim();
        const status = row.children[3].innerText.trim();

        const matchLevel =
            currentLevel === "all" || level === currentLevel;

        const matchStatus =
            currentStatus === "all" || status === currentStatus;

        row.style.display = (matchLevel && matchStatus) ? "" : "none";

    });

});

document.addEventListener("click", function (e) {
    const btn = e.target.closest("[data-action]");
    if (!btn) return;

    const action = btn.dataset.action;
    if (action !== "mark-done") return;

    const row = btn.closest("tr");
    modal.dataset.errorId = row.dataset.id;

    if (!row) return;

    const errorId = row.dataset.id; // Yêu cầu <tr data-id="{{ $error->id }}">

    /* Tìm cột TRẠNG THÁI */
    const statusCell = row.children[3]; // cột thứ 4 là trạng thái
    const badge = statusCell.querySelector("span");

    if (!badge) return;

    /* Nếu đã giải quyết rồi thì thôi */
    if (badge.innerText.trim() === "Đã giải quyết") return;

    /* Gửi PATCH request tới server */
    fetch(`/admin/errors/${errorId}/resolve`, {
        method: "PATCH",
        headers: {
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
            "Content-Type": "application/json"
        }
    })
    .then(res => {
        if (!res.ok) throw new Error("Không thể cập nhật trạng thái");

        return res.json(); // Nếu bạn trả về JSON từ controller
    })
    .then(data => {
        // CẬP NHẬT TRANG THÁI TRÊN GIAO DIỆN
        badge.innerText = "Đã giải quyết";
        badge.classList.remove("bg-blue-100","text-blue-800","bg-purple-100","text-purple-800");
        badge.classList.add("bg-green-100","text-green-800");

        // ẨN NÚT ✅
        btn.remove();

        // Thông báo
        alert("✅ Đã cập nhật trạng thái: Đã giải quyết");
    })
    .catch(err => {
        console.error(err);
        alert("❌ Lỗi! Không thể cập nhật trạng thái.");
    });
});


document.addEventListener("click", function(e) {

    const btn = e.target.closest("[data-action]");
    if (!btn) return;

    // ===== XÓA DÒNG =====
    if (btn.dataset.action === "delete-row") {

        const row = btn.closest("tr");
        if (!row) return;

        const title =
            row.querySelector(".text-sm.font-medium")?.innerText ||
            "mục này";

        const cf = confirm(`❗Bạn có chắc muốn xóa:\n\n"${title}" ?`);

        if (!cf) return;

        // Xóa dòng khỏi table
        row.remove();

        alert(`🗑️ Đã xóa "${title}" thành công`);
    }

});

document.addEventListener("DOMContentLoaded", () => {

    const searchInput = document.getElementById("searchBugInput");
    if (!searchInput) return;

    const rows = document.querySelectorAll("tbody tr");

    searchInput.addEventListener("input", () => {

        const keyword = searchInput.value
            .toLowerCase()
            .trim();

        rows.forEach(row => {

            // Lấy 3 nội dung cần tìm
            const errorName = row
                .querySelector("td:nth-child(1)") // Cột Lỗi
                ?.innerText
                .toLowerCase();

            const category = row
                .querySelector("td:nth-child(2)") // Cột Danh mục
                ?.innerText
                .toLowerCase();

            const reporter = row
                .querySelector("td:nth-child(5)") // Cột Người báo cáo
                ?.innerText
                .toLowerCase();

            // Ghép 3 field lại
            const data = `${errorName} ${category} ${reporter}`;

            // Lọc
            const match = data.includes(keyword);

            row.style.display = match ? "" : "none";
        });

    });

});
