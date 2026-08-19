<template>
    <div class="blogs-page">
        <section class="page-header">
            <p class="eyebrow">Insights & stories</p>
            <h1>Blog & News</h1>
        </section>

        <section class="posts-wrap" v-if="loading">
            <div class="loading">Loading posts...</div>
        </section>

        <section class="posts-wrap" v-else-if="posts.length">
            <article v-for="post in posts" :key="post.id" class="post-card">
                <img v-if="post.featured_image" :src="post.featured_image" :alt="post.title" class="post-image" />
                <div class="post-body">
                    <div class="meta-row">
                        <span class="badge">{{ post.category }}</span>
                        <span class="date">{{ formatDate(post.published_at) }}</span>
                    </div>
                    <h2>{{ post.title }}</h2>
                    <p class="excerpt" v-if="post.excerpt">{{ post.excerpt }}</p>
                    <div class="content" v-html="formatBody(post.body)"></div>
                </div>
            </article>
        </section>

        <section class="posts-wrap empty" v-else>
            <div class="empty-state">
                <h2>No published posts yet</h2>
                <p>New stories will appear here once the admin publishes them.</p>
            </div>
        </section>
    </div>
</template>

<script>
export default {
    name: "BlogsPage",
    data() {
        return {
            posts: [],
            loading: true,
            error: "",
        };
    },
    mounted() {
        this.loadPosts();
    },
    methods: {
        async loadPosts() {
            try {
                const response = await fetch('/api/posts');

                if (!response.ok) {
                    throw new Error('Failed to load posts');
                }

                this.posts = await response.json();
            } catch (error) {
                this.error = 'Unable to load posts right now.';
                console.error(error);
            } finally {
                this.loading = false;
            }
        },
        formatDate(value) {
            if (!value) return '';
            const date = new Date(value);
            return new Intl.DateTimeFormat('en', {
                year: 'numeric',
                month: 'short',
                day: 'numeric',
            }).format(date);
        },
        formatBody(value) {
            if (!value) return '';
            return value.replace(/\n/g, '<br />');
        },
    },
};
</script>

<style scoped>
.blogs-page {
    max-width: 1100px;
    margin: 7rem auto 4rem;
    padding: 0 1rem;
    color: #1f2937;
}

.page-header {
    text-align: center;
    margin-bottom: 2rem;
}

.eyebrow {
    color: #166534;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    font-weight: 700;
    font-size: 0.75rem;
    margin-bottom: 0.75rem;
}

.page-header h1 {
    font-size: clamp(2.2rem, 4vw, 4rem);
    font-weight: 800;
    color: #123a24;
    margin: 0;
}

.posts-wrap {
    display: grid;
    gap: 1.5rem;
}

.post-card {
    display: grid;
    grid-template-columns: 260px 1fr;
    gap: 1.25rem;
    background: rgba(255, 255, 255, 0.9);
    border: 1px solid rgba(15, 23, 42, 0.08);
    border-radius: 1.25rem;
    overflow: hidden;
    box-shadow: 0 12px 25px rgba(15, 23, 42, 0.06);
}

.post-image {
    width: 100%;
    height: 100%;
    min-height: 220px;
    object-fit: cover;
}

.post-body {
    padding: 1.5rem;
}

.meta-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    margin-bottom: 1rem;
}

.badge {
    display: inline-block;
    background: #ecfdf5;
    color: #166534;
    border-radius: 999px;
    padding: 0.4rem 0.75rem;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
}

.date {
    color: #64748b;
    font-size: 0.82rem;
}

.post-body h2 {
    margin: 0 0 0.8rem;
    color: #123a24;
    font-size: clamp(1.5rem, 2vw, 2.2rem);
}

.excerpt {
    margin: 0 0 1rem;
    color: #475569;
    line-height: 1.7;
    font-size: 1rem;
}

.content {
    color: #334155;
    line-height: 1.8;
}

.loading,
.empty-state {
    background: rgba(255, 255, 255, 0.8);
    border: 1px solid rgba(15, 23, 42, 0.08);
    border-radius: 1rem;
    padding: 2rem;
    text-align: center;
    color: #475569;
}

.empty-state h2 {
    color: #123a24;
    margin-bottom: 0.5rem;
}

@media (max-width: 768px) {
    .post-card {
        grid-template-columns: 1fr;
    }

    .post-image {
        min-height: 200px;
    }
}
</style>
