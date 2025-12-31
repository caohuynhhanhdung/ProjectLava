// ===================================================
// ADD STATUS MODAL
// ===================================================

const openAddStatusBtn = document.getElementById("openAddStatus");
const addStatusModal = document.getElementById("addStatusModal");

// OPEN
openAddStatusBtn?.addEventListener("click", () => {
    addStatusModal.classList.remove("hidden");
});

// CLOSE
document.addEventListener("click", (e) => {
    const btn = e.target.closest("[data-close-status-add]");
    if (!btn) return;

    addStatusModal.classList.add("hidden");
});

// BACKDROP
addStatusModal?.addEventListener("click", e => {
    if (e.target === addStatusModal)
        addStatusModal.classList.add("hidden");
});


// ===================================================
// EDIT STATUS MODAL
// ===================================================

const editStatusModal = document.getElementById("editStatusModal");

const statusName = document.getElementById("editStatusName");
const statusDesc = document.getElementById("editStatusDesc");
const statusColor = document.getElementById("editStatusColor");

document.addEventListener("click", e => {
    const btn = e.target.closest(".edit-status-btn");
    if (!btn) return;

    e.preventDefault();

    // OPEN MODAL
    editStatusModal.classList.remove("hidden");

    // FILL DATA FROM DATA-ATTR
    statusName.value = btn.dataset.name || "";
    statusDesc.value = btn.dataset.desc || "";
    statusColor.value = btn.dataset.color || "gray";

    // SET FORM ACTION
    const form = document.getElementById("editStatusForm");
    form.action = `/admin/statuses/${btn.dataset.id}`;
});


// CLOSE
document.addEventListener("click", e => {
    const closeBtn = e.target.closest("[data-close-status-edit]");
    if (!closeBtn) return;

    editStatusModal.classList.add("hidden");
});

// BACKDROP
editStatusModal?.addEventListener("click", e => {
    if (e.target === editStatusModal)
        editStatusModal.classList.add("hidden");
});


// ===================================================
// ADD LEVEL MODAL
// ===================================================

const openAddLevelBtn = document.getElementById("openAddLevel");
const addLevelModal = document.getElementById("addLevelModal");

// OPEN
openAddLevelBtn?.addEventListener("click", () => {
    addLevelModal.classList.remove("hidden");
});

// CLOSE
document.addEventListener("click", e => {
    const btn = e.target.closest("[data-close-level-add]");
    if (!btn) return;

    addLevelModal.classList.add("hidden");
});

// BACKDROP
addLevelModal?.addEventListener("click", e => {
    if (e.target === addLevelModal)
        addLevelModal.classList.add("hidden");
});


// ===================================================
// EDIT LEVEL MODAL
// ===================================================

const editLevelModal = document.getElementById("editLevelModal");

const levelName = document.getElementById("editLevelName");
const levelValue = document.getElementById("editLevel");
const levelColor = document.getElementById("editLevelColor");

let currentLevelCard = null;

// OPEN + LOAD DATA
document.addEventListener("click", e => {

    const btn = e.target.closest(".edit-level-btn");
    if (!btn) return;

    e.preventDefault();

    currentLevelCard = btn.closest(".border");
    if (!currentLevelCard) return;

    const titleEl = currentLevelCard.querySelector("span");
    const levelEl = currentLevelCard.querySelector(".text-gray-500");

    const name = titleEl?.innerText.trim() || "";
    let level = levelEl?.innerText.replace("Cấp", "").trim() || "1";

    const bgClass = [...titleEl.classList]
        .find(c => /^bg-.*-100$/.test(c));

    let color = "gray";
    if (bgClass) color = bgClass.replace("bg-", "").replace("-100", "");

    levelName.value = name;
    levelValue.value = level;
    levelColor.value = color;

    editLevelModal.classList.remove("hidden");
});

// CLOSE
document.addEventListener("click", e => {
    const btn = e.target.closest("[data-close-level-edit]");
    if (!btn) return;

    editLevelModal.classList.add("hidden");
});

// BACKDROP
editLevelModal?.addEventListener("click", e => {
    if (e.target === editLevelModal)
        editLevelModal.classList.add("hidden");
});

const editLevelForm = document.getElementById("editLevelForm");

document.addEventListener("click", e => {
    const btn = e.target.closest(".edit-level-btn");
    if (!btn) return;

    e.preventDefault();

    const id = btn.dataset.id;
    editLevelForm.action = `/admin/levels/${id}`;

    levelName.value = btn.dataset.name;
    levelValue.value = btn.dataset.level;
    levelColor.value = btn.dataset.color;

    editLevelModal.classList.remove("hidden");
});

// ===================================================
// SEND NOTIFICATION MODAL
// ===================================================

// Nút mở modal "Gửi thông báo"
const openNotifyModalBtn = document.getElementById("openNotifyModal");
const notifyModal = document.getElementById("notifyModal");
const closeNotifyModalBtn = document.getElementById("closeNotifyModal");
const cancelNotifyModalBtn = document.getElementById("cancelNotifyModal");

// ===== OPEN MODAL =====
openNotifyModalBtn?.addEventListener("click", () => {
    notifyModal.classList.remove("hidden");
});

// ===== CLOSE MODAL (X & HỦY) =====
document.addEventListener("click", (e) => {

    // Nút đóng X
    if (e.target.closest("#closeNotifyModal")) {
        notifyModal.classList.add("hidden");
        return;
    }

    // Nút Hủy
    if (e.target.closest("#cancelNotifyModal")) {
        notifyModal.classList.add("hidden");
        return;
    }
});

// ===== CLICK BACKDROP ĐỂ ĐÓNG =====
notifyModal?.addEventListener("click", (e) => {
    if (e.target === notifyModal) {
        notifyModal.classList.add("hidden");
    }
});

// ===================================================
// MAINTENANCE
// ===================================================

document.getElementById('toggleMaintenanceBtn').addEventListener('click', function () {
    const message = document.getElementById('maintenanceMessage').value;

    fetch('/admin/settings/toggleMaintenance', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ message: message })
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Đã thay đổi trạng thái bảo trì!');
                location.reload();
            }
        })
        .catch(error => console.error('Error:', error));
});