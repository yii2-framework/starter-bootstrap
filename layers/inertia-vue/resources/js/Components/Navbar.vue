<script setup>
import { ref } from "vue";
import { Link, usePage } from "@inertiajs/vue3";
import { useTheme } from "../composables/useTheme.js";
import ThemeToggle from "./ThemeToggle.vue";

const page = usePage();
const open = ref(false);
const { theme, toggleTheme } = useTheme();

// the entry the guest is invited to follow first; the server decides which entries the visitor gets in the
// `navigation` shared prop, from `Navigation::items()` of the starter.
const primaryRoute = "/user/signup";

const landingLinks = [
    { href: "/#new-in-22", label: "What’s new" },
    { href: "/#stack", label: "Stack" },
    { href: "/#demo", label: "Explore" },
];

const isActive = (href) => {
    const current = page.url;

    return (
        current === href ||
        current.startsWith(href + "?") ||
        current.startsWith(href + "/")
    );
};

const closeMenu = () => {
    open.value = false;
};
</script>

<template>
    <header class="site-header">
        <nav
            class="site-nav"
            aria-label="Primary navigation"
            @keydown.esc="closeMenu"
        >
            <div class="site-nav__inner">
                <Link
                    href="/"
                    class="site-brand"
                    aria-label="Yii Framework 22.0 preview home"
                    @click="closeMenu"
                >
                    <img
                        src="/images/yii_logo_light.svg"
                        alt=""
                        class="site-brand__logo dark:hidden"
                    />
                    <img
                        src="/images/yii_logo_dark.svg"
                        alt=""
                        class="site-brand__logo hidden dark:block"
                    />
                    <span>22.0 preview</span>
                </Link>

                <div class="site-nav__desktop">
                    <Link
                        v-for="item in landingLinks"
                        :key="item.href"
                        :href="item.href"
                        class="site-nav__link"
                    >
                        {{ item.label }}
                    </Link>
                    <a
                        href="https://github.com/yiisoft/yii2/blob/22.0/framework/UPGRADE-22.md"
                        class="site-nav__link"
                        rel="noopener noreferrer"
                        target="_blank"
                    >
                        Upgrade guide
                    </a>

                    <ThemeToggle :theme="theme" @toggle="toggleTheme" />

                    <Link
                        v-for="item in page.props.navigation"
                        :key="item.route"
                        :href="item.route"
                        prefetch
                        :aria-current="
                            isActive(item.route) ? 'page' : undefined
                        "
                        :class="
                            item.route === primaryRoute
                                ? 'site-nav__primary'
                                : 'site-nav__account'
                        "
                    >
                        {{ item.label }}
                    </Link>
                    <span
                        v-if="!page.props.auth.isGuest"
                        class="site-nav__link"
                    >
                        {{ page.props.auth.user?.username }}
                    </span>
                    <Link
                        v-if="!page.props.auth.isGuest"
                        href="/user/logout"
                        method="post"
                        as="button"
                        class="site-nav__primary"
                    >
                        Sign out
                    </Link>
                </div>

                <div class="site-nav__mobile-actions">
                    <ThemeToggle :theme="theme" @toggle="toggleTheme" />
                    <button
                        type="button"
                        class="site-nav__menu-button"
                        :aria-expanded="open"
                        aria-controls="mobile-navigation"
                        :aria-label="
                            open ? 'Close navigation' : 'Open navigation'
                        "
                        @click="open = !open"
                    >
                        <span
                            class="site-nav__menu-icon"
                            :class="{ 'site-nav__menu-icon--open': open }"
                            aria-hidden="true"
                        >
                            <span></span>
                            <span></span>
                            <span></span>
                        </span>
                    </button>
                </div>
            </div>

            <div v-show="open" id="mobile-navigation" class="site-nav__mobile">
                <Link
                    v-for="item in landingLinks"
                    :key="item.href"
                    :href="item.href"
                    @click="closeMenu"
                >
                    {{ item.label }}
                </Link>
                <a
                    href="https://github.com/yiisoft/yii2/blob/22.0/framework/UPGRADE-22.md"
                    rel="noopener noreferrer"
                    target="_blank"
                    @click="closeMenu"
                >
                    Upgrade guide
                </a>
                <Link
                    v-for="item in page.props.navigation"
                    :key="item.route"
                    :href="item.route"
                    prefetch
                    :aria-current="isActive(item.route) ? 'page' : undefined"
                    :class="
                        item.route === primaryRoute
                            ? 'site-nav__mobile-primary'
                            : undefined
                    "
                    @click="closeMenu"
                >
                    {{ item.label }}
                </Link>
                <Link
                    v-if="!page.props.auth.isGuest"
                    href="/user/logout"
                    method="post"
                    as="button"
                    class="site-nav__mobile-logout"
                    @click="closeMenu"
                >
                    Sign out
                </Link>
            </div>
        </nav>
    </header>
</template>
