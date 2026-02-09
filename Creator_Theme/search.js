// Fake database
const posts = [
    { title: "Minimal Blogging Setup", content: "Learn how to build a distraction-free blog layout..." },
    { title: "Blog Writing Techniques", content: "Improve your blog writing clarity and readability..." },
    { title: "Building Clean WordPress Themes", content: "Create lightweight themes focused on typography..." },
    { title: "Theme Typography Best Practices", content: "Understanding font hierarchy and readability..." },
    { title: "Optimizing Blog Performance", content: "Performance matters for SEO and user experience..." }
];

document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("globalSearchForm");

    if (form) {
        form.addEventListener("submit", function (e) {
            e.preventDefault();
            const query = document.getElementById("searchInput").value;
            window.location.href = "search.html?q=" + encodeURIComponent(query);
        });
    }

    const params = new URLSearchParams(window.location.search);
    const query = params.get("q");

    if (!query) return;

    const titleElement = document.getElementById("searchTitle");
    const resultsContainer = document.getElementById("results");

    if (!titleElement || !resultsContainer) return;

    titleElement.innerText = 'Search Results for: "' + query + '"';

    const filteredPosts = posts.filter(post =>
        post.title.toLowerCase().includes(query.toLowerCase()) ||
        post.content.toLowerCase().includes(query.toLowerCase())
    );

    // 🔴 Redirect to 404 if no results
    if (filteredPosts.length === 0) {
        window.location.href = "404page.html";
        return;
    }

    filteredPosts.forEach(post => {
        resultsContainer.innerHTML += `
            <div class="post-card">
                <h2>${post.title}</h2>
                <p>${post.content}</p>
            </div>
        `;
    });
});
