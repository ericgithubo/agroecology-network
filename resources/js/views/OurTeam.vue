<template>
    <div>
        <section
            :class="{ 'dark-theme-events': isDarkMode }"
            style="background-image: url('/assets/images/gard.jpeg')"
            class="landing-section"
        >
            <div class="overlay"></div>
            <div class="landing-content">
                <h1>Our Team Section</h1>
            </div>
        </section>

        <section class="team-section">
            <h2>Meet Our Team</h2>
            <p>
                Dedicated professionals working together to achieve excellence.
            </p>

            <div class="team-cards">
                <div
                    class="team-card"
                    v-for="member in teamMembers"
                    :key="member.id"
                    data-aos="fade-up"
                    :data-aos-delay="member.aosDelay"
                >
                    <img :src="member.image" :alt="member.name" />
                    <h3>{{ member.name }}</h3>
                    <p>{{ member.title }}</p>
                    <div class="social-icons">
                        <a
                            v-if="member.social.linkedin"
                            :href="member.social.linkedin"
                            ><i class="fab fa-linkedin-in"></i
                        ></a>
                        <a
                            v-if="member.social.twitter"
                            :href="member.social.twitter"
                            ><i class="fab fa-twitter"></i
                        ></a>
                        <a
                            v-if="member.social.facebook"
                            :href="member.social.facebook"
                            ><i class="fab fa-facebook-f"></i
                        ></a>

                          <a
                            v-if="member.social.facebook"
                            :href="member.social.facebook"
                            ><i class="fab fa-instagram"></i
                        ></a>
                        <a
                            v-if="member.social.github"
                            :href="member.social.github"
                            ><i class="fab fa-github"></i
                        ></a>
                    </div>
                    <button class="view-profile-btn" @click="openModal(member)">
                        View Profile
                    </button>
                </div>
            </div>

            <div v-if="isModalOpen" class="modal" @click.self="closeModal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2>{{ selectedMember.name }}</h2>
                        <span class="close" @click="closeModal">&times;</span>
                    </div>
                    <div class="modal-body">
                        <p>{{ selectedMember.bio }}</p>
                    </div>
                    <div class="modal-footer">
                        <button class="close-modal-btn" @click="closeModal">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import AOS from "aos";
import "aos/dist/aos.css";

const teamMembers = ref([
    {
        id: 1,
        name: "OGWANG Robert Rapsy",
        title: "Co-Founder and Programme Advisor",
        image: "/assets/images/robert.png",
        bio: `Robert is a dynamic Public Health Nutritionist, Researcher, and Project Manager with a strong
passion for sustainable development. He holds a Bachelor of Science in Human Nutrition and a
Postgraduate Diploma in Project Planning and Management from Makerere University and
Uganda Management Institute, respectively. With over six years of frontline experience leading
food security and livelihoods initiatives across humanitarian and development contexts, Robert
has impacted the lives of more than 60,000 vulnerable individuals in Northeastern and
Northwestern Uganda.

He brings a wealth of practical expertise to food security and nutrition programming, combining
technical knowledge with a community-centered approach.

Robert is a committed educator, advocate, and practitioner of Nutrition for Indigenous Peoples,
Agroecology, and Regenerative Agriculture. He firmly believes in the urgency of transforming
food systems to create more equitable, resilient, and sustainable futures.

Beyond his professional work, Robert enjoys nature walks, reflecting his deep connection to the
environment he so passionately works to protect.

Thank you, Robert, for your incredible dedication to advancing food systems transformation —
we are truly honored to have you on our team!`,
        social: {
            linkedin: "https://www.linkedin.com/in/ogwang-robert-rapsy-55a61015a?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app",
            twitter: "#",
            facebook: "https://www.facebook.com/robertrapsy.ogwang",
            instagram:"https://www.instagram.com/rapsyrobert?igsh=YzljYTk1ODg3Zg=="

        },
        aosDelay: 0,
    },
    {
        id: 2,
        name: "Babra Adiama Akello",
        title: "Co-Founder and Climate Change and Resilience Advisor",
        image: "/assets/images/bara.jpg",
        bio: `Meet Babra Adiama Akello — Our Co-Founder and Climate Change and Resilience Advisor at
the Rural Agroecology Network!
Babra is a passionate advocate for transforming climate-smart agriculture and food systems
across Africa. With a Master’s in Climate Change, Agriculture, and Food Security from the
University of Galway, she brings a wealth of regional experience from East and Southern Africa.
Her work spans NGOs, research institutions, and multilateral partnerships—focusing on
sustainable livestock systems, gender equity, stakeholder engagement, and climate risk
management.
At Rural Agroecology Network, Babra is helping shape inclusive, farmer-centered solutions
rooted in agroecology, indigenous knowledge, and innovation. Her commitment to systems
thinking and evidence-based advocacy drives our mission to build resilient, just, and sustainable
food systems—especially for women and youth on the frontlines of climate change.
We are proud to have Babra’s leadership and vision guiding our work.`,
        social: {
            linkedin: "https://www.linkedin.com/in/babra-adiama-akello?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app",
            twitter: "#",
            facebook: "https://www.facebook.com/adiama.babra.39",
            instagram:"https://www.instagram.com/babra.adiama?igsh=YzljYTk1ODg3Zg==",
        },
        aosDelay: 100,
    },
    {
        id: 3,
        name: "Jaspher Ekwire",
        title: "Co-founder and Food Systems Technical Advisor",
        image: "/assets/images/jas.jpg",
        bio: `Meet Jaspher Ekwire - Our Co-founder and Food Systems Technical Advisor
Jaspher Ekwire is a dynamic and detail-oriented Food Science professional with a strong
foundation in food systems, quality assurance, and agro-industrial value chains. He holds a
Bachelor of Science in Food Science and Technology from Makerere University, and currently
pursuing a postgraduate diploma in monitoring and evaluation at Uganda Management Institute.
With practical experience in quality systems and a deep understanding of food value chains,
Jaspher brings a systems-thinking approach to food security, safety, and resilience. He is
particularly passionate about strengthening linkages between smallholder producers, processors,
and policy frameworks to ensure equitable and sustainable food systems.
As he transitions into a Food Systems Technical Advisor role, Jaspher aims to leverage his
technical background and industry experience to support evidence-based decision-making,
capacity building, and innovation across Rural Agroecology Network’s agri-food sector.`,
        social: {
            linkedin: "https://www.linkedin.com/in/jaspher-ekwire-3a9a34170?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app",
            twitter: "#",
            facebook: "https://www.facebook.com/share/18eWKhnbCL/",
            instagram:"https://www.instagram.com/ekwirej?igsh=YzljYTk1ODg3Zg=="
        },
        aosDelay: 200,
    },


     {
        id: 3,
        name: "Akong Christine",
        title: "Community Liaison Officer ",
        image: "/assets/images/christine.png",
        bio: `Akong Christine holds a Bachelor's degree in Community Psychology from Makerere University and has over five years of experience working with organizations to strengthen coordination and partnerships between communities and implementing partners. She is passionate about community empowerment, psychosocial support, and inclusive development. 

Christine has successfully facilitated community engagement processes, built strong stakeholder relationships, and contributed to the design and delivery of impactful programs. 

Her professional approach is rooted in empathy, collaboration, and evidence-based practice, making her a valuable asset in bridging gaps between our rural communities and other development actors for a sustainable and people-centered solutions.
`,
        social: {
            linkedin: "#",
            twitter: "#",
            facebook: "#",
            instagram:"#"
        },
        aosDelay: 200,
    },


     {
        id: 3,
        name: "Omia Emmanuel",
        title: "Agricultural Engineer and emerging leader in Smart Farming Technologies.",
        image: "/assets/images/omia.jpg",
        bio: `Emmanuel Omia is a very passionate Agricultural Engineer and emerging leader in Smart Farming Technologies.

He is currently a Graduate Researcher in the Department of Smart Agricultural Systems at Chungnam National University (CNU), South Korea, where he is pursuing Integrated Masters and PhD in Agricultural Machinery Engineering. Previously, he held a Bachelor’s degree in Agricultural Engineering from Makerere University.

His research focuses on Nondestructive Biosensing, applying cutting-edge 3D scanning and hyperspectral imaging to develop robotic and drone-based systems for field crop monitoring and phenotyping. His innovative work contributes to more precise, data-driven approaches to crop management—essential for building resilient food systems in the face of climate change.

He has already co-authored five peer-reviewed journal articles, a testament to his dedication and growing impact in the fields of spectroscopic analysis, 3D point cloud modeling, and smart agriculture.

At RAN, Emmanuel will be steering the development of local context specific agro-bioscience innovation tailored to boost rural innovation in Agroecology and Regenerative Agriculture 
.`,
        social: {
            linkedin: "#",
            twitter: "#",
            facebook: "#",
            instagram:"#"
        },
        aosDelay: 200,
    },
       {
        id: 3,
        name: "Emma-Louise Smith",
        title:"Fundraising and Capacity Development Lead ",
        image: "/assets/images/emma.jpg",
        bio: `Emma-Louise has a wealth of experience in grassroots mobilisation, resource mobilisation, and sustainable development, with a deep passion for nature-based solutions and climate justice. Her journey aligns with our mission—supporting young people in Karamoja to lead the way in agroecology and regenerative agriculture, indigenous seed sovereignty, and rural food systems transformation grounded around building rural resilience and self sufficiency.

We are more than honoured and humbled to have her join our team at the Rural Agroecology Network, driven by her lifelong commitment to sustainability, equity, and the power of community-led transformation. We really have a great clarity in the future ahead of us.

As the founder of Wildlife Initiative for Lifestyle Diversity and Keep the  Wild Alive, her mission is bold and urgent: to restore the fractured bond between people and the natural world. She believes firmly that nature restoration isn’t just about trees or species—it’s about identity, belonging, and the stories we tell ourselves about our place in the world, remembering we’re part of nature, we should protect it instinctively.

Emma-Louise's work lives at the intersection of science and soul. With a background in conservation, education, and grassroots empowerment, she specializes in turning ideas into action—through strategic fundraising, capacity building, and storytelling that moves people. She brings an incredible structure to vision and heart to strategy, supporting our institute to make the desired real change.

In every role she takes on, she leads with one core belief: we don’t need to “save” nature—we need to return to it.

She encourages us to rewild our hearts, minds, and landscapes—together.

In this role, Emma-Louise will play a critical part in strengthening our internal systems and strategies to ensure long-term sustainability. From designing funding strategies to building relationships with aligned donors and partners - amplifying globally our voices and impactful work on rural food systems.
`,
        social: {
            linkedin: "https://www.linkedin.com/in/emma-louise-smith-4b90a8209?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app",
            twitter: "#",
            facebook: "https://www.facebook.com/emilou.smith.9",
            instagram:"https://www.instagram.com/3mmalouise_smith?igsh=YzljYTk1ODg3Zg==",
        },
        aosDelay: 200,
    },

        {
        id: 2,
        name: "Akine Wilfred ",
        title: "Information Technology and Monitoring & Evaluation Lead",
        image: "/assets/images/alfred.jpg",
        bio: `Wilfred is an experienced Information Technology and Evaluation Specialist with a strong background in digital systems and data-driven program design. He leads the integration of innovative ICT solutions to strengthen monitoring, evaluation, and learning processes across the organization

He holds a National Diploma in Computer Science from Uganda Martyrs University and is currently pursuing a Bachelor of Science in Software Engineering at Uganda Technology and Management University.

In his role, Wilfred ensures seamless connectivity between field agents and central teams—facilitating real-time data collection, improving digital literacy, and enhancing remote collaboration across program sites.

He is passionate about using technology to improve program delivery, operational efficiency, and communication with partners. His work continues to drive innovation and measurable impact across all levels of the organization.

Outside his professional life, Wilfred is a devoted Christian and an active member of the Embassy of God Church, where he contributes to community fellowship and church development programs. His values are rooted in service, integrity, and innovation.`,
        social: {
            linkedin: "#",
            twitter: "#",
            facebook: "#",
            instagram:"#",
        },
        aosDelay: 100,
    },

       {
        id: 3,
        name: "Brian Abura Oringo",
        title: "Finance and Administration Lead ",
        image: "/assets/images/abura.png",
        bio: `Brian is a broadly experienced Finance and Administration expert with managerial and administrative experience in public, private and humanitarian contexts. He has good project and financial management skills, a high degree of professionalism, planning and organizing skills, project  planning, people management, institutional accountability with very high integral values and enthusiasm for continuous learning and improvement.

Brian holds a CPA certification from the Institute of Certified Public Accountants of Uganda (ICPAU), with Membership Number 133028. 

Brian has over 5 years’ work experience and knowledge in Finance and Administration in both National and International Non-Governmental Organizations. His competences include; Budget preparation and Management, Preparation of Monthly Income and expenditure reports, preparation of financial transaction documents, vouchers maintenance, book keeping and data processing, Using various type of payment platforms which are not limited to Business OnLine banking systems, beyond and flexi pay mobile money payments, preparation of monthly bank reconciliations, Filing of returns with all the relevant statutory bodies that is URA, NSSF and LST, Assets and Inventory Management, filing and documentation, people management and development of cohesive team structures and efficient resource management.

Brian has excellent financial, analytical and financial proposal writing skills with capacity to process qualitative and quantitative information and produce clear and precise reports. He is proficient in use of MS Office, particularly MS Excel, Word, Power point, Publisher, Internet and email, QuickBooks, ERP, and knowledge of Sun plus Accounting Packages.

At Rural Agroecology Network, Brian is committed to ensuring a more robust and highly functional finance and administration, that meets and exceeds partner interests for a more sustainable organization's development and operations.
`,
        social: {
            linkedin: "https://www.linkedin.com/in/brian-abura-oringo-05576824b?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app",

            twitter: "#",
            facebook: "https://www.facebook.com/profile.php?id=61574882170431",
        },
        aosDelay: 200,
    },
    {
        id: 4,
        name: "Michael Lemu",
        title: "Agroecology and Regenerative Agriculture Master Trainer",
        image: "/assets/images/lemu.jpg",
        bio: `We are excited to introduce Michael, who joins the Rural Agroecology Network as our
Agroecology and Regenerative Agriculture Master Trainer.
Michael holds a Bachelor of Science in Agriculture, majoring in Agronomy, from Makerere
University. He brings deep passion and expertise in agronomy, with hands-on experience using
the Resilience Design Regenerative Agriculture Toolkit to support effective extension service
delivery.
In his role, Michael works closely with Community-Based Facilitators through the Farmer Field
School approach, promoting sustainable agricultural practices and natural resource management
across Karamoja. His mission is to improve productivity and build community resilience by
advancing agroecological methods that are adaptable to the region’s increasingly erratic climate.
Michael is deeply committed to sharing his skills and knowledge with rural communities,
aiming to empower farmers in Karamoja to thrive through sustainable, regenerative, and
climate-smart farming practices for improved livelihoods.
We’re thrilled to have Michael on the team!`,
        social: {
            linkedin: "https://www.linkedin.com/in/michael-lemu-91691a358?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app",
            twitter: "#",
            facebook: "#",
        },
        aosDelay: 300, // Delay for animation
    },
]);

const isModalOpen = ref(false);
const selectedMember = ref({});

const openModal = (member) => {
    selectedMember.value = member;
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
    selectedMember.value = {};
};

onMounted(() => {
    AOS.init({
        duration: 1000,
        once: true,
    });
});
</script>

<style scoped>
.landing-section {
    position: relative;
    background-size: cover;
    background-position: center;
    height: 25vh;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 10px;
    margin-top: 80px;
    animation: fadeIn 1.5s ease-in;
}

.overlay {
    position: absolute;
    top: 0;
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
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

body.dark-theme-body .main-content2 {
    background-color: #222;
}

.team-section {
    margin-top: 20px;
    max-width: 1200px;
    margin-left: auto;
    margin-right: auto;
    padding: 0 20px;
    text-align: center;
}

.team-section h2 {
    font-size: 30px;
    font-weight: bold;
    margin-top: 30px;
    margin-bottom: 8px;
    color: #235620;
}

body.dark-theme-body .team-section h2 {
    color: white;
}

.team-section p {
    font-size: 1.1em;
    margin-bottom: 40px;
    color: #555;
}

body.dark-theme-body .team-section p {
    color: white;
}

.team-cards {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
}

.team-card {
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    width: 250px;
    padding: 20px;
    transition: transform 0.3s;
    margin-bottom: 50px;

    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}

body.dark-theme-body .team-card {
    background-color: #222;
    border: 1px solid #235620;
}

.team-card:hover {
    transform: translateY(-5px);
}

.team-card img {
    border-radius: 50%;
    width: 100px;
    height: 100px;
    padding-left: 1px;
    object-fit: cover;
    margin-bottom: 15px;
}

.team-card h3 {
    margin: 10px 0 5px;
    font-size: 1.2em;
}

.team-card p {
    font-size: 0.9em;
    color: #777;
    margin-bottom: 15px;
}

.social-icons {
    margin-bottom: 15px;
}

.social-icons a {
    margin: 0 5px;
    color: #235620;
    text-decoration: none;
    font-size: 1.2em;
    transition: color 0.3s;
}

body.dark-theme-body .social-icons a {
    color: white;
}

.social-icons a:hover {
    color: #218838;
}

.view-profile-btn {
    margin-top: auto;
    padding: 8px 16px;
    background-color: #235620;
    font-weight: bold;
    color: #fff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.view-profile-btn:hover {
    border: 1px solid #235620;
    background-color: white;
    color: #235620;
}

/* MODAL STYLES */
.modal {
    display: flex;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.6);
    align-items: center;
    justify-content: center;
    padding: 10px;
    box-sizing: border-box;
}

.modal-content {
    background-color: #ecfdf5;
    border-radius: 10px;
    width: 80%;
    max-width: 500px;
    position: relative;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    display: flex;
    flex-direction: column;
    max-height: 90vh;
    overflow: hidden;
}

body.dark-theme-body .modal-content {
    background-color: #222;
    color: white;
}

.modal-header {
    padding: 15px 20px;
    border-bottom: 1px solid #eee;
    display: flex;
    color: white;
    justify-content: space-between;
    align-items: center;
    background-color: #235620;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
}

body.dark-theme-body .modal-header {
    background-color: #235620;
}

.modal-header h2 {
    margin: 0;
    font-size: 1.4em;
    color: white;
}

body.dark-theme-body .modal-header h2 {
    color: #eee;
}

.close {
    color: #aaa;
    font-size: 32px;
    font-weight: bold;
    cursor: pointer;
    line-height: 1;
    padding: 5px;
}

.close:hover,
.close:focus {
    color: #000;
    text-decoration: none;
}

body.dark-theme-body .close {
    color: #ccc;
}

body.dark-theme-body .close:hover,
body.dark-theme-body .close:focus {
    color: #fff;
}

.modal-body {
    padding: 20px;
    flex-grow: 1;
    overflow-y: auto;
    font-size: 1em;
    line-height: 1.6;
    color: #333;
}

body.dark-theme-body .modal-body {
    color: #eee;
}

.modal-footer {
    padding: 15px 20px;
    border-top: 1px solid #eee;
    text-align: right;
    background-color: #f7f7f7;
    border-bottom-left-radius: 10px;
    border-bottom-right-radius: 10px;
}

body.dark-theme-body .modal-footer {
    background-color: white;
    border-top: 1px solid #666;
}

.close-modal-btn {
    padding: 10px 20px;
    background-color: #235620;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 1em;
    transition: background-color 0.3s ease;
}

.close-modal-btn:hover {
    background-color: #1a4218;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .landing-content h1 {
        font-size: 32px;
    }

    .team-card {
        width: 100%;
        max-width: 300px;
    }

    .modal-content {
        width: 95%;
        margin: 0 10px;
    }
}

@media (max-width: 480px) {
    .landing-section {
        height: 20vh;
    }

    .landing-content h1 {
        font-size: 28px;
    }

    .team-section {
        padding: 0 15px;
    }

    .team-section h2 {
        font-size: 26px;
    }

    .team-section p {
        font-size: 1em;
    }

    .team-card {
        padding: 15px;
    }

    .team-card img {
        width: 80px;
        height: 80px;
    }

    .modal-header h2 {
        font-size: 1.2em;
    }

    .modal-body {
        font-size: 0.9em;
    }

    .close {
        font-size: 28px;
    }
}
</style>
