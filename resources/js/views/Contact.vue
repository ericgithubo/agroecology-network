<script>
export default {
    data() {
        return {
            isDarkMode: false,
            form: {
                name: "",
                email: "",
                message: "",
            },
            showPopup: false,
            shownOnce: false,
            hideTimeout: null,
            reappearTimeout: null,
        };
    },
    methods: {
        handleSubmit() {
            alert("Message sent! ");
            this.form.name = "";
            this.form.email = "";
            this.form.message = "";
        },
        showTweet() {
            if (!this.shownOnce) {
                this.showPopup = true;
                this.shownOnce = true;

                this.hideTimeout = setTimeout(() => {
                    this.showPopup = false;

                    this.reappearTimeout = setTimeout(() => {
                        this.showPopup = true;
                    }, 10000);
                }, 10000);
            }
        },
        dismissPopup() {
            this.showPopup = false;
            clearTimeout(this.hideTimeout);
            clearTimeout(this.reappearTimeout);
        },
    },
    mounted() {
        setTimeout(this.showTweet, 5000);

        if (!window.twttr) {
            const twitterScript = document.createElement("script");
            twitterScript.setAttribute(
                "src",
                "https://platform.twitter.com/widgets.js"
            );
            twitterScript.setAttribute("async", "");
            twitterScript.setAttribute("charset", "utf-8");
            document.head.appendChild(twitterScript);
        } else if (
            window.twttr &&
            typeof window.twttr.widgets !== "undefined" &&
            typeof window.twttr.widgets.load === "function"
        ) {
            window.twttr.widgets.load();
        }
    },
    beforeUnmount() {
        clearTimeout(this.hideTimeout);
        clearTimeout(this.reappearTimeout);
    },
};
</script>

<template>
    <div class="contact-container" :class="{ 'dark-mode': isDarkMode }">
        <section
            :class="{ 'dark-theme-events': isDarkMode }"
            style="background-image: url('/assets/images/gard.jpeg')"
            class="landing-section"
        >
            <div class="overlay"></div>
            <div class="landing-content">
                <h1>Connect with us!</h1>
                <p class="tagline">“Building Rural Resilience”</p>
            </div>
        </section>
        <div class="contact-wrapper">
            <div class="form-section">
                <h2>Send us a message</h2>
                <form @submit.prevent="handleSubmit">
                    <div class="form-group">
                        <input
                            type="text"
                            placeholder="Your Name"
                            v-model="form.name"
                            required
                        />
                    </div>
                    <div class="form-group">
                        <input
                            type="email"
                            placeholder="Your Email"
                            v-model="form.email"
                            required
                        />
                    </div>
                    <div class="form-group">
                        <textarea
                            placeholder="Your Message"
                            v-model="form.message"
                            required
                        ></textarea>
                    </div>
                    <button type="submit">Send Message</button>
                </form>
            </div>

            <div class="info-section">
                <h2>Get in Touch</h2>
                <p>
                    <strong>Address:</strong> Head Office: Kawang Village,
                    Alerek Town Council, P.0 Box 870168, Kotido, Uganda
                </p>
                <p><strong>Phone:</strong> +256790901562</p>
                <p><strong>Email:</strong> info@ruralagronet.org</p>

                <h2>Follow Us</h2>
                <div class="socials">
                    <a
                        href="https://www.facebook.com/share/1AXvp1sHM1/"
                        target="_blank"
                        ><i class="fab fa-facebook-f"></i
                    ></a>
                    <a href="https://x.com/RuralAgroNet?t=2H8Iq0QbfPWcgZWlQxnYdA&s=09"
                            ><i class="fab fa-x-twitter"></i
                        ></a>
                    <a
                        href="https://www.youtube.com/@RuralAgroecologyNetwork"
                        target="_blank"
                        ><i class="fab fa-youtube"></i
                    ></a>
                    <a
                        href="https://www.linkedin.com/company/rural-agroecology-network/"
                        target="_blank"
                        ><i class="fab fa-linkedin-in"></i
                    ></a>
                    <a
                        href="https://www.instagram.com/rural.agroecology.network?igsh=YzljYTk1ODg3Zg=="
                        target="_blank"
                        ><i class="fab fa-instagram"></i
                    ></a>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
#hh {
    margin-top: 200px;
}

.contact-container {
    padding: 60px 20px;
    background: whitesmoke;
    padding: 0;
    margin-bottom: 35px;
    color: #222;
    font-family: "Poppins", sans-serif;
}

body.dark-theme-body .contact-container {
    background-color: #222;
    color: white;
}

body.dark-theme-body .form-section {
    background-color: #222;
    border: 1px solid #235620;
    color: white;
}

body.dark-theme-body .info-section {
    background-color: #222;
    border: 1px solid #235620;
    color: #235620;
}

body.dark-theme-body h2 {
    color: whitesmoke;
}

body.dark-theme-body .socials a {
    color: white;
}

.landing-section {
    position: relative;
    margin-top: 75px;
    background-size: cover;
    background-position: center;

    height: 25vh;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 40px;
    animation: fadeIn 1.5s ease-in;
}

.overlay {
    position: absolute;
    top: 0px;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.55);
    z-index: 1;
}

.landing-content {
    position: relative;
    z-index: 2;
    color: #fff;
    padding-top: 10px;
    text-align: center;
}

.landing-content h1 {
    font-size: 40px;
    font-weight: bold;
    animation: slideDown 1s ease;
}

.tagline {
    font-weight: bold;
    font-size: 20px;
    color: white;
}

@keyframes slideIn {
    from {
        transform: translateY(60px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

@keyframes slideDown {
    from {
        transform: translateY(-40px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

@keyframes fadeDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

@keyframes pulse {
    0%,
    100% {
        transform: scale(1);
        background-color: rgba(0, 0, 0, 0.3);
    }
    50% {
        transform: scale(1.02);
        background-color: rgba(0, 0, 0, 0.4);
    }
}

.contact-wrapper {
    display: flex;
    flex-wrap: wrap;
    max-width: 1100px;
    margin: 0 auto;
    gap: 40px;
}

.form-section,
.info-section {
    flex: 1 1 45%;
    background-color: #ecfdf5;
    color: #235620;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

h2 {
    font-size: 30px;
    font-weight: bold;
    margin-bottom: 20px;
    color: #235620;
}

h3 {
    margin-top: 30px;
    color: #0077b6;
}

.form-group {
    margin-bottom: 20px;
}

input,
textarea {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #235620;
    font-size: 16px;
    resize: none;
}

button {
    background-color: #235620;
    color: white;
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
}

button:hover {
    background-color: white;
    color: #235620;
    font-weight: bold;
}

.socials {
    margin-top: 15px;
}

.socials a {
    margin-right: 15px;
    font-size: 20px;
    color: #333;
}

.socials a:hover {
    color: #0077b6;
}

.blog-container {
    font-family: sans-serif;
    color: #333;
    position: relative;
    margin-top: 20px;
}

.blog-content {
    padding: 20px;
}

.blog-content h1 {
    color: #007bff;
}

.blog-content p {
    line-height: 1.6;
}
</style>
