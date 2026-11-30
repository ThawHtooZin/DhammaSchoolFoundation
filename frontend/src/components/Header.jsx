import { useState, useRef } from "react";
import { useLanguage } from "../i18n/LanguageContext.jsx";

const navLinks = [
    { name: "Home", href: "/", active: true },
    {
        name: "ToT",
        href: null,
        hasDropdown: true,
        items: [
            { label: "Primary School Video Lessons", href: "/tot/totprimary" },
            { label: "Middle School Video Lessons", href: "/tot/totmiddle" },
            { label: "High School Video Lessons", href: "/tot/tothigh" },
        ],
    },
    {
        name: "Media",
        href: null,
        hasDropdown: true,
        items: [
            { label: "Photo Gallery", href: "/media/photos" },
            { label: "Videos & Sermons", href: "/media/videos" },
            { label: "Publications", href: "/media/publications" },
        ],
    },
    { name: "Sales Items", href: "/sales" },
    { name: "Activities", href: "/activities" },
    { name: "Announcment", href: "/announcement" },
    { name: "Management Guide Book", href: "/guide" },
];

// Reusable link/button component with top/bottom entry detection (Desktop)
const DirectionalLink = ({ href, onClick, children, className = "" }) => {
    const [hovered, setHovered] = useState(false);
    const [fromTop, setFromTop] = useState(true);
    const itemRef = useRef(null);

    const handleMouseEnter = (e) => {
        if (itemRef.current) {
            const rect = itemRef.current.getBoundingClientRect();
            const middleY = rect.top + rect.height / 2;
            setFromTop(e.clientY < middleY);
        }
        setHovered(true);
    };

    const handleMouseLeave = (e) => {
        if (itemRef.current) {
            const rect = itemRef.current.getBoundingClientRect();
            const middleY = rect.top + rect.height / 2;
            setFromTop(e.clientY < middleY);
        }
        setHovered(false);
    };

    const sharedClassName = `relative overflow-hidden bg-green-700 transition-colors duration-300 cursor-pointer ${
        hovered ? "text-green-700" : "text-white"
    } ${className}`;

    const content = (
        <>
            <span
                className={`absolute inset-0 bg-white transition-transform duration-300 ease-out pointer-events-none ${
                    fromTop ? "origin-top" : "origin-bottom"
                } ${hovered ? "scale-y-100" : "scale-y-0"}`}
            />
            <span className="relative z-10 flex items-center gap-1">
                {children}
            </span>
        </>
    );

    if (!href) {
        return (
            <button
                ref={itemRef}
                type="button"
                onClick={onClick}
                onMouseEnter={handleMouseEnter}
                onMouseLeave={handleMouseLeave}
                className={sharedClassName}
            >
                {content}
            </button>
        );
    }

    return (
        <a
            ref={itemRef}
            href={href}
            onClick={onClick}
            onMouseEnter={handleMouseEnter}
            onMouseLeave={handleMouseLeave}
            className={sharedClassName}
        >
            {content}
        </a>
    );
};

// Desktop Navigation Item with Slide-Down Sublinks
const DesktopNavItem = ({ link }) => {
    const [hoveredOpen, setHoveredOpen] = useState(false);
    const [clickedOpen, setClickedOpen] = useState(false);

    const isOpen = hoveredOpen || clickedOpen;

    if (!link.hasDropdown) {
        return (
            <li>
                <DirectionalLink
                    href={link.href}
                    className="flex items-center px-3 lg:px-4 py-2.5 font-medium whitespace-nowrap"
                >
                    {link.name}
                </DirectionalLink>
            </li>
        );
    }

    return (
        <li
            className="relative"
            onMouseEnter={() => setHoveredOpen(true)}
            onMouseLeave={() => {
                setHoveredOpen(false);
                setClickedOpen(false);
            }}
        >
            <DirectionalLink
                href={link.href}
                onClick={(e) => {
                    if (!link.href) {
                        e.preventDefault();
                        setClickedOpen((prev) => !prev);
                    }
                }}
                className="flex items-center px-3 lg:px-4 py-2.5 font-medium whitespace-nowrap"
            >
                {link.name}
                <span
                    className={`text-xs ml-1 transition-transform duration-200 ${
                        isOpen ? "rotate-180" : ""
                    }`}
                >
                    ▼
                </span>
            </DirectionalLink>

            <div
                className={`absolute left-0 top-full w-72 lg:w-80 z-50 transition-all duration-200 ease-out origin-top ${
                    isOpen
                        ? "opacity-100 translate-y-0 scale-y-100 pointer-events-auto"
                        : "opacity-0 -translate-y-2 scale-y-95 pointer-events-none"
                }`}
            >
                <ul className="bg-green-700 shadow-lg text-sm lg:text-base border-t border-green-600">
                    {link.items?.map((item) => (
                        <li key={item.label}>
                            <DirectionalLink
                                href={item.href}
                                className="block px-4 py-2.5"
                            >
                                {item.label}
                            </DirectionalLink>
                        </li>
                    ))}
                </ul>
            </div>
        </li>
    );
};

// Mobile Navigation Item with Animated Accordion Dropdown
const MobileNavItem = ({ link }) => {
    const [expanded, setExpanded] = useState(false);

    if (!link.hasDropdown) {
        return (
            <li className="border-b border-green-600/50 last:border-none">
                <a
                    href={link.href}
                    className="block px-4 py-3 text-white font-medium hover:bg-green-800 active:bg-green-900 transition-colors duration-200"
                >
                    {link.name}
                </a>
            </li>
        );
    }

    return (
        <li className="border-b border-green-600/50 last:border-none">
            {link.href ? (
                <div className="flex items-center justify-between">
                    <a
                        href={link.href}
                        className="flex-1 px-4 py-3 text-white font-medium hover:bg-green-800 transition-colors duration-200"
                    >
                        {link.name}
                    </a>
                    <button
                        type="button"
                        onClick={() => setExpanded((prev) => !prev)}
                        aria-expanded={expanded}
                        aria-label={`Toggle ${link.name} submenu`}
                        className="px-4 py-3 text-white hover:bg-green-800 transition-colors duration-200"
                    >
                        <span
                            className={`inline-block text-xs transition-transform duration-300 ease-out ${
                                expanded ? "rotate-180" : ""
                            }`}
                        >
                            ▼
                        </span>
                    </button>
                </div>
            ) : (
                <button
                    type="button"
                    onClick={() => setExpanded((prev) => !prev)}
                    aria-expanded={expanded}
                    className="w-full flex items-center justify-between px-4 py-3 text-white font-medium hover:bg-green-800 transition-colors duration-200 text-left"
                >
                    <span>{link.name}</span>
                    <span
                        className={`inline-block text-xs transition-transform duration-300 ease-out ${
                            expanded ? "rotate-180" : ""
                        }`}
                    >
                        ▼
                    </span>
                </button>
            )}

            <div
                className={`grid transition-[grid-template-rows,opacity] duration-300 ease-out ${
                    expanded
                        ? "grid-rows-[1fr] opacity-100"
                        : "grid-rows-[0fr] opacity-0"
                }`}
            >
                <ul className="overflow-hidden bg-green-800/80 pl-4">
                    {link.items?.map((item) => (
                        <li key={item.label}>
                            <a
                                href={item.href}
                                className="block px-4 py-2.5 text-sm text-green-50 hover:text-white hover:bg-green-900/50 transition-colors duration-200"
                            >
                                {item.label}
                            </a>
                        </li>
                    ))}
                </ul>
            </div>
        </li>
    );
};

const Header = () => {
    const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
    const { language, toggleLanguage, t } = useLanguage();

    const translatedNavLinks = navLinks.map((link) => ({
        ...link,
        name: t(link.name),
        items: link.items?.map((item) => ({
            ...item,
            label: t(item.label),
        })),
    }));

    const LanguageToggle = ({ className = "" }) => (
        <button
            type="button"
            onClick={toggleLanguage}
            aria-label={language === "en" ? "Switch to Burmese" : "Switch to English"}
            title={language === "en" ? "မြန်မာဘာသာ" : "English"}
            className={`inline-flex items-center rounded-full border border-white/50 bg-green-800 p-1 text-xs font-bold text-white shadow-sm transition-colors hover:bg-green-900 ${className}`}
        >
            <span className={`rounded-full px-2 py-1 ${language === "en" ? "bg-white text-green-800" : "text-white"}`}>
                EN
            </span>
            <span className={`rounded-full px-2 py-1 font-myanmar ${language === "my" ? "bg-white text-green-800" : "text-white"}`}>
                MY
            </span>
        </button>
    );

    return (
        <>
            {/* Top Branding Banner */}
            <header className="bg-white">
                <div className="max-w-[90rem] mx-auto flex items-center justify-between gap-3 sm:gap-6 px-4 sm:px-8 py-3 sm:py-4">
                    {/* Left Logo */}
                    <img
                        src="/images/dhammaschoollogo.png"
                        alt="Dhamma School Foundation Logo"
                        className="w-16 h-16 sm:w-24 sm:h-24 lg:w-32 lg:h-32 object-contain shrink-0"
                    />

                    {/* Center Title Block */}
                    <div className="flex flex-col items-center text-center gap-1 sm:gap-2 text-green-700 flex-1 min-w-0">
                        <h1 className="text-lg sm:text-2xl md:text-3xl lg:text-[3rem] leading-snug font-myanmar font-extrabold">
                            ဓမ္မစကူးလ် ဖောင်ဒေးရှင်း(ဗဟို)
                        </h1>
                        <h2 className="text-sm sm:text-lg md:text-xl lg:text-[2rem] font-bold leading-tight font-eng">
                            Dhamma School Foundation
                        </h2>
                    </div>

                    {/* Right Logo */}
                    <img
                        src="/images/dhammaschoollogo.png"
                        alt="Dhamma School Foundation Logo"
                        className="hidden sm:block w-24 h-24 lg:w-32 lg:h-32 object-contain shrink-0"
                    />

                    {/* Mobile Hamburger Button */}
                    <button
                        type="button"
                        onClick={() => setMobileMenuOpen((prev) => !prev)}
                        aria-expanded={mobileMenuOpen}
                        aria-label="Toggle navigation menu"
                        className="md:hidden p-2 rounded-md text-green-700 hover:bg-green-50 active:scale-95 focus:outline-none transition-all duration-150 shrink-0"
                    >
                        <svg
                            className={`w-7 h-7 transition-transform duration-300 ${
                                mobileMenuOpen ? "rotate-90" : "rotate-0"
                            }`}
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            {mobileMenuOpen ? (
                                <path
                                    strokeLinecap="round"
                                    strokeLinejoin="round"
                                    strokeWidth={2}
                                    d="M6 18L18 6M6 6l12 12"
                                />
                            ) : (
                                <path
                                    strokeLinecap="round"
                                    strokeLinejoin="round"
                                    strokeWidth={2}
                                    d="M4 6h16M4 12h16M4 18h16"
                                />
                            )}
                        </svg>
                    </button>
                </div>
            </header>

            {/* Navigation Bar */}
            <nav className="sticky top-0 z-50 bg-green-700 shadow-sm">
                {/* Desktop Menu */}
                <ul className="hidden md:flex justify-center items-center flex-wrap gap-1 lg:gap-1.5 text-sm lg:text-lg max-w-[90rem] mx-auto px-4">
                    {translatedNavLinks.map((link) => (
                        <DesktopNavItem key={link.name} link={link} />
                    ))}
                    <li className="ml-1 lg:ml-2">
                        <LanguageToggle />
                    </li>
                </ul>

                {/* Animated Mobile Drawer */}
                <div
                    className={`md:hidden grid border-t border-green-600/60 transition-[grid-template-rows,opacity] duration-300 ease-out ${
                        mobileMenuOpen
                            ? "grid-rows-[1fr] opacity-100"
                            : "grid-rows-[0fr] opacity-0 pointer-events-none"
                    }`}
                >
                    <div className="flex justify-end px-4 py-2 border-b border-green-600/50">
                        <LanguageToggle />
                    </div>
                    <ul className="overflow-hidden flex flex-col">
                        {translatedNavLinks.map((link) => (
                            <MobileNavItem key={link.name} link={link} />
                        ))}
                    </ul>
                </div>
            </nav>
        </>
    );
};

export default Header;