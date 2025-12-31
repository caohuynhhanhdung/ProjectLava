/* ================= NOTIFICATION API ================= */
const NOTI_API = {
    list: '/admin/notifications',
    markRead: id => `/admin/notifications/${id}/read`,
    markAll: '/admin/notifications/read-all',
    delete: id => `/admin/notifications/${id}`,
};

const sidebar  = document.getElementById("sidebar");
const toggle   = document.getElementById("toggleSidebar");
const main     = document.getElementById("mainContent");

const title = document.getElementById("sidebarTitle");
const icon  = document.getElementById("sidebarIcon");

/* ===== Load trạng thái đã lưu ===== */
const saved = localStorage.getItem("sidebar");

if (saved === "true") {
    sidebar.classList.add("sidebar-collapsed");
    sidebar.classList.replace("w-64", "w-20");
    main.classList.replace("ml-64", "ml-20");
    title.classList.add("hidden");
    icon.classList.remove("hidden");
}

/* ===== Toggle ===== */
toggle.addEventListener("click", () => {

    sidebar.classList.toggle("sidebar-collapsed");
    const isCollapsed = sidebar.classList.contains("sidebar-collapsed");

    if (isCollapsed) {
        sidebar.classList.replace("w-64", "w-20");
        main.classList.replace("ml-64", "ml-20");
        title.classList.add("hidden");
        icon.classList.remove("hidden");
    } else {
        sidebar.classList.replace("w-20", "w-64");
        main.classList.replace("ml-20", "ml-64");
        icon.classList.add("hidden");
        title.classList.remove("hidden");
    }

    localStorage.setItem("sidebar", isCollapsed);
});

/* ================= USER MENU ================= */
const menuBtn = document.getElementById('userMenuBtn');
const userDropdown = document.getElementById('userMenuDropdown');
const userOverlay = document.getElementById('userMenuOverlay');

userDropdown.classList.add('hidden');
userOverlay.classList.add('hidden');

function toggleMenu() {
    userDropdown.classList.toggle('hidden');
    userOverlay.classList.toggle('hidden');
}

function closeMenu() {
    userDropdown.classList.add('hidden');
    userOverlay.classList.add('hidden');
}

menuBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    toggleMenu();
});

userOverlay.addEventListener('click', closeMenu);

document.addEventListener('click', (e) => {
    if (!userDropdown.contains(e.target) && !menuBtn.contains(e.target)) {
        closeMenu();
    }
});

/* ================= CONFIG ================= */
const BASE_PATH = "/public/html/admin/";
const DEFAULT_PAGE = "dashboard2.html";

/* ================= PAGE TITLES ================= */
const PAGE_TITLES = {
    "dashboard2.html": "Tổng quan",
    "backup2.html": "Sao lưu dữ liệu",
    "profile.html": "Thông tin cá nhân",
    "settings2.html": "Cài đặt hệ thống",
    "users_manager2.html": "Quản lý người dùng",
    "reports2.html": "Báo cáo thống kê",
    "errors2.html": "Báo lỗi hệ thống"
};

/* ================= LOAD PAGE ================= */
async function loadPage(page) {

    const main = document.getElementById("pageContent");
    main.style.opacity = "0";

    try {
        const res = await fetch(BASE_PATH + page);
        const html = await res.text();

        const parser = new DOMParser();
        const doc = parser.parseFromString(html, "text/html");
        const tpl = doc.querySelector("#pageContent");

        if (!tpl) {
            main.innerHTML = "<p class='text-red-500'>Không tìm thấy template #pageContent</p>";
            return;
        }

        main.innerHTML = tpl.innerHTML;

        const pageTitle = PAGE_TITLES[page] || "Admin Panel";
        document.title = pageTitle;
        document.getElementById("pageHeader").innerText = pageTitle;

        setActiveMenu(page);
        sessionStorage.setItem("CURRENT_PAGE", page);

        setTimeout(() => main.style.opacity = "1", 80);

    } catch (err) {
        main.innerHTML = "<p class='text-red-500'>Không load được trang</p>";
        console.error(err);
    }
}

/* ================= ACTIVE MENU ================= */
function setActiveMenu(page) {
    document.querySelectorAll("nav a[data-discover]").forEach(a => {
        const item = a.getAttribute("href").split("/").pop();
        a.classList.remove("bg-blue-50", "text-blue-600");
        if (item === page) {
            a.classList.add("bg-blue-50", "text-blue-600");
        }
    });
}

/* ================= FIRST LOAD ================= */
function loadPageOnStart() {
    let page = sessionStorage.getItem("CURRENT_PAGE");
    if (page && PAGE_TITLES[page]) {
        loadPage(page);
        return;
    }
    loadPage(DEFAULT_PAGE);
}

document.addEventListener("DOMContentLoaded", loadPageOnStart);

/* ================= NOTIFICATION ================= */
function renderNotifications(data, container) {

    const colorMap = {
        red: 'text-red-600',
        blue: 'text-blue-600',
        green: 'text-green-600',
        yellow: 'text-yellow-600'
    };

    container.innerHTML = '';

    if (data.length === 0) {
        container.innerHTML = `
            <div class="p-4 text-sm text-gray-500 text-center">
                Không có thông báo
            </div>`;
        return;
    }

    data.forEach(n => {
        container.insertAdjacentHTML('beforeend', `
            <div data-notification data-id="${n.id}" data-read="${n.is_read}"
                class="flex items-start gap-3 px-4 py-3 border-b last:border-0
                ${!n.is_read ? 'bg-blue-50/30' : ''}">
                
                <div class="flex-shrink-0 ${colorMap[n.color] ?? 'text-gray-600'}">
                    <i class="${n.icon} text-lg"></i>
                </div>

                <div class="flex-1 text-sm">
                    <p class="font-medium text-gray-900">${n.title}</p>
                    <p class="text-gray-500">${n.message ?? ''}</p>
                </div>

                <div class="flex gap-1">
                    ${!n.is_read ? `
                        <button data-mark-read class="text-xs text-blue-600 hover:underline">
                            Đã đọc
                        </button>` : ''}
                    <button data-delete class="text-gray-400 hover:text-red-600">
                        <i class="ri-close-line"></i>
                    </button>
                </div>
            </div>
        `);
    });
}

function csrfFetch(url, options = {}) {
    return fetch(url, {
        ...options,
        headers: {
            'X-CSRF-TOKEN': document
                .querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
            ...(options.headers || {})
        }
    });
}
document.addEventListener('DOMContentLoaded', async () => {

    const bell = document.getElementById('notificationBell');
    const dot = document.getElementById('notificationDot');
    const notiOverlay = document.getElementById('notificationOverlay');
    const notiDropdown = document.getElementById('notificationDropdown');
    const markAllBtn = document.getElementById('markAllReadBtn');
    const unreadText = notiDropdown.querySelector('.text-sm.text-gray-500');

    const getUnread = () =>
        notiDropdown.querySelectorAll('[data-notification][data-read="false"]');

    function updateUI() {
        const count = getUnread().length;
        unreadText.textContent = count > 0
            ? `${count} thông báo chưa đọc`
            : 'Không có thông báo chưa đọc';
        dot.classList.toggle('hidden', count === 0);
    }

    async function loadNotifications() {
        const res = await fetch(NOTI_API.list);
        const json = await res.json();
        const listBox = notiDropdown.querySelector('[data-notification-list]');
        renderNotifications(json.data, listBox);
        updateUI();
    }

    function closeNotification() {
        notiDropdown.classList.add('hidden');
        notiOverlay.classList.add('hidden');
    }

    bell.addEventListener('click', async e => {
        e.stopPropagation();
        notiDropdown.classList.toggle('hidden');
        notiOverlay.classList.toggle('hidden');

        if (!notiDropdown.classList.contains('hidden')) {
            await loadNotifications();
        }
    });

    notiDropdown.addEventListener('click', e => e.stopPropagation());
    notiOverlay.addEventListener('click', closeNotification);
    document.addEventListener('click', closeNotification);

    notiDropdown.addEventListener('click', e => {

        const markBtn = e.target.closest('[data-mark-read]');
        if (markBtn) {
            const item = markBtn.closest('[data-notification]');
            csrfFetch(NOTI_API.markRead(item.dataset.id), { method: 'POST' });
            item.dataset.read = 'true';
            item.classList.remove('bg-blue-50/30');
            markBtn.remove();
            updateUI();
            return;
        }

        const deleteBtn = e.target.closest('[data-delete]');
        if (deleteBtn) {
            const item = deleteBtn.closest('[data-notification]');
            csrfFetch(NOTI_API.delete(item.dataset.id), { method: 'DELETE' });
            item.remove();
            updateUI();
        }
    });

    markAllBtn.addEventListener('click', async e => {
        e.stopPropagation();
        await csrfFetch(NOTI_API.markAll, { method: 'POST' });
        getUnread().forEach(item => {
            item.dataset.read = 'true';
            item.classList.remove('bg-blue-50/30');
            item.querySelector('[data-mark-read]')?.remove();
        });
        updateUI();
    });
    await loadNotifications();
    updateUI();
});
