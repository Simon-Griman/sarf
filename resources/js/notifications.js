const root = document.querySelector('[data-notifications]');

if (root) {
    const toggle = root.querySelector('[data-notification-toggle]');
    const panel = root.querySelector('[data-notification-panel]');
    const count = root.querySelector('[data-notification-count]');
    const list = root.querySelector('[data-notification-list]');
    const readAll = root.querySelector('[data-notification-read-all]');
    const endpoint = root.dataset.endpoint;
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

    const updateCount = value => {
        const unreadCount = Math.max(0, Number(value) || 0);
        count.textContent = unreadCount > 99 ? '99+' : String(unreadCount);
        count.classList.toggle('hidden', unreadCount === 0);
        readAll.classList.toggle('hidden', unreadCount === 0);
    };

    const addNotification = notification => {
        if (list.querySelector(`[data-notification-id="${CSS.escape(notification.id)}"]`)) return;

        const item = document.createElement('li');
        item.dataset.notificationId = notification.id;
        const link = document.createElement(notification.url ? 'a' : 'button');
        link.className = `block w-full text-left px-4 py-3 hover:bg-gray-50 dark:hover:bg-zinc-700 ${notification.read_at ? '' : 'bg-blue-50/70 dark:bg-zinc-700/60'}`;
        if (notification.url) link.href = notification.url;

        const title = document.createElement('span');
        title.className = 'block text-sm font-medium text-gray-900 dark:text-white';
        title.textContent = notification.title || 'Notificación';
        const message = document.createElement('span');
        message.className = 'mt-1 block text-xs text-gray-600 dark:text-zinc-300';
        message.textContent = notification.message || '';
        link.append(title, message);

        link.addEventListener('click', async event => {
            if (!notification.read_at) {
                event.preventDefault();
                const response = await fetch(`${endpoint}/${encodeURIComponent(notification.id)}/read`, {
                    method: 'PATCH',
                    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                });
                if (!response.ok) return;

                notification.read_at = new Date().toISOString();
                link.classList.remove('bg-blue-50/70', 'dark:bg-zinc-700/60');
                const result = await response.json();
                updateCount(result.unread_count);
                if (notification.url) window.location.assign(notification.url);
            }
        });

        item.append(link);
        list.prepend(item);
        while (list.children.length > 10) list.lastElementChild.remove();
    };

    const loadNotifications = async () => {
        const response = await fetch(endpoint, { headers: { 'Accept': 'application/json' } });
        if (!response.ok) return;
        const data = await response.json();
        list.replaceChildren();
        data.notifications.slice().reverse().forEach(addNotification);
        if (!data.notifications.length) {
            const empty = document.createElement('li');
            empty.className = 'px-4 py-8 text-center text-sm text-gray-500 dark:text-zinc-400';
            empty.textContent = 'No tienes notificaciones.';
            list.append(empty);
        }
        updateCount(data.unread_count);
    };

    toggle.addEventListener('click', async () => {
        const isOpen = !panel.hidden;
        panel.hidden = isOpen;
        toggle.setAttribute('aria-expanded', String(!isOpen));
        if (!isOpen) await loadNotifications();
    });

    readAll.addEventListener('click', async () => {
        const response = await fetch(`${endpoint}/read-all`, {
            method: 'PATCH',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
        });
        if (!response.ok) return;
        updateCount(0);
        list.querySelectorAll('li[data-notification-id] a, li[data-notification-id] button').forEach(item => {
            item.classList.remove('bg-blue-50/70', 'dark:bg-zinc-700/60');
        });
    });

    document.addEventListener('click', event => {
        if (!root.contains(event.target) && !panel.hidden) {
            panel.hidden = true;
            toggle.setAttribute('aria-expanded', 'false');
        }
    });

    window.Echo?.private(`App.Models.User.${root.dataset.userId}`).notification(notification => {
        const empty = list.querySelector('li:not([data-notification-id])');
        empty?.remove();
        addNotification(notification);
        updateCount(Number(count.textContent.replace('+', '')) + 1);
        window.dispatchEvent(new CustomEvent('notify', {
            detail: { title: notification.title, message: notification.message, icon: notification.icon || 'info' },
        }));
    });

    loadNotifications();
}