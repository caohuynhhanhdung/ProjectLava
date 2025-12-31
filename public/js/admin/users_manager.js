/* ============ ADD USER MODAL ============ */

// ==========================
// OPEN ADD MODAL
// ==========================
document.addEventListener("click", (e) => {
    const openBtn = e.target.closest("#openAddUserModal");
    if (!openBtn) return;

    document.getElementById("addUserModal")
        ?.classList.remove("hidden");
});

// ==========================
// CLOSE ADD MODAL
// ==========================
document.addEventListener("click", (e) => {

    const closeBtn  = e.target.closest("#closeModalBtn");
    const cancelBtn = e.target.closest("#cancelBtn");
    const overlay   = e.target.closest("#addUserModal");

    if (closeBtn || cancelBtn || (overlay && e.target === overlay)) {
        document.getElementById("addUserModal")
            ?.classList.add("hidden");
    }
});


/* ======================================================================== */
/* ========================= EDIT USER MODAL ============================== */
/* ======================================================================== */

/*
✅ FIX:
- KHÔNG lấy text từ <tr> nữa
- Sử dụng data-* gắn trong nút edit:
  data-user-id
  data-user-name
  data-user-email
  data-user-phone
*/

// ==========================
// OPEN EDIT MODAL + FILL DATA
// ==========================
document.addEventListener("click", (e) => {

    const btn = e.target.closest("[data-open-edit-modal]");
    if (!btn) return;

    const modal = document.getElementById("editUserModal");
    const form  = modal.querySelector("#editForm");      // ✅ FIX

    // ====== LẤY DATA TỪ DATASET ======
    const id    = btn.dataset.userId;                    // ✅ FIX
    const name  = btn.dataset.userName;
    const email = btn.dataset.userEmail;
    const phone = btn.dataset.userPhone;

    // ====== SET ACTION FORM ======
    form.action = `/admin/users/update/${id}`;           // ✅ FIX

    // ====== FILL VALUE INPUT ======
    modal.querySelector("#edit_name").value  = name  || "";
    modal.querySelector("#edit_email").value = email || "";
    modal.querySelector("#edit_phone").value = phone || "";

    // ====== SHOW MODAL ======
    modal.classList.remove("hidden");
});


// ==========================
// CLOSE EDIT MODAL
// ==========================
document.addEventListener("click", (e) => {

    const closeBtn  = e.target.closest("#closeEditModalBtn");
    const cancelBtn = e.target.closest("#cancelEditBtn");
    const overlay   = e.target.closest("#editUserModal");

    if (closeBtn || cancelBtn || (overlay && e.target === overlay)) {
        closeEditModal();
    }

});

function closeEditModal() {
    document.getElementById("editUserModal")
        ?.classList.add("hidden");
}



/* ======================================================================== */
/* =========================== FILTER USERS =============================== */
/* ======================================================================== */

document.addEventListener("click", (e) => {

    const filterBtn = e.target.closest(".filter-btn");
    if (!filterBtn) return;

    e.preventDefault();

    const filter = filterBtn.dataset.filter;
    const rows   = document.querySelectorAll("#usersTableBody tr");

    rows.forEach(row => {

        if (filter === "all") {
            row.style.display = "";
        } else {
            row.style.display =
                row.dataset.status === filter ? "" : "none";
        }

    });

    // ===== BUTTON UI =====
    document.querySelectorAll(".filter-btn").forEach(btn => {

        btn.classList.remove(
            "bg-blue-600",
            "bg-green-600",
            "bg-red-600",
            "text-white"
        );

        btn.classList.add(
            "bg-gray-100",
            "text-gray-700",
            "hover:bg-gray-200"
        );

        if (btn === filterBtn) {

            btn.classList.remove(
                "bg-gray-100",
                "text-gray-700",
                "hover:bg-gray-200"
            );

            if (filter === "all")
                btn.classList.add("bg-blue-600","text-white");

            if (filter === "active")
                btn.classList.add("bg-green-600","text-white");

            if (filter === "locked")
                btn.classList.add("bg-red-600","text-white");

        }

    });

});



/* ======================================================================== */
/* ====================== RESET - LOCK - DELETE =========================== */
/* ======================================================================== */

document.addEventListener("click", (e) => {

    /* ================= RESET ================= */
    const resetBtn = e.target.closest("[data-reset-password]");

    if (resetBtn) {

        const name = resetBtn.dataset.userName || "User";     // ✅ FIX

        if (!confirm(`Reset mật khẩu "${name}" về 123456?`))
            return;

        alert(`✅ Password của "${name}" đã reset!`);
    }



    /* ================= LOCK USER ================= */
    const lockBtn = e.target.closest("[data-lock-user]");

    if (lockBtn) {

        const row = lockBtn.closest("tr");
        row.dataset.status = "locked";

        const statusEl = row.querySelector("td:nth-child(3) span");

        statusEl.className =
            "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800";

        statusEl.innerText = "Bị khóa";

        lockBtn.outerHTML = `
            <button data-unlock-user
                class="w-8 h-8 flex items-center justify-center text-green-600 hover:bg-green-50 rounded-lg"
                title="Mở khóa">
                <i class="ri-check-line"></i>
            </button>
        `;
    }



    /* ================= UNLOCK USER ================= */
    const unlockBtn = e.target.closest("[data-unlock-user]");

    if (unlockBtn) {

        const row = unlockBtn.closest("tr");
        row.dataset.status = "active";

        const statusEl = row.querySelector("td:nth-child(3) span");

        statusEl.className =
            "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800";

        statusEl.innerText = "Hoạt động";

        unlockBtn.outerHTML = `
            <button data-lock-user
                class="w-8 h-8 flex items-center justify-center text-red-600 hover:bg-red-50 rounded-lg"
                title="Khóa tài khoản">
                <i class="ri-forbid-line"></i>
            </button>
        `;
    }



    /* ================= DELETE USER ================= */
    const deleteBtn = e.target.closest("[data-delete-user]");

    if (deleteBtn) {

        const name = deleteBtn.dataset.userName || "User";        // ✅ FIX

        if (!confirm(`Xóa tài khoản "${name}" ?`))
            return;

        deleteBtn.closest("tr");
        deleteBtn.closest("tr").remove();                         // ✅ FIX
    }

});


/* ======================================================================== */
/* =============================== SEARCH ================================= */
/* ======================================================================== */

document.addEventListener("DOMContentLoaded", () => {

    const searchInput = document.getElementById("searchInput");
    if (!searchInput) return;

    searchInput.addEventListener("input", function () {

        const keyword = this.value.toLowerCase().trim();

        document.querySelectorAll("#usersTableBody tr")
            .forEach(row => {

                const match =
                    row.innerText.toLowerCase()
                        .includes(keyword);

                row.style.display = match ? "" : "none";

            });
    });

});
