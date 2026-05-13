import { useEffect, useRef, useState } from 'react';
import { Link, useLocation } from 'react-router-dom';
import { useAuth, type AuthUser } from '../auth/AuthProvider';
import { loadAdminDashboardData, readCachedAdminDashboardData, type AdminDashboardData } from '../lib/adminDashboard';
import { readSessionJson, writeSessionJson } from '../lib/browserStorage';

export type TravelerNotification = {
  kind: 'itinerary_approved' | 'ai_generated' | 'destination_added' | 'review_activity' | 'admin_queue' | 'agency_verification' | 'reports_alert' | string;
  title: string;
  message: string;
  time: string;
  unread: boolean;
};

const EMPTY_NOTIFICATIONS: TravelerNotification[] = [];
const TRAVELER_NOTIFICATION_CACHE_KEY = 'tourlyyours.traveler.notifications';
const ADMIN_NOTIFICATION_CACHE_KEY = 'tourlyyours.admin.notifications';

type NavNode = {
  href: string;
  label: string;
  icon: React.ReactNode;
  isActive?: (pathname: string) => boolean;
  children?: NavNode[];
};

const iconProps = {
  fill: 'none',
  stroke: 'currentColor',
  strokeWidth: 2,
  viewBox: '0 0 24 24',
} as const;

function icon(path: React.ReactNode) {
  return (
    <svg aria-hidden="true" className="ty-nav-icon" {...iconProps}>
      {path}
    </svg>
  );
}

const navItems: Record<AuthUser['role'], NavNode[]> = {
  traveler: [
    { href: '/traveler/dashboard', label: 'Dashboard', icon: icon(<><path d="M3 13.5 12 5l9 8.5" /><path d="M5 11.5V20h14v-8.5" /></>) },
    {
      href: '/traveler/itineraries/create',
      label: 'AI Itinerary',
      icon: icon(<><path d="m12 3 1.9 4.6L18 9.5l-4.1 1.9L12 16l-1.9-4.6L6 9.5l4.1-1.9L12 3Z" /><path d="m5 18 .9 2.1L8 21l-2.1.9L5 24l-.9-2.1L2 21l2.1-.9L5 18Z" /></>),
      isActive: (pathname) => pathname === '/traveler/itineraries/create',
    },
    {
      href: '/traveler/itineraries',
      label: 'My Itineraries',
      icon: icon(<><rect x="4" y="3" width="16" height="18" rx="2" /><path d="M8 7h8M8 11h8M8 15h5" /></>),
      isActive: (pathname) => pathname.startsWith('/traveler/itineraries') && pathname !== '/traveler/itineraries/create',
    },
    { href: '/traveler/destinations', label: 'Destinations', icon: icon(<><path d="M12 22s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Z" /><circle cx="12" cy="10" r="2.5" /></>) },
    {
      href: '/traveler/community-itineraries',
      label: 'Community Itineraries',
      icon: icon(<><circle cx="8" cy="9" r="3" /><circle cx="16" cy="9" r="3" /><path d="M3 19c0-2.5 2-4 5-4m8 4c0-2.5 2-4 5-4M7 19h10" /></>),
    },
    {
      href: '/traveler/agencies',
      label: 'Travel Agencies',
      icon: icon(<><rect x="3" y="6" width="18" height="14" rx="2" /><path d="M7 6V4h10v2M8 11h8M8 15h5" /></>),
    },
    {
      href: '/traveler/submission-status',
      label: 'Submission Status',
      icon: icon(<><circle cx="12" cy="12" r="8" /><path d="M12 8v5l3 2" /></>),
    },
    { href: '/traveler/reviews', label: 'My Reviews', icon: icon(<><path d="M4 5h16v11H8l-4 4V5Z" /></>) },
    {
      href: '/profile',
      label: 'Profile',
      icon: icon(<><circle cx="12" cy="8" r="4" /><path d="M4 20c1.8-4 5-6 8-6s6.2 2 8 6" /></>),
    },
  ],
  travel_agency: [
    { href: '/agency/dashboard', label: 'Dashboard', icon: icon(<><path d="M3 13.5 12 5l9 8.5" /><path d="M5 11.5V20h14v-8.5" /></>) },
    {
      href: '/agency/verification',
      label: 'Agency Verification',
      icon: icon(<><path d="M12 3l8 4v6c0 5-3.5 7.8-8 9-4.5-1.2-8-4-8-9V7l8-4Z" /><path d="m9 12 2 2 4-4" /></>),
    },
    {
      href: '/agency/packages',
      label: 'Tour Packages',
      icon: icon(<><rect x="3" y="7" width="18" height="13" rx="2" /><path d="M8 7V5h8v2M7 12h10" /></>),
    },
    {
      href: '/agency/profile',
      label: 'Profile',
      icon: icon(<><circle cx="12" cy="8" r="4" /><path d="M4 20c1.8-4 5-6 8-6s6.2 2 8 6" /></>),
    },
  ],
  admin: [
    {
      href: '/admin/dashboard',
      label: 'Dashboard Overview',
      icon: icon(<><rect x="3" y="3" width="7" height="7" rx="1" /><rect x="14" y="3" width="7" height="4" rx="1" /><rect x="14" y="10" width="7" height="11" rx="1" /><rect x="3" y="13" width="7" height="8" rx="1" /></>),
    },
    {
      href: '/admin/moderate-content',
      label: 'Moderate Content',
      icon: icon(<><path d="M12 3l8 4v6c0 5-3.5 7.8-8 9-4.5-1.2-8-4-8-9V7l8-4Z" /><path d="m9 12 2 2 4-4" /></>),
      isActive: (pathname) =>
        pathname.startsWith('/admin/moderate-content') ||
        pathname.startsWith('/admin/moderation') ||
        pathname.startsWith('/admin/agency-verification'),
      children: [
        {
          href: '/admin/moderation',
          label: 'Itinerary Moderation',
          icon: icon(<><rect x="4" y="3" width="16" height="18" rx="2" /><path d="M8 7h8M8 11h8M8 15h5" /></>),
          isActive: (pathname) =>
            pathname === '/admin/moderation' ||
            pathname.startsWith('/admin/moderation/itineraries'),
        },
        {
          href: '/admin/moderation/destinations',
          label: 'Destination Moderation',
          icon: icon(<><path d="M12 22s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Z" /><circle cx="12" cy="10" r="2.5" /></>),
          isActive: (pathname) => pathname.startsWith('/admin/moderation/destinations'),
        },
        {
          href: '/admin/agency-verification',
          label: 'Agency Verification',
          icon: icon(<><rect x="3" y="6" width="18" height="14" rx="2" /><path d="M7 6V4h10v2M8 11h8M8 15h5" /></>),
          isActive: (pathname) => pathname.startsWith('/admin/agency-verification'),
        },
      ],
    },
    {
      href: '/admin/user-management',
      label: 'User Management',
      icon: icon(<><circle cx="8" cy="9" r="3" /><circle cx="16" cy="9" r="3" /><path d="M3 19c0-2.5 2-4 5-4m8 4c0-2.5 2-4 5-4M7 19h10" /></>),
    },
    {
      href: '/admin/reports-logs',
      label: 'Reports & Logs',
      icon: icon(<><path d="M6 3h9l5 5v13H6z" /><path d="M15 3v5h5M9 13h6M9 17h6" /></>),
    },
    {
      href: '/profile',
      label: 'Profile',
      icon: icon(<><circle cx="12" cy="8" r="4" /><path d="M4 20c1.8-4 5-6 8-6s6.2 2 8 6" /></>),
    },
  ],
};

function roleClass(role: AuthUser['role']) {
  if (role === 'admin') {
    return 'ty-admin';
  }

  if (role === 'travel_agency') {
    return 'ty-agency';
  }

  return 'ty-traveler';
}

function roleLabel(role: AuthUser['role']) {
  if (role === 'admin') {
    return 'Admin Panel';
  }

  if (role === 'travel_agency') {
    return 'Travel Agency';
  }

  return 'Traveler';
}

function iconButtonGlyph() {
  return (
    <svg className="ty-nav-icon" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
      <path d="M15 17h5l-1.4-1.4a2 2 0 0 1-.6-1.4V11a6 6 0 1 0-12 0v3.2a2 2 0 0 1-.6 1.4L4 17h5" />
      <path d="M9 17a3 3 0 0 0 6 0" />
    </svg>
  );
}

function isActive(pathname: string, node: NavNode) {
  return node.isActive ? node.isActive(pathname) : pathname.startsWith(node.href);
}

function NavItem({
  item,
  pathname,
  onNavigate,
}: {
  item: NavNode;
  pathname: string;
  onNavigate?: () => void;
}) {
  const active = isActive(pathname, item);
  const parentClass = active && item.children ? 'ty-nav-link ty-nav-link-parent-open' : active ? 'ty-nav-link ty-nav-link-active' : 'ty-nav-link';

  return (
    <div>
      <Link className={parentClass} onClick={onNavigate} to={item.href}>
        {item.icon}
        <span>{item.label}</span>
      </Link>
      {item.children ? (
        <div className="ty-nav-link-group">
          {item.children.map((child) => {
            const childActive = isActive(pathname, child);
            return (
              <Link
                key={child.href}
                className={childActive ? 'ty-nav-link ty-nav-link-sub ty-nav-link-sub-active' : 'ty-nav-link ty-nav-link-sub'}
                onClick={onNavigate}
                to={child.href}
              >
                {child.icon}
                <span>{child.label}</span>
              </Link>
            );
          })}
        </div>
      ) : null}
    </div>
  );
}

function NotificationGlyph({ kind }: { kind: TravelerNotification['kind'] }) {
  if (kind === 'admin_queue') {
    return icon(
      <>
        <rect x="4" y="3" width="16" height="18" rx="2" />
        <path d="M8 7h8M8 11h8M8 15h5" />
      </>,
    );
  }

  if (kind === 'agency_verification') {
    return icon(
      <>
        <rect x="3" y="6" width="18" height="14" rx="2" />
        <path d="M7 6V4h10v2M8 11h8M8 15h5" />
      </>,
    );
  }

  if (kind === 'reports_alert') {
    return icon(
      <>
        <path d="M12 9v4M12 17h.01" />
        <path d="M10.3 3.8 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.8a2 2 0 0 0-3.4 0Z" />
      </>,
    );
  }

  if (kind === 'itinerary_approved') {
    return icon(
      <>
        <rect x="4" y="3" width="16" height="18" rx="2" />
        <path d="M8 7h8M8 11h5" />
        <path d="m10 15 2 2 4-4" />
      </>,
    );
  }

  if (kind === 'ai_generated') {
    return icon(
      <>
        <path d="m12 3 1.9 4.6L18 9.5l-4.1 1.9L12 16l-1.9-4.6L6 9.5l4.1-1.9L12 3Z" />
        <path d="m5 18 .9 2.1L8 21l-2.1.9L5 24l-.9-2.1L2 21l2.1-.9L5 18Z" />
      </>,
    );
  }

  if (kind === 'destination_added') {
    return icon(
      <>
        <path d="M12 22s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Z" />
        <circle cx="12" cy="10" r="2.5" />
      </>,
    );
  }

  return icon(
    <>
      <path d="M4 5h16v11H8l-4 4V5Z" />
      <path d="M8 9h8M8 13h5" />
    </>,
  );
}

function formatNotificationTime(value?: string | null) {
  if (!value) {
    return 'Just now';
  }

  const date = new Date(value);
  if (Number.isNaN(date.getTime())) {
    return value;
  }

  return date.toLocaleString([], {
    month: 'short',
    day: 'numeric',
    hour: 'numeric',
    minute: '2-digit',
  });
}

function buildAdminNotifications(payload: Pick<AdminDashboardData, 'stats' | 'recent_activity'>): TravelerNotification[] {
  const notifications: TravelerNotification[] = [];
  const pendingSubmissions = (payload.stats?.pending_destinations ?? 0) + (payload.stats?.pending_itineraries ?? 0);

  if (pendingSubmissions > 0) {
    notifications.push({
      kind: 'admin_queue',
      title: 'Moderation queue needs review',
      message: `${pendingSubmissions} destination and itinerary submissions are waiting for moderation.`,
      time: 'Open Moderate Content',
      unread: true,
    });
  }

  if ((payload.stats?.pending_agencies ?? 0) > 0) {
    notifications.push({
      kind: 'agency_verification',
      title: 'Agency verification pending',
      message: `${payload.stats?.pending_agencies ?? 0} agencies are waiting for verification review.`,
      time: 'Open Agency Verification',
      unread: true,
    });
  }

  if ((payload.stats?.flagged_reviews ?? 0) > 0) {
    notifications.push({
      kind: 'reports_alert',
      title: 'Reports and review alerts detected',
      message: `${payload.stats?.flagged_reviews ?? 0} review or moderation items need attention in reports and logs.`,
      time: 'Check Reports & Logs',
      unread: true,
    });
  }

  (payload.recent_activity ?? []).slice(0, 3).forEach((item, index) => {
    notifications.push({
      kind: index === 0 ? 'review_activity' : 'destination_added',
      title: 'Recent admin activity',
      message: item.text,
      time: formatNotificationTime(item.time),
      unread: index === 0,
    });
  });

  return notifications;
}

export function DashboardShell({
  title,
  eyebrow,
  children,
  travelerNotifications,
}: {
  title: string;
  eyebrow: string;
  children: React.ReactNode;
  travelerNotifications?: TravelerNotification[];
}) {
  const { logout, user } = useAuth();
  const location = useLocation();
  const [mobileOpen, setMobileOpen] = useState(false);
  const [notificationMenuOpen, setNotificationMenuOpen] = useState(false);
  const [notificationPanelOpen, setNotificationPanelOpen] = useState(false);
  const [logoutConfirmOpen, setLogoutConfirmOpen] = useState(false);
  const notificationWrapRef = useRef<HTMLDivElement | null>(null);
  const [notifications, setNotifications] = useState<TravelerNotification[]>(() => {
    if (travelerNotifications !== undefined && user?.role === 'traveler') {
      return travelerNotifications;
    }

    if (user?.role === 'admin') {
      const cachedDashboardData = readCachedAdminDashboardData();
      if (cachedDashboardData) {
        const cachedNotifications = buildAdminNotifications(cachedDashboardData);
        writeSessionJson(ADMIN_NOTIFICATION_CACHE_KEY, cachedNotifications);
        return cachedNotifications;
      }
    }

    const cacheKey = user?.role === 'admin' ? ADMIN_NOTIFICATION_CACHE_KEY : TRAVELER_NOTIFICATION_CACHE_KEY;
    return readSessionJson<TravelerNotification[]>(cacheKey) ?? EMPTY_NOTIFICATIONS;
  });
  const unreadCount = notifications.filter((item) => item.unread).length;
  const notificationPreview = notifications.slice(0, 4);

  useEffect(() => {
    if (travelerNotifications === undefined) {
      return;
    }

    setNotifications(travelerNotifications);
    writeSessionJson(TRAVELER_NOTIFICATION_CACHE_KEY, travelerNotifications);
  }, [travelerNotifications]);

  useEffect(() => {
    if (!user || user.role !== 'admin') {
      return;
    }

    let cancelled = false;

    void loadAdminDashboardData()
      .then((payload) => {
        if (cancelled) {
          return;
        }

        const nextNotifications = buildAdminNotifications(payload);
        setNotifications(nextNotifications);
        writeSessionJson(ADMIN_NOTIFICATION_CACHE_KEY, nextNotifications);
      })
      .catch(() => {
        // Keep cached notifications when dashboard fetch fails.
      });

    return () => {
      cancelled = true;
    };
  }, [user]);

  useEffect(() => {
    if (!notificationPanelOpen && !logoutConfirmOpen) {
      return undefined;
    }

    const previousOverflow = document.body.style.overflow;
    document.body.style.overflow = 'hidden';

    return () => {
      document.body.style.overflow = previousOverflow;
    };
  }, [notificationPanelOpen, logoutConfirmOpen]);

  useEffect(() => {
    if (!notificationMenuOpen && !notificationPanelOpen && !logoutConfirmOpen) {
      return undefined;
    }

    const handleKeyDown = (event: KeyboardEvent) => {
      if (event.key === 'Escape') {
        setNotificationMenuOpen(false);
        setNotificationPanelOpen(false);
        setLogoutConfirmOpen(false);
      }
    };

    window.addEventListener('keydown', handleKeyDown);
    return () => window.removeEventListener('keydown', handleKeyDown);
  }, [notificationMenuOpen, notificationPanelOpen, logoutConfirmOpen]);

  useEffect(() => {
    if (!notificationMenuOpen) {
      return undefined;
    }

    const handlePointerDown = (event: MouseEvent) => {
      if (!notificationWrapRef.current) {
        return;
      }

      if (!notificationWrapRef.current.contains(event.target as Node)) {
        setNotificationMenuOpen(false);
      }
    };

    document.addEventListener('mousedown', handlePointerDown);
    return () => document.removeEventListener('mousedown', handlePointerDown);
  }, [notificationMenuOpen]);

  const markNotificationRead = (index: number) => {
    setNotifications((current) => {
      const next = current.map((item, itemIndex) => (itemIndex === index ? { ...item, unread: false } : item));
      const cacheKey = user?.role === 'admin' ? ADMIN_NOTIFICATION_CACHE_KEY : TRAVELER_NOTIFICATION_CACHE_KEY;
      writeSessionJson(cacheKey, next);
      return next;
    });
  };

  const markAllNotificationsRead = () => {
    setNotifications((current) => {
      const next = current.map((item) => ({ ...item, unread: false }));
      const cacheKey = user?.role === 'admin' ? ADMIN_NOTIFICATION_CACHE_KEY : TRAVELER_NOTIFICATION_CACHE_KEY;
      writeSessionJson(cacheKey, next);
      return next;
    });
  };

  const handleLogout = async () => {
    setLogoutConfirmOpen(false);
    await logout();
  };

  if (!user) {
    return <main className="app-loading">Loading dashboard…</main>;
  }

  const items = navItems[user.role];
  const displayName = user.name || [user.first_name, user.last_name].filter(Boolean).join(' ') || 'User';
  const initial = displayName.slice(0, 1).toUpperCase();

  return (
    <div className={`role-shell ${roleClass(user.role)}`}>
      <div className="ty-shell">
        <div className="dashboard-mobilebar">
          <div className="dashboard-mobilebar-brand">
            <img alt="TourlyYours logo" src="/images/brand/tourlyyours-logo.png" />
            <span>TourlyYours</span>
          </div>
          <button onClick={() => setMobileOpen((current) => !current)} type="button">
            Menu
          </button>
        </div>

        {mobileOpen ? (
          <div className="dashboard-mobile-nav">
            <nav className="dashboard-nav">
              {items.map((item) => (
                <NavItem
                  key={item.href}
                  item={item}
                  onNavigate={() => setMobileOpen(false)}
                  pathname={location.pathname}
                />
              ))}
              <button className="ty-nav-link ty-sidebar-logout" onClick={() => setLogoutConfirmOpen(true)} type="button">
                {icon(<><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" /><path d="M16 17l5-5-5-5" /><path d="M21 12H9" /></>)}
                <span>Log Out</span>
              </button>
            </nav>
          </div>
        ) : null}

        <div className="dashboard-frame">
          <aside className="ty-sidebar">
            <div>
              <Link className="ty-brand" to={items[0]?.href ?? '/'}>
                <img alt="TourlyYours logo" className="ty-brand-mark" src="/images/brand/tourlyyours-logo.png" />
                <span className="ty-brand-text">TourlyYours</span>
              </Link>
              {user.role !== 'traveler' ? <div className="ty-role-label">{roleLabel(user.role)}</div> : null}

              <nav className="ty-nav">
                {items.map((item) => (
                  <NavItem key={item.href} item={item} pathname={location.pathname} />
                ))}
              </nav>
            </div>

            <button className="ty-nav-link ty-sidebar-logout" onClick={() => setLogoutConfirmOpen(true)} type="button">
              {icon(<><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" /><path d="M16 17l5-5-5-5" /><path d="M21 12H9" /></>)}
              <span>Log Out</span>
            </button>
          </aside>

          <main className="ty-main">
            <div className="dashboard-main">
              <header className="ty-topbar">
                <div className="ty-topbar-inner">
                  {user.role === 'admin' ? (
                    <div className="ty-admin-head ty-traveler-head">
                      <div className="ty-traveler-head-spacer" aria-hidden="true" />
                      <div className="ty-admin-top-actions ty-traveler-head-actions">
                        <div className="ty-notification-wrap" ref={notificationWrapRef}>
                          <button
                            className="ty-topbar-icon-btn ty-notification-trigger"
                            aria-expanded={notificationMenuOpen}
                            aria-label="Notifications"
                            onClick={() => setNotificationMenuOpen((current) => !current)}
                            type="button"
                          >
                            {iconButtonGlyph()}
                            {unreadCount > 0 ? <span className="ty-notification-badge">{Math.min(unreadCount, 9)}</span> : null}
                          </button>

                          {notificationMenuOpen ? (
                            <div className="ty-notification-menu">
                              <div className="ty-notification-menu-head">
                                <h3>Notifications</h3>
                                {unreadCount > 0 ? (
                                  <button className="ty-notification-mark-all" onClick={markAllNotificationsRead} type="button">
                                    Mark all read
                                  </button>
                                ) : null}
                              </div>
                              <div className="ty-notification-list">
                                {notificationPreview.length > 0 ? (
                                  notificationPreview.map((item, index) => (
                                    <button
                                      className={item.unread ? 'ty-notification-item ty-notification-item-unread' : 'ty-notification-item'}
                                      key={`${item.kind}-${item.time}-${index}`}
                                      onClick={() => markNotificationRead(index)}
                                      type="button"
                                    >
                                      <span className={`ty-notification-item-icon ty-notification-item-icon-${item.kind}`}>
                                        <NotificationGlyph kind={item.kind} />
                                      </span>
                                      <div className="ty-notification-item-copy">
                                        <div className="ty-notification-item-top">
                                          <p>{item.title}</p>
                                          {item.unread ? <span className="ty-notification-unread-dot" /> : null}
                                        </div>
                                        <span>{item.message}</span>
                                        <time>{item.time}</time>
                                      </div>
                                    </button>
                                  ))
                                ) : (
                                  <div className="ty-notification-empty">No notifications yet.</div>
                                )}
                              </div>
                              <button
                                className="ty-notification-view-all"
                                onClick={() => {
                                  setNotificationMenuOpen(false);
                                  setNotificationPanelOpen(true);
                                }}
                                type="button"
                              >
                                View all notifications
                              </button>
                            </div>
                          ) : null}
                        </div>
                        <Link className="ty-agency-avatar-link" to="/profile">
                          <span className="ty-traveler-avatar">{initial}</span>
                        </Link>
                      </div>
                    </div>
                  ) : user.role === 'traveler' ? (
                    <div className="ty-traveler-head">
                      <div className="ty-traveler-head-spacer" aria-hidden="true" />
                      <div className="ty-traveler-head-actions">
                        <div className="ty-notification-wrap" ref={notificationWrapRef}>
                          <button
                            className="ty-topbar-icon-btn ty-notification-trigger"
                            aria-expanded={notificationMenuOpen}
                            aria-label="Notifications"
                            onClick={() => setNotificationMenuOpen((current) => !current)}
                            type="button"
                          >
                            {iconButtonGlyph()}
                            {unreadCount > 0 ? <span className="ty-notification-badge">{Math.min(unreadCount, 9)}</span> : null}
                          </button>

                          {notificationMenuOpen ? (
                            <div className="ty-notification-menu">
                              <div className="ty-notification-menu-head">
                                <h3>Notifications</h3>
                                {unreadCount > 0 ? (
                                  <button className="ty-notification-mark-all" onClick={markAllNotificationsRead} type="button">
                                    Mark all read
                                  </button>
                                ) : null}
                              </div>
                              <div className="ty-notification-list">
                                {notificationPreview.length > 0 ? (
                                  notificationPreview.map((item, index) => (
                                    <button
                                      className={item.unread ? 'ty-notification-item ty-notification-item-unread' : 'ty-notification-item'}
                                      key={`${item.kind}-${item.time}-${index}`}
                                      onClick={() => markNotificationRead(index)}
                                      type="button"
                                    >
                                      <span className={`ty-notification-item-icon ty-notification-item-icon-${item.kind}`}>
                                        <NotificationGlyph kind={item.kind} />
                                      </span>
                                      <div className="ty-notification-item-copy">
                                        <div className="ty-notification-item-top">
                                          <p>{item.title}</p>
                                          {item.unread ? <span className="ty-notification-unread-dot" /> : null}
                                        </div>
                                        <span>{item.message}</span>
                                        <time>{item.time}</time>
                                      </div>
                                    </button>
                                  ))
                                ) : (
                                  <div className="ty-notification-empty">No notifications yet.</div>
                                )}
                              </div>
                              <button
                                className="ty-notification-view-all"
                                onClick={() => {
                                  setNotificationMenuOpen(false);
                                  setNotificationPanelOpen(true);
                                }}
                                type="button"
                              >
                                View all notifications
                              </button>
                            </div>
                          ) : null}
                        </div>
                        <Link className="ty-agency-avatar-link" to="/profile">
                          <span className="ty-traveler-avatar">{initial}</span>
                        </Link>
                      </div>
                    </div>
                  ) : user.role === 'travel_agency' ? (
                    <div className="ty-agency-head">
                      <div className="ty-traveler-head-spacer" aria-hidden="true" />
                      <div className="ty-agency-head-actions">
                        <button className="ty-topbar-icon-btn ty-notification-trigger" aria-label="Notifications" type="button">
                          {iconButtonGlyph()}
                        </button>
                        <Link className="ty-agency-avatar-link" to="/agency/profile">
                          <span className="ty-traveler-avatar">{initial}</span>
                        </Link>
                      </div>
                    </div>
                  ) : (
                    <div className="ty-topbar-user">
                      <div className="ty-topbar-copy">
                        <p className="ty-page-kicker">{eyebrow}</p>
                        <h1 className="ty-page-title">{title}</h1>
                      </div>
                      <div className="ty-topbar-actions">
                        <div className="ty-user-meta">{`${displayName} · ${roleLabel(user.role)}`}</div>
                        <button className="ty-btn-secondary ty-topbar-logout" onClick={() => setLogoutConfirmOpen(true)} type="button">
                          Log Out
                        </button>
                      </div>
                    </div>
                  )}
                </div>
              </header>
              <div className="ty-page-wrap">{children}</div>
            </div>
          </main>
        </div>
      </div>

      {notificationPanelOpen ? (
        <div
          className="ty-notification-panel-overlay"
          onClick={() => setNotificationPanelOpen(false)}
          role="presentation"
        >
          <aside
            aria-label="All notifications"
            className="ty-notification-panel"
            onClick={(event) => event.stopPropagation()}
          >
            <div className="ty-notification-panel-head">
              <div>
                <p>Notification Center</p>
                <h2>All notifications</h2>
              </div>
              <button
                className="ty-topbar-icon-btn"
                aria-label="Close notifications"
                onClick={() => setNotificationPanelOpen(false)}
                type="button"
              >
                <svg className="ty-nav-icon" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                  <path d="M6 6 18 18M18 6 6 18" />
                </svg>
              </button>
            </div>

            <div className="ty-notification-panel-body">
              {notifications.length > 0 ? (
                notifications.map((item, index) => (
                  <button
                    className={item.unread ? 'ty-notification-panel-item ty-notification-item-unread' : 'ty-notification-panel-item'}
                    key={`${item.kind}-${item.time}-${index}`}
                    onClick={() => markNotificationRead(index)}
                    type="button"
                  >
                    <span className={`ty-notification-item-icon ty-notification-item-icon-${item.kind}`}>
                      <NotificationGlyph kind={item.kind} />
                    </span>
                    <div className="ty-notification-item-copy">
                      <div className="ty-notification-item-top">
                        <p>{item.title}</p>
                        {item.unread ? <span className="ty-notification-unread-dot" /> : null}
                      </div>
                      <span>{item.message}</span>
                      <time>{item.time}</time>
                    </div>
                  </button>
                ))
              ) : (
                <div className="ty-notification-empty">No notifications yet.</div>
              )}
            </div>
          </aside>
        </div>
      ) : null}

      {logoutConfirmOpen ? (
        <div
          className="ty-logout-modal-overlay"
          onClick={() => setLogoutConfirmOpen(false)}
          role="presentation"
        >
          <div
            aria-labelledby="logout-confirm-title"
            aria-modal="true"
            className="ty-logout-modal"
            onClick={(event) => event.stopPropagation()}
            role="dialog"
          >
            <div className="ty-logout-modal-copy">
              <h2 id="logout-confirm-title">Are you sure you want to log out?</h2>
              <p>Log out of TourlyYours as</p>
              <p className="ty-logout-modal-email">{user.email}?</p>
            </div>

            <div className="ty-logout-modal-actions">
              <button className="ty-logout-modal-primary" onClick={() => void handleLogout()} type="button">
                Log out
              </button>
              <button className="ty-logout-modal-secondary" onClick={() => setLogoutConfirmOpen(false)} type="button">
                Cancel
              </button>
            </div>
          </div>
        </div>
      ) : null}
    </div>
  );
}
