import { useState, useRef, useEffect } from "react";
import { useLocation } from "react-router-dom";
import { useLanguage } from "../i18n/useLanguage.js";
import { useAuth } from "../auth/useAuth.js";
import { useShop } from "../shop/useShop.js";

const NAV_ITEMS = [
  { label: "Home", href: "/" },
  {
    label: "Training",
    href: null,
    subItems: [
      { label: "ToT", href: "/training/tot" },
      { label: "Student Teaching Videos", href: "/training/student-videos" },
      { label: "Teacher Training Videos", href: "/training/teacher-videos" },
    ],
  },
  {
    label: "Media",
    href: null,
    subItems: [
      { label: "Magazines & Journals", href: "/media/magazines-journals" },
      { label: "Songs by Grade", href: "/media/songsbygrade" },
      { label: "Dhamma School Songs", href: "/media/dhammaschoolsongs" },
    ],
  },
  { label: "Shop", href: "/shop" },
  { label: "Activities", href: "/activities" },
  { label: "Announcement", href: "/announcement" },
  { label: "Management Guide Book", href: "/guide" },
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

function NotificationsMenu({ align = "right" }) {
  const [isOpen, setIsOpen] = useState(false);
  const menuRef = useRef(null);

  useEffect(() => {
    if (!isOpen) return undefined;

    function closeOnOutsideClick(event) {
      if (!menuRef.current?.contains(event.target)) {
        setIsOpen(false);
      }
    }

    function closeOnEscape(event) {
      if (event.key === "Escape") setIsOpen(false);
    }

    document.addEventListener("mousedown", closeOnOutsideClick);
    document.addEventListener("keydown", closeOnEscape);

    return () => {
      document.removeEventListener("mousedown", closeOnOutsideClick);
      document.removeEventListener("keydown", closeOnEscape);
    };
  }, [isOpen]);

  return (
    <div ref={menuRef} className="relative">
      <button
        type="button"
        aria-label="Notifications"
        aria-haspopup="dialog"
        aria-expanded={isOpen}
        title="Notifications"
        onClick={() => setIsOpen((open) => !open)}
        className="flex h-10 w-10 cursor-pointer items-center justify-center rounded-full text-white transition-colors hover:bg-green-800 hover:text-green-200"
      >
        <BellIcon />
      </button>
      {isOpen && (
        <section
          role="dialog"
          aria-label="Notifications"
          className={`absolute ${align === "right" ? "right-0" : "left-0"} top-full z-[60] mt-3 flex max-h-[min(26rem,70vh)] w-[min(22rem,calc(100vw-2rem))] flex-col overflow-hidden rounded-2xl bg-white text-gray-800 shadow-xl`}
        >
          <div className="flex items-center justify-between border-b border-gray-100 px-5 py-4">
            <div>
              <h2 className="font-bold text-green-950">Notifications</h2>
            </div>
            <button
              type="button"
              aria-label="Close notifications"
              onClick={() => setIsOpen(false)}
              className="rounded-full p-2 text-gray-500 hover:bg-green-50 hover:text-green-900"
            >
              ×
            </button>
          </div>
          <div className="grid min-h-48 flex-1 place-items-center overflow-y-auto px-6 py-8 text-center">
            <div>
              <span className="mx-auto grid h-12 w-12 place-items-center rounded-full bg-green-50 text-green-800">
                <BellIcon />
              </span>
              <p className="mt-4 font-semibold text-gray-800">Nothing Here</p>
            </div>
          </div>
        </section>
      )}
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
          <ul className="flex items-center flex-nowrap text-xs xl:text-base">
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
                        "flex items-center px-2.5 xl:px-4 py-2.5 font-medium whitespace-nowrap",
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
                        "flex items-center px-2.5 xl:px-4 py-2.5 font-medium whitespace-nowrap",
                      )}
                    >
                      {renderDirectionalContent(key, t(item.label))}
                    </button>
                  ) : (
                    <a
                      ref={(el) => (itemRefs.current[key] = el)}
                      href={item.href}
                      onMouseEnter={(e) => setHoverState(key, true, e)}
                      onMouseLeave={(e) => setHoverState(key, false, e)}
                      className={getDirectionalClasses(
                        key,
                        "flex items-center px-2.5 xl:px-4 py-2.5 font-medium whitespace-nowrap",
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
            <NotificationsMenu />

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
                <NotificationsMenu align="left" />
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
