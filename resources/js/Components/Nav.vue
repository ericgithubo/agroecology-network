<script>
const navLogo = "/assets/images/ran.png";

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
    <header class="header" :class="{ 'dark-theme-header': isDarkMode }">
        <a class="navbar-brand logo" href="#" :class="{ 'dark-theme-logo': isDarkMode }">
            <img :src="navLogo" alt="Logo" class="logo" />
            <span class="brand-copy">
                <strong>Rural Agroecological Network</strong>
                <small>Community-led climate and food action</small>
            </span>
        </a>

        <input type="checkbox" id="check" v-model="menuOpen" />
        <label for="check" class="icons" :class="{ 'dark-theme-icons': isDarkMode }">
            <i class="bx bx-menu" id="menu-icon" v-show="!menuOpen"></i>
            <i class="bx bx-x" id="close-icon" v-show="menuOpen"></i>
        </label>

        <nav class="navbar" :class="{ 'show-nav': menuOpen, 'dark-theme-navbar': isDarkMode }">
            <router-link to="/" class="nav-link" :class="{ 'dark-theme-link': isDarkMode }" @click.native="closeMenu">Home</router-link>
            <router-link to="/About-us" class="nav-link" :class="{ 'dark-theme-link': isDarkMode }" @click.native="closeMenu">About Us</router-link>
            <router-link to="/our-team" class="nav-link" :class="{ 'dark-theme-link': isDarkMode }" @click.native="closeMenu">Our Team</router-link>
            <router-link to="/our-gallery" class="nav-link" :class="{ 'dark-theme-link': isDarkMode }" @click.native="closeMenu">Gallery</router-link>
            <div class="custom-dropdown">
                <div class="custom-dropdown-toggle nav-link" :class="{ 'dark-theme-link': isDarkMode }" @click="toggleDropdown">
                    Discover
                    <i class="bx bx-chevron-down"></i>
                </div>
                <div class="custom-dropdown-menu" :class="{ show: showDropdown, 'dark-theme-dropdown': isDarkMode }">
                    <router-link to="/blogs" class="dropdown-item" :class="{ 'dark-theme-link': isDarkMode }" @click.native="closeDropdown">Blogs/News</router-link>
                    <router-link to="/resources" class="dropdown-item" :class="{ 'dark-theme-link': isDarkMode }" @click.native="closeDropdown">Resources/Library</router-link>
                </div>
            </div>
            <router-link to="/contact-us" class="nav-link" :class="{ 'dark-theme-link': isDarkMode }" @click.native="closeMenu">Contact Us</router-link>
            <router-link to="/donate" class="donate-btn" :class="{ 'dark-theme-button': isDarkMode }" @click.native="closeMenu">Donate</router-link>
            <button @click="toggleTheme" class="theme-toggle" :class="{ 'dark-theme-button': isDarkMode }">
                <i :class="isDarkMode ? 'bx bx-sun' : 'bx bx-moon'"></i>
            </button>
        </nav>
    </header>
</template>

<style>
body {
    font-family: "Inter", sans-serif;
    margin: 0;
    padding: 0;
    background: linear-gradient(to right, #f8fbf8, #eef7ee);
    transition: background-color 0.3s ease, color 0.3s ease;
}

body.dark-theme-body {
    background: linear-gradient(to right, #07110a, #132b18);
    color: #f5f5f5;
}

.header {
    position: fixed;
    top: 1rem;
    left: 50%;
    transform: translateX(-50%);
    width: min(1220px, calc(100% - 1.5rem));
    padding: 0.8rem 1rem;
    background: rgba(255, 255, 255, 0.92);
    backdrop-filter: blur(14px);
    display: flex;
    justify-content: space-between;
    align-items: center;
    z-index: 998;
    transition: all 0.3s ease;
    box-shadow: 0 16px 40px rgba(17, 24, 39, 0.08);
    border: 1px solid rgba(20, 83, 45, 0.1);
    border-radius: 999px;
}

.header.dark-theme-header {
    background: rgba(11, 17, 13, 0.92);
    border-color: rgba(187, 247, 208, 0.16);
}

.navbar-brand.logo {
    display: flex;
    align-items: center;
    gap: 0.8rem;
    text-decoration: none;
    padding: 0.25rem 0.7rem 0.25rem 0.25rem;
    border-radius: 999px;
    background: rgba(15, 93, 54, 0.06);
    border: 1px solid rgba(15, 93, 54, 0.12);
    transition: all 0.2s ease;
}

.navbar-brand.logo:hover {
    background: rgba(15, 93, 54, 0.1);
    transform: translateY(-1px);
}

.brand-copy {
    display: flex;
    flex-direction: column;
    gap: 0.12rem;
    min-width: 0;
}

.brand-copy strong {
    color: #14532d;
    font-size: 0.95rem;
    font-weight: 800;
    letter-spacing: 0.01em;
    white-space: nowrap;
}

.brand-copy small {
    color: #4b5563;
    font-size: 0.68rem;
    text-transform: uppercase;
    letter-spacing: 0.18em;
    white-space: nowrap;
}

.logo {
    width: 90px;
    height: auto;
    min-width: 90px;
    object-fit: contain;
    border-radius: 12px;
    background: #ffffff;
    border: 1px solid rgba(15, 23, 42, 0.08);
    box-shadow: 0 8px 18px rgba(15, 23, 42, 0.08);
    padding: 6px;
    display: block;
}

.navbar {
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

.navbar a,
.custom-dropdown-toggle {
    text-decoration: none;
    color: #1f2937;
    font-weight: 600;
    padding: 0.6rem 0.8rem;
    border-radius: 999px;
    transition: all 0.2s ease;
    font-size: 0.95rem;
}

.navbar a:hover,
.custom-dropdown-toggle:hover,
.nav-link.router-link-exact-active {
    background: #ecfdf5;
    color: #166534;
    box-shadow: inset 0 0 0 1px rgba(22, 101, 52, 0.08);
}

.dark-theme-link {
    color: #f5f5f5 !important;
}

.donate-btn,
.theme-toggle {
    padding: 0.7rem 1rem;
    border-radius: 999px;
    border: none;
    cursor: pointer;
}

.donate-btn {
    background: linear-gradient(135deg, #166534 0%, #1f7a38 100%);
    color: white;
    box-shadow: 0 8px 20px rgba(22, 101, 52, 0.16);
    margin-left: 0.2rem;
}

.theme-toggle {
    background: #f3f4f6;
    color: #1f2937;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0.68rem;
}

.custom-dropdown {
    position: relative;
}

.custom-dropdown-menu {
    position: absolute;
    top: 2.5rem;
    left: 0;
    display: none;
    min-width: 200px;
    background: white;
    border-radius: 1rem;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
    overflow: hidden;
}

.custom-dropdown-menu.show {
    display: block;
}

.dropdown-item {
    display: block;
    padding: 0.8rem 1rem;
    color: #1f2937;
}

.dropdown-item:hover {
    background: #f3f4f6;
}

#check {
    display: none;
}

.icons {
    display: none;
}

@media (max-width: 980px) {
    .icons {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.7rem;
        cursor: pointer;
    }

    .navbar {
        position: absolute;
        top: calc(100% + 0.65rem);
        left: 0;
        right: 0;
        flex-direction: column;
        align-items: stretch;
        padding: 1rem 1rem 1.1rem;
        background: rgba(248, 253, 249, 0.98);
        box-shadow: 0 16px 32px rgba(15, 23, 42, 0.14);
        display: none;
        border-radius: 1.2rem;
        border: 1px solid rgba(20, 83, 45, 0.08);
    }

    .navbar.dark-theme-navbar {
        background: rgba(24, 34, 27, 0.98);
        border-color: rgba(187, 247, 208, 0.14);
    }

    .show-nav {
        display: flex;
    }

    .custom-dropdown-menu {
        position: static;
        box-shadow: none;
        background: transparent;
        display: none;
        margin-top: 0.25rem;
        border: 0;
    }

    .custom-dropdown-menu.show {
        display: block;
    }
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
    .brand-copy {
        display: none;
    }

    .navbar {
        width: 100%;
        align-items: flex-start;
        overflow: hidden;
        display: none;
    }

    .navbar-brand.logo {
        padding-top: 2px;
    }

    .navbar > * {
        margin-left: 0;
    }

    .navbar a,
    .custom-dropdown-toggle {
        display: block;
        padding: 0.75rem 0.9rem;
        margin: 0.2rem 0;
        text-align: left;
        transform: translateY(-12px);
        opacity: 0;
        transition: opacity 0.3s ease, transform 0.3s ease;
    }

    #check:checked ~ .navbar {
        display: flex;
    }

    #check:checked ~ .navbar a,
    #check:checked ~ .navbar .custom-dropdown-toggle {
        transform: translateY(0);
        opacity: 1;
        transition-delay: calc(0.08s * var(--i));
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
