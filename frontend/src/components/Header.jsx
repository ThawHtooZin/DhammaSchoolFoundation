import { useState, useRef, useEffect } from "react";
import { useLocation } from "react-router-dom";
import { useLanguage } from "../i18n/useLanguage.js";
import { useAuth } from "../auth/useAuth.js";
import { useShop } from "../shop/useShop.js";
import { useFeedback } from "./useFeedback.js";
import { fetchNotifications, markNotificationRead } from "../services/notificationsApi.js";

const NAV_ITEMS = [
  { label: "Home", href: "/" },
  {
    label: "Training",
    href: null,
    subItems: [
      { label: "ToT", href: "/training/tot" },
      { label: "Student Teaching Videos", href: "/training/student-videos" },
      { label: "Teacher Training Videos", href: "/training/teacher-videos" },
      { label: "School Register", href: "/training/school-register" },
    ],
  },
  {
    label: "Media",
    href: null,
    subItems: [
      { label: "Magazines & Journals", href: "/media/magazines-journals" },
      { label: "Songs by Grade", href: "/media/songsbygrade" },
      { label: "Dhamma School Songs", href: "/media/dhammaschoolsongs" },
      { label: "Management Guide Book", href: "/guide" },
    ],
  },
  { label: "Shop", href: "/shop" },
  { label: "Donate", href: "/donate" },
  { label: "Activities", href: "/activities" },
  { label: "Announcement", href: "/announcement" },
  { label: "Organization Chart", href: "/organization-chart" },
  { label: "Contact us", href: "/contact-us" },
];

const ACCOUNT_ITEMS = [
  { label: "Profile", href: "/profile" },
  { label: "Orders", href: "/orders" },
  { label: "Logout", action: "logout" },
];

function CartIcon() {
  return (
    <svg
      aria-hidden="true"
      className="h-5 w-5"
      fill="none"
      stroke="currentColor"
      strokeLinecap="round"
      strokeLinejoin="round"
      strokeWidth="1.8"
      viewBox="0 0 24 24"
    >
      <path d="M3 4h2l2.2 10.1a2 2 0 0 0 2 1.6h8.9a2 2 0 0 0 2-1.6L22 8H6" />
      <circle cx="10" cy="20" r="1" />
      <circle cx="18" cy="20" r="1" />
    </svg>
  );
}

function BellIcon() {
  return (
    <svg
      aria-hidden="true"
      className="h-5 w-5"
      fill="none"
      stroke="currentColor"
      strokeLinecap="round"
      strokeLinejoin="round"
      strokeWidth="1.8"
      viewBox="0 0 24 24"
    >
      <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
      <path d="M10 21h4" />
    </svg>
  );
}

async function downloadCertificateJpg(svgUrl, filename) {
  const response = await fetch(svgUrl, { mode: "cors", credentials: "omit", cache: "no-store" });
  if (!response.ok) throw new Error("Certificate image could not be loaded.");

  const svg = await response.blob();
  if (!svg.type.includes("svg")) throw new Error("Certificate image format is not available.");

  const svgUrlObject = URL.createObjectURL(svg);
  try {
    const image = new Image();
    image.src = svgUrlObject;
    await image.decode();

    const scale = 3;
    const canvas = document.createElement("canvas");
    canvas.width = image.naturalWidth * scale;
    canvas.height = image.naturalHeight * scale;
    const context = canvas.getContext("2d");
    if (!context) throw new Error("JPG download is not supported by this browser.");
    context.fillStyle = "#fffdf8";
    context.fillRect(0, 0, canvas.width, canvas.height);
    context.drawImage(image, 0, 0, canvas.width, canvas.height);

    const jpg = await new Promise((resolve, reject) => {
      canvas.toBlob((blob) => blob ? resolve(blob) : reject(new Error("JPG could not be created.")), "image/jpeg", 0.95);
    });
    const jpgUrl = URL.createObjectURL(jpg);
    const link = document.createElement("a");
    link.href = jpgUrl;
    link.download = filename;
    document.body.appendChild(link);
    link.click();
    link.remove();
    window.setTimeout(() => URL.revokeObjectURL(jpgUrl), 1000);
  } finally {
    URL.revokeObjectURL(svgUrlObject);
  }
}

function NotificationsMenu({ align = "right", status }) {
  const [isOpen, setIsOpen] = useState(false);
  const [items, setItems] = useState(null);
  const [error, setError] = useState("");
  const [selectedNotice, setSelectedNotice] = useState(null);
  const [certificateLanguage, setCertificateLanguage] = useState("my");
  const [certificateDownloading, setCertificateDownloading] = useState(false);
  const [certificateDownloadError, setCertificateDownloadError] = useState("");
  const menuRef = useRef(null);
  const { language, t } = useLanguage();

  useEffect(() => {
    if (status !== "authenticated") return undefined;
    let isCurrent = true;
    async function loadNotifications() {
      try {
        const nextItems = await fetchNotifications();
        if (isCurrent) {
          setItems(nextItems);
          setError("");
        }
      } catch (requestError) {
        if (isCurrent) setError(requestError.message || t("Unable to load notifications."));
      }
    }
    loadNotifications();
    const interval = window.setInterval(loadNotifications, 10000);
    window.addEventListener("notifications:refresh", loadNotifications);
    return () => {
      isCurrent = false;
      window.clearInterval(interval);
      window.removeEventListener("notifications:refresh", loadNotifications);
    };
  }, [status, t]);

  useEffect(() => {
    if (!isOpen) return undefined;

    function closeOnOutsideClick(event) {
      if (!menuRef.current?.contains(event.target)) {
        setIsOpen(false);
      }
    }

    function closeOnEscape(event) {
      if (event.key === "Escape") {
        setSelectedNotice(null);
        setIsOpen(false);
      }
    }

    document.addEventListener("mousedown", closeOnOutsideClick);
    document.addEventListener("keydown", closeOnEscape);

    return () => {
      document.removeEventListener("mousedown", closeOnOutsideClick);
      document.removeEventListener("keydown", closeOnEscape);
    };
  }, [isOpen]);

  if (status !== "authenticated") return null;

  const unreadCount = (items || []).filter((item) => !item.read_at).length;
  async function openNotice(item) {
    setSelectedNotice(item);
    setCertificateDownloadError("");
    if (item.data?.status === "approved") {
      setCertificateLanguage(item.data.language === "en" ? "en" : "my");
    }
    if (!item.read_at) {
      try {
        await markNotificationRead(item.id);
        const readNotice = { ...item, read_at: new Date().toISOString() };
        setSelectedNotice(readNotice);
        setItems((current) => current.map((notice) => notice.id === item.id ? readNotice : notice));
      } catch (requestError) { setError(requestError.message || t("Unable to load notifications.")); }
    }
  }

  async function handleCertificateDownload(url, selectedLanguage, donationId) {
    if (!url || certificateDownloading) return;
    setCertificateDownloading(true);
    setCertificateDownloadError("");
    try {
      await downloadCertificateJpg(url, `dhamma-school-donor-certificate-${donationId || "donation"}-${selectedLanguage}.jpg`);
    } catch (downloadError) {
      setCertificateDownloadError(downloadError.message || t("Unable to download certificate."));
    } finally {
      setCertificateDownloading(false);
    }
  }

  return (
    <div ref={menuRef} className="relative">
      <button
        type="button"
        aria-label={`${t("Notifications")}${unreadCount ? `, ${unreadCount} ${t("unread")}` : ""}`}
        aria-haspopup="dialog"
        aria-expanded={isOpen}
        title={t("Notifications")}
        onClick={() => {
          if (!isOpen) setError("");
          setIsOpen((open) => !open);
        }}
        className="flex h-10 w-10 cursor-pointer items-center justify-center rounded-full text-white transition-colors hover:bg-green-800 hover:text-green-200"
      >
        <BellIcon />
        {unreadCount > 0 && <span className="absolute right-0 top-0 grid h-4 min-w-4 place-items-center rounded-full bg-[#d6b66e] px-1 text-[9px] font-bold text-green-950">{unreadCount > 9 ? "9+" : unreadCount}</span>}
      </button>
      {isOpen && (
        <section
          role="dialog"
          aria-label={t("Notifications")}
          className={`absolute ${align === "right" ? "right-0" : "left-0"} top-full z-[60] mt-3 flex max-h-[min(32rem,75vh)] w-[min(28rem,calc(100vw-2rem))] flex-col overflow-hidden rounded-2xl bg-white text-gray-800 shadow-xl`}
        >
          <div className="flex items-center justify-between border-b border-gray-100 px-5 py-4">
            <div>
              <h2 className="font-bold text-green-950">{t("Notifications")}</h2>
            </div>
            <button
              type="button"
              aria-label={t("Close notifications")}
              onClick={() => setIsOpen(false)}
              className="rounded-full p-2 text-gray-500 hover:bg-green-50 hover:text-green-900"
            >
              ×
            </button>
          </div>
          <div className="min-h-48 flex-1 overflow-y-auto px-4 py-3">
            {isOpen && items === null && !error ? <p className="py-10 text-center text-sm text-gray-500">{t("Loading notifications…")}</p> : error ? <p role="alert" className="py-8 text-center text-sm text-red-700">{error}</p> : items?.length === 0 ? <div className="py-8 text-center"><span className="mx-auto grid h-12 w-12 place-items-center rounded-full bg-green-50 text-green-800"><BellIcon /></span><p className="mt-4 font-semibold text-gray-800">{t("No notifications yet")}</p></div> : <ul className="space-y-2">{(items || []).map((item) => {
              const data = item.data || {};
              const approved = data.status === "approved";
              const pending = data.status === "pending";
              const title = approved ? t("Donation approved") : pending ? t("Donation submitted") : t("Donation rejected");
              return <li key={item.id} className={`rounded-xl p-3 ${item.read_at ? "bg-white" : "bg-green-50"}`}>
                <button type="button" onClick={() => openNotice(item)} className="block w-full text-left">
                  <span className="flex items-center justify-between gap-2"><strong className="text-sm text-green-950">{title}</strong>{!item.read_at && <span className="relative grid h-2 w-2 place-items-center rounded-full bg-green-700" aria-label={t("Unread")}><span className="absolute h-2 w-2 animate-ping rounded-full bg-green-600 opacity-60" /></span>}</span>
                  <time className="mt-2 block text-[11px] text-gray-500">{item.created_at ? new Date(item.created_at).toLocaleDateString(language === "my" ? "my-MM" : "en-US") : ""}</time>
                </button>
              </li>;
            })}</ul>}
          </div>
        </section>
      )}
      {selectedNotice && (() => {
        const data = selectedNotice.data || {};
        const pending = data.status === "pending";
        const approved = data.status === "approved";
        const previewUrl = data.certificate_preview_urls?.[certificateLanguage] || data.certificate_preview_url || data.certificate_url;
        const previewUrls = data.certificate_preview_urls || {};
        return <div className="fixed inset-0 z-[100] grid place-items-center bg-black/55 p-4" role="presentation" onMouseDown={(event) => { if (event.target === event.currentTarget) setSelectedNotice(null); }}>
          <section role="dialog" aria-modal="true" aria-labelledby="notification-title" className="flex max-h-[92vh] w-full max-w-2xl flex-col overflow-hidden rounded-2xl bg-white shadow-2xl">
            <header className="flex items-center justify-between border-b border-gray-100 px-5 py-4">
              <h2 id="notification-title" className="text-base font-bold text-green-950">{approved ? t("Donation approved") : pending ? t("Donation submitted") : t("Donation rejected")}</h2>
              <button type="button" aria-label={t("Close notification")} onClick={() => setSelectedNotice(null)} className="rounded-full px-3 py-1 text-xl text-gray-500 hover:bg-gray-100">×</button>
            </header>
            <div className="overflow-y-auto p-5">
              {pending && <><p className="text-sm leading-6 text-gray-700">{t("Your donation was submitted and is awaiting payment verification.")}</p>{data.slip_url && <img src={data.slip_url} alt={t("Submitted payment slip")} className="mt-4 max-h-[55vh] w-full rounded-xl border border-gray-200 object-contain" />}</>}
              {approved && <><p className="text-sm leading-6 text-gray-700">{t("Thank you for supporting Dhamma education. Your donation is confirmed.")}</p>{previewUrl && <><div className="mt-4 flex flex-wrap gap-2" role="group" aria-label={t("Certificate language")}><button type="button" onClick={() => setCertificateLanguage("my")} aria-pressed={certificateLanguage === "my"} className={`rounded-lg px-4 py-2 text-sm font-semibold ${certificateLanguage === "my" ? "bg-[#164d37] text-white" : "border border-gray-300 bg-white text-gray-700"}`}>{t("Myanmar certificate")}</button><button type="button" onClick={() => setCertificateLanguage("en")} aria-pressed={certificateLanguage === "en"} className={`rounded-lg px-4 py-2 text-sm font-semibold ${certificateLanguage === "en" ? "bg-[#164d37] text-white" : "border border-gray-300 bg-white text-gray-700"}`}>{t("English certificate")}</button></div><iframe title={t("Donation certificate preview")} src={previewUrl} className="mt-3 h-[calc(92vh-250px)] max-h-[600px] w-full rounded-xl border border-gray-200 bg-gray-50" /><div className="mt-3 flex flex-wrap gap-2"><button type="button" disabled={certificateDownloading} onClick={() => handleCertificateDownload(previewUrls.my || previewUrl, "my", data.donation_id)} className="inline-flex rounded-lg bg-[#164d37] px-4 py-3 text-sm font-semibold text-white hover:bg-green-900 disabled:cursor-wait disabled:opacity-60">{certificateDownloading ? t("Preparing JPG…") : t("Download Myanmar JPG")}</button><button type="button" disabled={certificateDownloading} onClick={() => handleCertificateDownload(previewUrls.en || previewUrl, "en", data.donation_id)} className="inline-flex rounded-lg bg-[#164d37] px-4 py-3 text-sm font-semibold text-white hover:bg-green-900 disabled:cursor-wait disabled:opacity-60">{certificateDownloading ? t("Preparing JPG…") : t("Download English JPG")}</button></div>{certificateDownloadError && <p role="alert" className="mt-2 text-sm text-red-700">{t(certificateDownloadError)}</p>}</>}</>}
              {!pending && !approved && <><p className="text-sm leading-6 text-gray-700">{t("Your donation could not be verified.")}</p>{data.rejection_reason && <p className="mt-2 text-sm leading-6 text-gray-600">{data.rejection_reason}</p>}</>}
            </div>
          </section>
        </div>;
      })()}
    </div>
  );
}

// Detects whether cursor entered/left from top or bottom half of the element
function getVerticalDirection(event, element) {
  if (!element) return true;
  const { top, height } = element.getBoundingClientRect();
  return event.clientY < top + height / 2;
}

export default function Header() {
  const { pathname } = useLocation();
  const { language, toggleLanguage, t } = useLanguage();
  const { user, status, error, refreshUser, logout } = useAuth();
  const showFeedback = useFeedback();
  const { cartItems } = useShop();
  const cartCount = cartItems.reduce((count, item) => count + item.quantity, 0);

  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
  const [openDesktopMenu, setOpenDesktopMenu] = useState(null);
  const [openMobileMenu, setOpenMobileMenu] = useState(null);
  const [isLoggingOut, setIsLoggingOut] = useState(false);
  const [logoutError, setLogoutError] = useState("");

  const authNavItem =
    status === "authenticated"
      ? {
          label: user?.name || "User Account",
          href: null,
          subItems: ACCOUNT_ITEMS,
        }
      : status === "guest"
        ? { label: "Login", href: "/login" }
        : status === "error"
          ? {
              label: "Account unavailable",
              href: "#",
              onClick: refreshUser,
              title: error,
            }
          : null;
  const navItems = authNavItem ? [...NAV_ITEMS, authNavItem] : NAV_ITEMS;

  // Tracks hover state + top/bottom direction per item key (e.g. "Home", "ToT-0")
  const [hoverMap, setHoverMap] = useState({});
  const itemRefs = useRef({});

  function setHoverState(key, hovered, event) {
    const fromTop = getVerticalDirection(event, itemRefs.current[key]);
    setHoverMap((prev) => ({
      ...prev,
      [key]: { hovered, fromTop },
    }));
  }

  function renderDirectionalContent(key, children) {
    const state = hoverMap[key] || { hovered: false, fromTop: true };

    return (
      <>
        <span
          className={`absolute inset-0 bg-white transition-transform duration-300 ease-out pointer-events-none ${
            state.fromTop ? "origin-top" : "origin-bottom"
          } ${state.hovered ? "scale-y-100" : "scale-y-0"}`}
        />
        <span className="relative z-10 flex items-center gap-1">
          {children}
        </span>
      </>
    );
  }

  function getDirectionalClasses(key, extraClasses = "") {
    const hovered = Boolean(hoverMap[key]?.hovered);
    return `relative overflow-hidden bg-green-700 transition-colors duration-300 cursor-pointer ${
      hovered ? "text-green-700" : "text-white"
    } ${extraClasses}`;
  }

  async function handleLogout() {
    setLogoutError("");
    setIsLoggingOut(true);

    try {
      await logout();
      showFeedback("You’re signed out.");
      setOpenDesktopMenu(null);
      setOpenMobileMenu(null);
      setMobileMenuOpen(false);
    } catch (requestError) {
      setLogoutError(requestError.message);
    } finally {
      setIsLoggingOut(false);
    }
  }

  return (
    <>
      {/* Top Banner */}
      <header className="bg-white">
        <div className="max-w-[90rem] mx-auto flex items-center justify-between gap-3 sm:gap-6 px-4 sm:px-8 py-3 sm:py-4">
          <img
            src="/images/dhammaschoollogo.png"
            alt="Dhamma School Foundation Logo"
            className="w-16 h-16 sm:w-24 sm:h-24 lg:w-32 lg:h-32 object-contain shrink-0"
          />

          <div className="flex flex-col items-center text-center gap-1 sm:gap-2 text-green-700 flex-1 min-w-0">
            <h1 className="text-lg sm:text-2xl md:text-3xl lg:text-[3rem] leading-snug font-myanmar font-extrabold">
              ဓမ္မစကူးလ်ဖောင်ဒေးရှင်း(ဗဟို)
            </h1>
            <h2 className="text-sm sm:text-lg md:text-xl lg:text-[2rem] font-bold leading-tight font-eng">
              Dhamma School Foundation
            </h2>
          </div>

          <img
            src="/images/dhammaschoollogo.png"
            alt="Dhamma School Foundation Logo"
            className="hidden sm:block w-24 h-24 lg:w-32 lg:h-32 object-contain shrink-0"
          />

          {/* Mobile Hamburger Button */}
          <button
            type="button"
            onClick={() => setMobileMenuOpen((open) => !open)}
            aria-expanded={mobileMenuOpen}
            aria-label="Toggle navigation menu"
            className="xl:hidden p-2 rounded-md text-green-700 hover:bg-green-50 shrink-0 text-2xl"
          >
            {mobileMenuOpen ? "✕" : "☰"}
          </button>
        </div>
      </header>

      {/* Navigation Bar */}
      <nav className="sticky top-0 z-50 bg-green-700 shadow-sm">
        {/* Desktop Single-Row Bar */}
        <div className="hidden xl:flex items-center justify-between gap-5 max-w-[80rem] mx-auto px-3 xl:px-6">
          <ul className="flex flex-nowrap items-center text-sm 2xl:text-base">
            {NAV_ITEMS.map((item) => {
              const hasDropdown = Boolean(item.subItems?.length);
              const isOpen = openDesktopMenu === item.label;
              const key = item.label;

              return (
                <li
                  key={key}
                  className="relative shrink-0"
                  onMouseEnter={() => hasDropdown && setOpenDesktopMenu(key)}
                  onMouseLeave={() => hasDropdown && setOpenDesktopMenu(null)}
                >
                  {hasDropdown ? (
                    <button
                      ref={(el) => (itemRefs.current[key] = el)}
                      type="button"
                      onClick={() =>
                        setOpenDesktopMenu((curr) =>
                          curr === key ? null : key,
                        )
                      }
                      onMouseEnter={(e) => setHoverState(key, true, e)}
                      onMouseLeave={(e) => setHoverState(key, false, e)}
                      aria-expanded={isOpen}
                      className={getDirectionalClasses(
                        key,
                        "flex items-center px-2.5 2xl:px-4 py-2.5 font-medium whitespace-nowrap",
                      )}
                    >
                      {renderDirectionalContent(
                        key,
                        <>
                          <span>{t(item.label)}</span>
                          <span
                            className={`text-xs ml-1 transition-transform duration-200 ${
                              isOpen ? "rotate-180" : ""
                            }`}
                          >
                            ▼
                          </span>
                        </>,
                      )}
                    </button>
                  ) : item.onClick ? (
                    <button
                      ref={(el) => (itemRefs.current[key] = el)}
                      type="button"
                      title={item.title}
                      onClick={item.onClick}
                      onMouseEnter={(e) => setHoverState(key, true, e)}
                      onMouseLeave={(e) => setHoverState(key, false, e)}
                      className={getDirectionalClasses(
                        key,
                        "flex items-center px-2.5 2xl:px-4 py-2.5 font-medium whitespace-nowrap",
                      )}
                    >
                      {renderDirectionalContent(key, t(item.label))}
                    </button>
                  ) : (
                    <a
                      ref={(el) => (itemRefs.current[key] = el)}
                      href={item.href}
                      aria-current={pathname === item.href ? "page" : undefined}
                      onMouseEnter={(e) => setHoverState(key, true, e)}
                      onMouseLeave={(e) => setHoverState(key, false, e)}
                      className={getDirectionalClasses(
                        key,
                        "flex items-center px-2.5 2xl:px-4 py-2.5 font-medium whitespace-nowrap",
                      )}
                    >
                      {renderDirectionalContent(key, t(item.label))}
                    </a>
                  )}

                  {hasDropdown && (
                    <div
                      className={`absolute left-0 top-full w-72 lg:w-80 z-50 transition-all duration-200 ease-out origin-top ${
                        isOpen
                          ? "opacity-100 translate-y-0 scale-y-100 pointer-events-auto"
                          : "opacity-0 -translate-y-2 scale-y-95 pointer-events-none"
                      }`}
                    >
                      <ul className="bg-green-700 shadow-lg text-sm lg:text-base">
                        {item.subItems.map((subItem, idx) => {
                          const subKey = `${key}-${idx}`;
                          const subItemPath = subItem.href?.split('#')[0];
                          const isCurrentPage = subItemPath && (pathname === subItemPath || pathname.startsWith(`${subItemPath}/`));
                          return (
                            <li key={subItem.href || subItem.action}>
                              {subItem.action === "logout" ? (
                                <button
                                  ref={(el) => (itemRefs.current[subKey] = el)}
                                  type="button"
                                  disabled={isLoggingOut}
                                  onClick={handleLogout}
                                  onMouseEnter={(e) =>
                                    setHoverState(subKey, true, e)
                                  }
                                  onMouseLeave={(e) =>
                                    setHoverState(subKey, false, e)
                                  }
                                  className={getDirectionalClasses(
                                    subKey,
                                    "block w-full px-4 py-2.5 text-left disabled:opacity-60",
                                  )}
                                >
                                  {renderDirectionalContent(
                                    subKey,
                                    isLoggingOut
                                      ? "Logging out..."
                                      : t(subItem.label),
                                  )}
                                </button>
                              ) : (
                                <a
                                  ref={(el) => (itemRefs.current[subKey] = el)}
                                  href={subItem.href}
                                  aria-current={isCurrentPage ? "page" : undefined}
                                  onMouseEnter={(e) =>
                                    setHoverState(subKey, true, e)
                                  }
                                  onMouseLeave={(e) =>
                                    setHoverState(subKey, false, e)
                                  }
                                  className={getDirectionalClasses(
                                    subKey,
                                    "block px-4 py-2.5",
                                  )}
                                >
                                  {renderDirectionalContent(
                                    subKey,
                                    t(subItem.label),
                                  )}
                                </a>
                              )}
                            </li>
                          );
                        })}
                        {logoutError && (
                          <li
                            role="alert"
                            className="px-4 py-2 text-sm text-red-200"
                          >
                            {logoutError}
                          </li>
                        )}
                      </ul>
                    </div>
                  )}
                </li>
              );
            })}
          </ul>

          <div className="ml-auto flex shrink-0 items-center gap-4 xl:gap-6">
            <a
              href="/cart"
              aria-label={`Cart${cartCount > 0 ? `, ${cartCount} items` : ""}`}
              title="Cart"
              className="relative flex h-10 w-10 items-center justify-center rounded-full text-white transition-colors hover:bg-green-800 hover:text-green-200"
            >
              <CartIcon />
              {cartCount > 0 && (
                <span className="absolute -right-0.5 -top-0.5 grid h-4 min-w-4 place-items-center rounded-full bg-[#d6b66e] px-1 text-[10px] font-bold leading-none text-green-950">
                  {cartCount > 99 ? "99+" : cartCount}
                </span>
              )}
            </a>
            <NotificationsMenu status={status} />

            {status === "authenticated" && (
              <div
                className="relative"
                onMouseEnter={() => setOpenDesktopMenu("User Account")}
                onMouseLeave={() => setOpenDesktopMenu(null)}
              >
                <button
                  type="button"
                  aria-expanded={openDesktopMenu === "User Account"}
                  onClick={() =>
                    setOpenDesktopMenu((current) =>
                      current === "User Account" ? null : "User Account",
                    )
                  }
                  className="flex items-center gap-2 whitespace-nowrap py-2 font-medium text-white hover:text-green-200"
                >
                  <span>{user?.name || "User Account"}</span>
                  <span aria-hidden="true">▾</span>
                </button>
                {openDesktopMenu === "User Account" && (
                  <ul className="absolute right-0 top-full z-50 w-56 bg-green-700 text-sm shadow-lg">
                    {ACCOUNT_ITEMS.map((item) => (
                      <li key={item.href || item.action}>
                        {item.action === "logout" ? (
                          <button
                            type="button"
                            disabled={isLoggingOut}
                            onClick={handleLogout}
                            className="block w-full px-4 py-2.5 text-left text-white hover:bg-green-800 disabled:opacity-60"
                          >
                            {isLoggingOut ? "Logging out..." : item.label}
                          </button>
                        ) : (
                          <a
                            href={item.href}
                            className="block px-4 py-2.5 text-white hover:bg-green-800"
                          >
                            {item.label}
                          </a>
                        )}
                      </li>
                    ))}
                    {logoutError && (
                      <li
                        role="alert"
                        className="px-4 py-2 text-sm text-red-200"
                      >
                        {logoutError}
                      </li>
                    )}
                  </ul>
                )}
              </div>
            )}

            {status === "guest" && (
              <a
                href="/login"
                className="whitespace-nowrap py-2 font-medium text-white hover:text-green-200"
              >
                Login
              </a>
            )}
            {status === "error" && (
              <button
                type="button"
                title={error}
                onClick={refreshUser}
                className="whitespace-nowrap py-2 font-medium text-white hover:text-green-200"
              >
                Retry account
              </button>
            )}

            <div
              role="group"
              aria-label="Language selector"
              className="inline-flex items-center rounded border border-white/30 bg-green-800/70 p-0.5 text-xs font-semibold"
            >
              <button
                type="button"
                onClick={() => language !== "en" && toggleLanguage()}
                className={`px-2 py-1 rounded-[3px] transition-colors cursor-pointer ${
                  language === "en"
                    ? "bg-white text-green-800"
                    : "text-green-100 hover:text-white"
                }`}
              >
                EN
              </button>
              <button
                type="button"
                onClick={() => language !== "my" && toggleLanguage()}
                className={`px-2 py-1 rounded-[3px] font-myanmar transition-colors cursor-pointer ${
                  language === "my"
                    ? "bg-white text-green-800"
                    : "text-green-100 hover:text-white"
                }`}
              >
                မြန်မာ
              </button>
            </div>
          </div>
        </div>

        {/* Mobile Drawer */}
        {mobileMenuOpen && (
          <div className="xl:hidden">
            <div className="flex items-center justify-between gap-4 px-4 py-2.5">
              <div className="flex items-center gap-5">
                <a
                  href="/cart"
                  aria-label={`Cart${cartCount > 0 ? `, ${cartCount} items` : ""}`}
                  title="Cart"
                  className="relative flex h-10 w-10 items-center justify-center rounded-full text-white hover:bg-green-800 hover:text-green-200"
                >
                  <CartIcon />
                  {cartCount > 0 && (
                    <span className="absolute -right-0.5 -top-0.5 grid h-4 min-w-4 place-items-center rounded-full bg-[#d6b66e] px-1 text-[10px] font-bold leading-none text-green-950">
                      {cartCount > 99 ? "99+" : cartCount}
                    </span>
                  )}
                </a>
                <NotificationsMenu align="left" status={status} />
              </div>
              <div className="flex items-center gap-2 text-xs text-green-100">
                <span>{language === "my" ? "ဘာသာစကား" : "Language"}</span>
                <div
                  role="group"
                  aria-label="Language selector"
                  className="inline-flex items-center rounded border border-white/30 bg-green-800/70 p-0.5 text-xs font-semibold"
                >
                  <button
                    type="button"
                    onClick={() => language !== "en" && toggleLanguage()}
                    className={`px-2 py-1 rounded-[3px] transition-colors ${
                      language === "en"
                        ? "bg-white text-green-800"
                        : "text-green-100"
                    }`}
                  >
                    EN
                  </button>
                  <button
                    type="button"
                    onClick={() => language !== "my" && toggleLanguage()}
                    className={`px-2 py-1 rounded-[3px] font-myanmar transition-colors ${
                      language === "my"
                        ? "bg-white text-green-800"
                        : "text-green-100"
                    }`}
                  >
                    မြန်မာ
                  </button>
                </div>
              </div>
            </div>

            <ul className="flex flex-col">
              {navItems.map((item) => {
                const hasDropdown = Boolean(item.subItems?.length);
                const isOpen = openMobileMenu === item.label;

                return (
                  <li key={item.label}>
                    {hasDropdown ? (
                      <>
                        <button
                          type="button"
                          onClick={() =>
                            setOpenMobileMenu((curr) =>
                              curr === item.label ? null : item.label,
                            )
                          }
                          aria-expanded={isOpen}
                          className="w-full flex items-center justify-between px-4 py-3 text-white font-medium hover:bg-green-800 text-left"
                        >
                          <span>{t(item.label)}</span>
                          <span className="text-xs">{isOpen ? "▲" : "▼"}</span>
                        </button>

                        {isOpen && (
                          <ul className="bg-green-800/80 pl-4">
                            {item.subItems.map((subItem) => {
                              const subItemPath = subItem.href?.split('#')[0];
                              const isCurrentPage = subItemPath && (pathname === subItemPath || pathname.startsWith(`${subItemPath}/`));
                              return (
                              <li key={subItem.href || subItem.action}>
                                {subItem.action === "logout" ? (
                                  <button
                                    type="button"
                                    disabled={isLoggingOut}
                                    onClick={handleLogout}
                                    className="block w-full px-4 py-2.5 text-left text-sm text-green-50 hover:bg-green-900/50 hover:text-white disabled:opacity-60"
                                  >
                                    {isLoggingOut
                                      ? "Logging out..."
                                      : t(subItem.label)}
                                  </button>
                                ) : (
                                  <a
                                    href={subItem.href}
                                    aria-current={isCurrentPage ? "page" : undefined}
                                    className="block px-4 py-2.5 text-sm text-green-50 hover:bg-green-900/50 hover:text-white"
                                  >
                                    {t(subItem.label)}
                                  </a>
                                )}
                              </li>
                              )
                            })}
                            {logoutError && (
                              <li
                                role="alert"
                                className="px-4 py-2 text-sm text-red-200"
                              >
                                {logoutError}
                              </li>
                            )}
                          </ul>
                        )}
                      </>
                    ) : item.onClick ? (
                      <button
                        type="button"
                        title={item.title}
                        onClick={item.onClick}
                        className="block w-full px-4 py-3 text-left font-medium text-white hover:bg-green-800"
                      >
                        {t(item.label)}
                      </button>
                    ) : (
                      <a
                        href={item.href}
                        aria-current={pathname === item.href ? "page" : undefined}
                        className="block px-4 py-3 text-white font-medium hover:bg-green-800"
                      >
                        {t(item.label)}
                      </a>
                    )}
                  </li>
                );
              })}
            </ul>
          </div>
        )}
      </nav>
    </>
  );
}
