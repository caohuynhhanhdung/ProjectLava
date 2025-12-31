document.addEventListener("click", async function (e) {

    const btn = e.target.closest("[data-action]");
    if (!btn) return;

    const action = btn.dataset.action;
    const row = btn.closest("tr");
    const id = btn.dataset.id;

    /* ================= SAVE SETTINGS ================= */
    if (action === "save-settings") {

        const form = document.getElementById("backupSettings");
        const formData = new FormData(form);

        const res = await fetch("/admin/backup/settings", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            },
            body: formData
        });

        const json = await res.json();

        alert(json.success ? "✅ Đã lưu cài đặt!" : "❌ Lỗi khi lưu");

        return;
    }

    /* ================= RESTORE ================= */
    if (action === "restore") {

        if (!confirm("Khôi phục bản backup này ?")) return;

        const res = await fetch(`/admin/backup/restore/${id}`, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            }
        });

        const json = await res.json();

        alert(json.success ? "✅ Khôi phục thành công!" : "❌ Restore lỗi");

        return;
    }

    /* ================= DELETE ================= */
    if (action === "delete") {

        if (!confirm("Xóa bản backup này ?")) return;

        const res = await fetch(`/admin/backup/${id}`, {
            method: "DELETE",
            headers: {
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            }
        });

        const json = await res.json();

        if (json.success) {
            row.remove();
            alert("🗑️ Đã xóa");
        } else {
            alert("❌ Không thể xóa");
        }

    }
});
