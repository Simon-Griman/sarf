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

    const formatDate = value => {
        if (!value) return '';

        const date = new Date(value);
        if (Number.isNaN(date.getTime())) return '';

        return new Intl.DateTimeFormat('es', {
            day: '2-digit',
            month: 'short',
            hour: '2-digit',
            minute: '2-digit',
        }).format(date);
    };

    const setReadState = (link, isUnread) => {
        link.dataset.read = isUnread ? 'false' : 'true';

        link.classList.toggle('border-l-blue-500', isUnread);
        link.classList.toggle('bg-blue-50', isUnread);
        link.classList.toggle('dark:bg-blue-950/30', isUnread);
        link.classList.toggle('border-l-transparent', !isUnread);
        link.classList.toggle('bg-white', !isUnread);
        link.classList.toggle('dark:bg-zinc-800', !isUnread);

        link.querySelector('[data-notification-marker]')?.classList.toggle('hidden', !isUnread);
        link.querySelector('[data-notification-new]')?.classList.toggle('hidden', !isUnread);

        const title = link.querySelector('[data-notification-title]');
        title?.classList.toggle('font-semibold', isUnread);
        title?.classList.toggle('text-gray-950', isUnread);
        title?.classList.toggle('dark:text-white', isUnread);
        title?.classList.toggle('font-medium', !isUnread);
        title?.classList.toggle('text-gray-600', !isUnread);
        title?.classList.toggle('dark:text-zinc-300', !isUnread);
    };

    const addNotification = notification => {
        if (list.querySelector(`[data-notification-id="${CSS.escape(notification.id)}"]`)) return;

        const item = document.createElement('li');
        item.dataset.notificationId = notification.id;

        const link = document.createElement(notification.url ? 'a' : 'button');
        link.className = 'relative flex w-full items-start gap-3 border-l-4 px-4 py-3 text-left transition-colors hover:bg-gray-100/80 dark:hover:bg-zinc-700/70';
        link.dataset.read = notification.read_at ? 'true' : 'false';
        if (notification.url) link.href = notification.url;

        const marker = document.createElement('span');
        marker.dataset.notificationMarker = '';
        marker.className = 'mt-1 h-2.5 w-2.5 shrink-0 rounded-full bg-blue-500 ring-2 ring-blue-100 dark:ring-blue-900/60';

        const content = document.createElement('span');
        content.className = 'min-w-0 flex-1';

        const heading = document.createElement('span');
        heading.className = 'flex items-start justify-between gap-2';

        const title = document.createElement('span');
        title.dataset.notificationTitle = '';
        title.className = 'block min-w-0 text-sm';
        title.textContent = notification.title || 'Notificación';

        const newBadge = document.createElement('span');
        newBadge.dataset.notificationNew = '';
        newBadge.className = 'shrink-0 rounded-full bg-blue-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-blue-700 dark:bg-blue-950 dark:text-blue-300';
        newBadge.textContent = 'Nueva';
        heading.append(title, newBadge);

        const message = document.createElement('span');
        message.className = 'mt-1 block text-xs leading-5 text-gray-600 dark:text-zinc-300';
        message.textContent = notification.message || '';

        const date = document.createElement('time');
        date.className = 'mt-1 block text-[11px] text-gray-400 dark:text-zinc-500';
        if (notification.created_at) {
            date.dateTime = notification.created_at;
            date.textContent = formatDate(notification.created_at);
        }

        content.append(heading, message, date);
        link.append(marker, content);
        setReadState(link, !notification.read_at);

        link.addEventListener('click', async event => {
            if (!notification.read_at) {
                event.preventDefault();
                const response = await fetch(`${endpoint}/${encodeURIComponent(notification.id)}/read`, {
                    method: 'PATCH',
                    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                });
                if (!response.ok) return;

                notification.read_at = new Date().toISOString();
                setReadState(link, false);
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
            setReadState(item, false);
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
        addNotification({ ...notification, read_at: null });
        const currentCount = count.classList.contains('hidden') ? 0 : Number(count.textContent.replace('+', ''));
        updateCount(count.textContent.includes('+') ? 99 : currentCount + 1);
        window.dispatchEvent(new CustomEvent('notify', {
            detail: { title: notification.title, message: notification.message, icon: notification.icon || 'info' },
        }));
    });

    loadNotifications();
}