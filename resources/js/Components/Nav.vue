<script>
export default {
    name: "App",
    data() {
        return {
            menuOpen: false,
            isDarkMode: false,
            showDropdown: false,
        };
    },
    methods: {
        toggleDropdown() {
            this.showDropdown = !this.showDropdown;
        },
        closeDropdown() {
            this.showDropdown = false;
            this.closeMenu();
        },
        toggleTheme() {
            this.isDarkMode = !this.isDarkMode;
            document.body.classList.toggle("dark-theme-body", this.isDarkMode);
            localStorage.setItem("theme", this.isDarkMode ? "dark" : "light");
        },
        closeMenu() {
            this.menuOpen = false;
            const check = document.getElementById("check");
            if (check) {
                check.checked = false;
            }
        },
    },
    mounted() {
        const savedTheme = localStorage.getItem("theme");
        if (savedTheme === "dark") {
            this.isDarkMode = true;
            document.body.classList.add("dark-theme-body");
        }
    },
};
</script>

<template>
    <div>
        <header class="header" :class="{ 'dark-theme-header': isDarkMode }">
            <a
                class="navbar-brand logo"
                href="#"
                :class="{ 'dark-theme-logo': isDarkMode }"
            >
                <img
                    src="/public/assets/images/ran2.jpg"
                    alt="Logo"
                    width="60"
                    height="60"
                    class="logo"
                />
                <span class="logo-text"></span>
            </a>

            <input type="checkbox" id="check" v-model="menuOpen" />
            <label
                for="check"
                class="icons"
                :class="{ 'dark-theme-icons': isDarkMode }"
            >
                <i class="bx bx-menu" id="menu-icon" v-show="!menuOpen"></i>
                <i class="bx bx-x" id="close-icon" v-show="menuOpen"></i>
            </label>

            <nav
                class="navbar"
                :class="{
                    'show-nav': menuOpen,
                    'dark-theme-navbar': isDarkMode,
                }"
            >
                <router-link
                    to="/"
                    :class="{ 'dark-theme-link': isDarkMode }"
                    @click.native="closeMenu"
                    >Home</router-link
                >

                <router-link
                    to="/About-us"
                    class="ojede"
                    :class="{ 'dark-theme-link': isDarkMode }"
                    @click.native="closeMenu"
                    >About Us</router-link
                >

                <router-link
                    to="/our-team"
                    class="ojede"
                    :class="{ 'dark-theme-link': isDarkMode }"
                    @click.native="closeMenu"
                    >Our Team</router-link
                >

                <router-link
                    to="/our-gallery"
                    :class="{ 'dark-theme-link': isDarkMode }"
                    @click.native="closeMenu"
                    >Gallery</router-link
                >

                <div class="custom-dropdown">
                    <div
                        class="custom-dropdown-toggle"
                        :class="{ 'dark-theme-link': isDarkMode }"
                        @click="toggleDropdown"
                    >
                        Discover
                        <i class="bx bx-chevron-down"></i>
                    </div>
                    <div
                        class="custom-dropdown-menu"
                        :class="{
                            show: showDropdown,
                            'dark-theme-dropdown': isDarkMode,
                        }"
                    >
                        <router-link
                            to="/blogs"
                            class="dropdown-item"
                            :class="{ 'dark-theme-link': isDarkMode }"
                            @click.native="closeDropdown"
                            >Blogs/News</router-link
                        >
                        <router-link
                            to="/resources"
                            class="dropdown-item"
                            :class="{ 'dark-theme-link': isDarkMode }"
                            @click.native="closeDropdown"
                            >Resources/Library</router-link
                        >
                    </div>
                </div>

                <router-link
                    to="/contact-us"
                    :class="{ 'dark-theme-link': isDarkMode }"
                    @click.native="closeMenu"
                    >Contact Us</router-link
                >

                <router-link
                    to="/donate"
                    class="donate-btn"
                    :class="{ 'dark-theme-button': isDarkMode }"
                    @click.native="closeMenu"
                    >Donate</router-link
                >

                <button
                    @click="toggleTheme"
                    class="theme-toggle"
                    :class="{ 'dark-theme-button': isDarkMode }"
                    @click.native="closeMenu"
                >
                    <i :class="isDarkMode ? 'bx bx-sun' : 'bx bx-moon'"></i>
                    <span class="theme-label">{{
                       isDarkMode ? "" : ""
                    }}</span>
                </button>
            </nav>
        </header>
    </div>
</template>

<style>
.logo {
    border-radius: 50px;
}
body {
    font-family: sans-serif;
    margin: 0;
    padding: 0;
    background: linear-gradient(to right, #f9f9f9, #eaf1f8);
    transition: background-color 0.3s ease, color 0.3s ease;
}

body.dark-theme-body {
    background: linear-gradient(to right, #222, #222);
    color: #eee;
}

.scroll-banner.dark-theme-banner {
    background-color: #adceee;
    color: #003366;
}

body.dark-theme-body .scroll-content {
    color: #003366;
}

@keyframes continuousScroll {
    0% {
        transform: translateX(100%);
    }
    100% {
        transform: translateX(-100%);
    }
}

.line-break {
    display: none;
}

@media (max-width: 600px) {
    .scroll-content {
        white-space: normal;
        font-size: 13px;
        text-align: center;
        animation: none;
    }
    .line-break {
        display: inline;
    }
}

.header {
    position: fixed;
    top: 35px;
    left: 0;
    width: 100%;
    padding: 12px 12%;
    background-color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: -35px;
    z-index: 998;
    transition: background-color 0.3s ease;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
}

.header.dark-theme-header {
    background-color: #222;
}

.navbar-brand.logo {
    display: flex;
    align-items: center;
    text-decoration: none;
    color: black;
    font-weight: bold;
    font-size: 20px;
    transition: color 0.3s ease;
}

.navbar-brand.logo.dark-theme-logo {
    color: #eee;
}

.logo-text {
    margin-left: -5px;
    font-size: inherit;
    font-weight: inherit;
    color: black;
    font-weight: bold;
}

body.dark-theme-body .logo-text {
    color: white;
}

.navbar {
    display: flex;
    align-items: center;

    flex-wrap: wrap;
    transition: background-color 0.3s ease;
    justify-content: flex-end;
}

.navbar > * {
    margin-left: 18px;
}

.navbar > *:first-child {
    margin-left: 0;
}

.navbar a {
    color: black;
    text-decoration: none;
    font-weight: 650;
    font-size: 18px;
    position: relative;
    transition: color 0.3s ease;
    padding: 4px 0;
}

.navbar a:hover {
    color: #235620;
}

.navbar a::after {
    content: "";
    position: absolute;
    width: 0;
    height: 2px;
    background: green;
    left: 0;
    bottom: 0;
    transition: width 0.3s ease-in-out;
}

.navbar a:hover::after,
.navbar a.router-link-active::after {
    width: 100%;
}

.navbar a.router-link-active {
    color: #235620;
}

.navbar a.dark-theme-link {
    color: white;
}

.navbar a.dark-theme-link:hover {
    color: #235620;
}

.navbar a.dark-theme-link.router-link-active {
    color: #235620;
}

.navbar a.dark-theme-link::after {
    background: white;
}

.navbar .donate-btn {
    background-color: white;
    border: 2px solid #0d6efd;
    color: #222;
    padding: 8px 16px;
    border-radius: 10px;
    font-weight: bold;
    transition: background 0.3s, color 0.3s;
}

.navbar .donate-btn:hover {
    background-color: #0d6efd;
    color: white;
    text-decoration: none;
}

.navbar .donate-btn.dark-theme-button {
    background-color: #0d6efd;
    color: white;
}

.navbar .donate-btn.dark-theme-button:hover {
    border: 1px solid #0d6efd;
    background-color: white;
    color: #0d6efd;
    text-decoration-line: none;
}

#check {
    display: none;
}

.icons {
    position: absolute;
    right: 8%;
    font-size: 28px;
    color: black;
    display: none;
    cursor: pointer;
    transition: color 0.3s ease;
    align-items: center;
}

.icons.dark-theme-icons {
    color: #eee;
}

#menu-icon {
    display: inline;
}

#close-icon {
    display: none;
}

.theme-toggle {
    background: none;
    padding: 2px 3px;
    border-radius: 10px;
    color: black;
    font-size: 28px;
    cursor: pointer;
    outline: none;
    transition: color 0.3s ease, box-shadow 0.3s ease, transform 0.3s ease;
}

.theme-toggle:hover {
    
    color: #333333; /* Optional background for hover */
    box-shadow: 0 4px 10px rgba(); /* Adds soft shadow */
    transform: scale(1.2); /* Slight zoom-in effect */
}


.theme-label {
    font-size: 18px;
    position: relative;
    bottom: 4px;
    padding-right: 3px;
}

.theme-toggle.dark-theme-button {
    color: #eee;
}

@media (max-width: 768px) {
    .navbar {
        position: absolute;
        top: 100%;
        left: 0;
        width: 100%;
        background-color: #ecfdf5;
        flex-direction: column;
        align-items: center;
        overflow: hidden;
        display: none;
    }

    .navbar-brand.logo {
        padding-top: 8px;
    }

    .navbar > * {
        margin-left: 0;
    }

    .navbar.dark-theme-navbar {
        background-color: #1e2620;
    }

    .navbar a {
        display: block;
        font-size: 1.1rem;
        margin: 1rem 0;
        text-align: center;
        transform: translateY(-20px);
        opacity: 0;
        transition: opacity 0.3s ease, transform 0.3s ease;
    }

    .header {
        margin-top: -35px;
    }

    #check:checked ~ .navbar {
        display: flex;
    }

    #check:checked ~ .navbar a {
        transform: translateY(0);
        opacity: 1;
        transition-delay: calc(0.15s * var(--i));
    }

    .icons {
        display: inline-flex;
    }

    #check:checked ~ .icons #menu-icon {
        display: none;
    }

    #check:checked ~ .icons #close-icon {
        display: inline;
    }
}

.content {
    padding: 80px 20px;
    text-align: center;
}

.content.dark-theme-content {
    color: #eee;
}

.custom-dropdown-toggle {
    position: relative;
    padding: 4px 0;
}

.custom-dropdown-toggle::after {
    content: "";
    position: absolute;
    width: 0;
    height: 2px;
    background: green;
    left: 0;
    bottom: 0;
    transition: width 0.3s ease-in-out;
}

.custom-dropdown-toggle:hover::after,
.custom-dropdown-toggle.router-link-active::after {
    width: 100%;
}

.dark-theme-link.custom-dropdown-toggle::after {
    background: white;
}

.custom-dropdown-menu .dropdown-item {
    position: relative;
    font-weight: 650;
    font-size: 18px;
    padding: 12px 16px;
    color: black;
    text-decoration: none;
}

.custom-dropdown-menu .dropdown-item::after {
    content: "";
    position: absolute;
    width: 0;
    height: 2px;
    background: #235620;
    left: 0;
    bottom: 8px;
    transition: width 0.3s ease-in-out;
}

.custom-dropdown-menu .dropdown-item:hover::after {
    width: 100%;
}

.dark-theme-dropdown .dropdown-item {
    color: #eee;
}

.dark-theme-dropdown .dropdown-item::after {
    background: white;
}

.custom-dropdown {
    position: relative;
    display: inline-block;
    margin: 0 10px;
}

.custom-dropdown-toggle {
    cursor: pointer;

    font-weight: 650;
    margin-right: -18px;
    color: black;
    font-size: 18px;
    display: flex;
    align-items: center;
    transition: color 0.3s ease;
}

body.dark-theme-body .custom-dropdown-toggle {
    color: white;
}

.custom-dropdown-toggle:hover {
    color: #235620;
}

.custom-dropdown-menu {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    background-color: white;
    min-width: 160px;
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    border-radius: 6px;
    z-index: 999;
    transition: all 0.3s ease;
}

.custom-dropdown-menu.show {
    display: block;
}

.custom-dropdown-menu .dropdown-item {
    padding: 12px 16px;
    display: block;
    color: black;
    text-decoration: none;
    transition: background-color 0.3s ease, color 0.3s ease;
}

.custom-dropdown-menu .dropdown-item:hover {
    background-color: #f1f1f1;
    color: #235620;
}

.dark-theme-dropdown {
    background-color: #333;
    box-shadow: 0 8px 16px rgba(255, 255, 255, 0.1);
}

.dark-theme-dropdown .dropdown-item {
    color: #eee;
}

.dark-theme-dropdown .dropdown-item:hover {
    background-color: #444;
    color: black;
}
</style>
