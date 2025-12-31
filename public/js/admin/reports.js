document.addEventListener("click", function (e) {

    const btn = e.target.closest("[data-action]");
    if (!btn) return;

    const action = btn.dataset.action;
    const row = btn.closest("tr");

    // Lấy tên báo cáo từ cột đầu
    const name = row?.querySelector(".text-sm.font-medium")?.innerText || "Báo cáo";

    /* ========= TẢI BÁO CÁO ========= */
    if (action === "download-report") {

        alert(`📥 Bản báo cáo "${name}" đang được tải xuống...`);

        // Tích hợp API Laravel sau này:
        // window.location.href = `/reports/download?name=${encodeURIComponent(name)}`;

        return;
    }

    /* ========= XÓA BÁO CÁO ========= */
    if (action === "delete-report") {

        const confirmDelete = confirm(
            `❗ Bạn có chắc chắn muốn xóa báo cáo:\n\n"${name}" ?`
        );

        if (!confirmDelete) return;

        // Xóa dòng html
        row.remove();

        alert(`🗑️ Đã xóa báo cáo:\n"${name}"`);
    }

});

document.addEventListener("click", function (e) {
    const btn = e.target.closest("[data-action]");
    if (!btn) return;

    const action = btn.dataset.action;

    // ================= TẠO BÁO CÁO =================
    if (action === "create-report") {
        const type = btn.dataset.type;

        document.querySelector("#report_type").value = type;
        document.querySelector("#reportForm").submit();
        return;
    }

    // ================= TẢI BÁO CÁO CŨ =================
    if (action === "download-report") {
        const row = btn.closest("tr");
        const name = row?.querySelector(".text-sm.font-medium")?.innerText || "Báo cáo";
        alert(`📥 Bản báo cáo "${name}" đang được tải xuống...`);
        return;
    }

    // ================= XÓA BÁO CÁO =================
    if (action === "delete-report") {
        const row = btn.closest("tr");
        const name = row?.querySelector(".text-sm.font-medium")?.innerText || "Báo cáo";

        if (!confirm(`❗ Bạn có chắc chắn muốn xóa báo cáo:\n"${name}" ?`)) return;

        row.remove();
        alert(`🗑️ Đã xóa báo cáo:\n"${name}"`);
    }
});

