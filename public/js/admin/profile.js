document.addEventListener("click", (e) => {

    /* ================= OPEN MODAL ================= */
    const openBtn = e.target.closest("[data-open-edit-modal]");
    if (openBtn) {
        const modal = document.getElementById("editModal");
        modal.classList.remove("hidden");

        // fill dữ liệu từ profile -> form
        document.querySelectorAll("[data-edit-input]").forEach(input => {
            const field = input.dataset.editInput;
            const source = document.querySelector(`[data-field="${field}"]`);

            if (source) {
                input.value = source.innerText.trim();
            }
        });
    }


    /* ================= CLOSE MODAL ================= */
    const closeBtn = e.target.closest("[data-close-modal]");
    if (closeBtn) {
        document.getElementById("editModal").classList.add("hidden");
    }

    /* ================= SAVE ================= */
    /* ================= SAVE ================= */
    const saveBtn = e.target.closest("[data-save-modal]");
    if (saveBtn) {
        const data = {};
        document.querySelectorAll("[data-edit-input]").forEach(input => {
            data[input.dataset.editInput] = input.value.trim();
        });

        fetch("/admin/profile/update", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(data)
        })
        .then(res => res.json())
        .then(res => {
            if(res.success){
                // cập nhật DOM
                for(let key in res.user){
                    const target = document.querySelector(`[data-field="${key}"]`);
                    if(target) target.innerText = res.user[key];
                }
                document.getElementById("editModal").classList.add("hidden");
                alert("Cập nhật thành công!");
            } else {
                alert("Cập nhật thất bại!");
            }
        });
    }
});

document.addEventListener("click", (e) => {

    /* ================= OPEN PASSWORD MODAL ================= */
    const openBtn = e.target.closest("[data-open-password-modal]");
    if (openBtn) {
        document.getElementById("passwordModal")
                .classList.remove("hidden");
    }


    /* ================= CLOSE MODAL ================= */
    const closeBtn = e.target.closest("[data-close-modal]");
    if (closeBtn) {
        document.getElementById("passwordModal")
                .classList.add("hidden");
    }


    /* ================= SAVE PASSWORD ================= */
    const saveBtn = e.target.closest("[data-save-password]");
    if (saveBtn) {

        /* ================= LẤY INPUT ================= */
        const inputs = document.querySelectorAll(
            "#passwordModal input[type='password']"
        );

        const currentPass = inputs[0].value.trim();
        const newPass     = inputs[1].value.trim();
        const confirmPass = inputs[2].value.trim();

        /* ================= VALIDATE CLIENT ================= */
        if (!currentPass || !newPass || !confirmPass) {
            alert("Vui lòng nhập đầy đủ thông tin!");
            return;
        }

        if (newPass.length < 6) {
            alert("Mật khẩu phải ít nhất 6 ký tự");
            return;
        }

        if (newPass !== confirmPass) {
            alert("Xác nhận mật khẩu không khớp");
            return;
        }

        /* ================= GỬI AJAX VỀ LARAVEL ================= */
        fetch("/admin/profile/change-password", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",

                // CSRF token BẮT BUỘC cho Laravel
                "X-CSRF-TOKEN": document
                    .querySelector('meta[name="csrf-token"]')
                    .getAttribute("content")
            },
            body: JSON.stringify({
                // ⚠️ TÊN FIELD PHẢI TRÙNG validate trong controller
                current_password: currentPass,
                new_password: newPass,
                new_password_confirmation: confirmPass
            })
        })
        .then(res => res.json())
        .then(data => {

            /* ================= XỬ LÝ RESPONSE ================= */
            if (!data.success) {
                alert(data.message || "Đổi mật khẩu thất bại");
                return;
            }

            alert("Đổi mật khẩu thành công!");

            // Đóng modal
            document.getElementById("passwordModal")
                    .classList.add("hidden");

            // Clear input sau khi đổi thành công
            inputs.forEach(input => input.value = "");
        })
        .catch(() => {
            alert("Lỗi hệ thống, vui lòng thử lại");
        });
    }
});

document.getElementById('avatarInput')?.addEventListener('change', function () {
    const formData = new FormData();
    formData.append('avatar', this.files[0]);

    fetch('/admin/profile/avatar', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            document.querySelectorAll('.user-avatar').forEach(img => {
                img.src = data.avatar;
            });
        }
    });
});

