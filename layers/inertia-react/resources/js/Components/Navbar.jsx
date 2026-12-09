import { Link, usePage } from "@inertiajs/react";
import { useEffect, useState } from "react";

import { useTheme } from "../hooks/useTheme";
import ThemeToggle from "./ThemeToggle";

const landingLinks = [
    { href: "/#new-in-22", label: "What’s new" },
    { href: "/#stack", label: "Stack" },
    { href: "/#demo", label: "Explore" },
];

// the entry the guest is invited to follow first; the server decides which entries the visitor gets.
const primaryRoute = "/user/signup";

/**
 * Renders the main navigation: the sections of the home page, and the entries that `Navigation::items()` of the starter
 * gives the visitor in the `navigation` shared prop.
 */
export default function Navbar() {
    const { props, url } = usePage();
    const [open, setOpen] = useState(false);
    const { theme, toggleTheme } = useTheme();

    const isActive = (href) =>
        url === href ||
        url.startsWith(`${href}?`) ||
        url.startsWith(`${href}/`);

    const closeMenu = () => setOpen(false);

    useEffect(() => {
        if (!open) {
            return undefined;
        }

        const handleKeyDown = (event) => {
            if (event.key === "Escape") {
                setOpen(false);
            }
        };

        document.addEventListener("keydown", handleKeyDown);

        return () => {
            document.removeEventListener("keydown", handleKeyDown);
        };
    }, [open]);

    return (
        <header className="site-header">
            <nav className="site-nav" aria-label="Primary navigation">
                <div className="site-nav__inner">
                    <Link
                        href="/"
                        className="site-brand"
                        aria-label="Yii Framework 22.0 preview home"
                        onClick={closeMenu}
                    >
                        <img
                            src="/images/yii_logo_light.svg"
                            alt=""
                            className="site-brand__logo dark:hidden"
                        />
                        <img
                            src="/images/yii_logo_dark.svg"
                            alt=""
                            className="site-brand__logo hidden dark:block"
                        />
                        <span>22.0 preview</span>
                    </Link>

                    <div className="site-nav__desktop">
                        {landingLinks.map((item) => (
                            <Link
                                key={item.href}
                                href={item.href}
                                className="site-nav__link"
                            >
                                {item.label}
                            </Link>
                        ))}
                        <a
                            href="https://github.com/yiisoft/yii2/blob/22.0/framework/UPGRADE-22.md"
                            className="site-nav__link"
                            rel="noopener noreferrer"
                            target="_blank"
                        >
                            Upgrade guide
                        </a>

                        <ThemeToggle theme={theme} onToggle={toggleTheme} />

                        {props.navigation.map((item) => (
                            <Link
                                key={item.route}
                                href={item.route}
                                prefetch
                                aria-current={
                                    isActive(item.route) ? "page" : undefined
                                }
                                className={
                                    item.route === primaryRoute
                                        ? "site-nav__primary"
                                        : "site-nav__account"
                                }
                            >
                                {item.label}
                            </Link>
                        ))}
                        {!props.auth.isGuest && (
                            <span className="site-nav__link">
                                {props.auth.user?.username}
                            </span>
                        )}
                        {!props.auth.isGuest && (
                            <Link
                                href="/user/logout"
                                method="post"
                                as="button"
                                className="site-nav__primary"
                            >
                                Sign out
                            </Link>
                        )}
                    </div>

                    <div className="site-nav__mobile-actions">
                        <ThemeToggle theme={theme} onToggle={toggleTheme} />
                        <button
                            type="button"
                            className="site-nav__menu-button"
                            aria-expanded={open}
                            aria-controls={
                                open ? "mobile-navigation" : undefined
                            }
                            aria-label={
                                open ? "Close navigation" : "Open navigation"
                            }
                            onClick={() => setOpen((value) => !value)}
                        >
                            <span
                                className={`site-nav__menu-icon${
                                    open ? " site-nav__menu-icon--open" : ""
                                }`}
                                aria-hidden="true"
                            >
                                <span />
                                <span />
                                <span />
                            </span>
                        </button>
                    </div>
                </div>

                {open && (
                    <div id="mobile-navigation" className="site-nav__mobile">
                        {landingLinks.map((item) => (
                            <Link
                                key={item.href}
                                href={item.href}
                                onClick={closeMenu}
                            >
                                {item.label}
                            </Link>
                        ))}
                        <a
                            href="https://github.com/yiisoft/yii2/blob/22.0/framework/UPGRADE-22.md"
                            rel="noopener noreferrer"
                            target="_blank"
                            onClick={closeMenu}
                        >
                            Upgrade guide
                        </a>
                        {props.navigation.map((item) => (
                            <Link
                                key={item.route}
                                href={item.route}
                                prefetch
                                aria-current={
                                    isActive(item.route) ? "page" : undefined
                                }
                                className={
                                    item.route === primaryRoute
                                        ? "site-nav__mobile-primary"
                                        : undefined
                                }
                                onClick={closeMenu}
                            >
                                {item.label}
                            </Link>
                        ))}
                        {!props.auth.isGuest && (
                            <Link
                                href="/user/logout"
                                method="post"
                                as="button"
                                className="site-nav__mobile-logout"
                                onClick={closeMenu}
                            >
                                Sign out
                            </Link>
                        )}
                    </div>
                )}
            </nav>
        </header>
    );
}
