document.addEventListener("DOMContentLoaded", () => {
  const searchInput = document.getElementById("live-search");
  const postList = document.getElementById("post-list");
  const loadMoreBtn = document.getElementById("load-more-btn");
  const loadMoreContainer = document.getElementById("load-more-container");

  let offset = 5; // Starting offset (since index.php shows first 5)
  const limit = 5; // Should match the limit in your PHP

  // 1. Live Search Logic
  if (searchInput) {
    searchInput.addEventListener("input", function () {
      let query = this.value;

      // Hide load more button while searching to prevent confusion
      if (loadMoreContainer) {
        loadMoreContainer.style.display = query.length > 0 ? "none" : "block";
      }

      fetch("search_ajax.php?q=" + encodeURIComponent(query))
        .then((res) => res.text())
        .then((data) => {
          postList.innerHTML = data;
        });
    });
  }

  // 2. Load More Logic (Unified)
  if (loadMoreBtn) {
    loadMoreBtn.addEventListener("click", function () {
      const btn = this;

      btn.disabled = true;
      btn.innerText = "Loading...";

      // Show a "Loading..." state
      const originalText = btn.innerText;
      btn.innerText = "Loading...";
      btn.disabled = true;

      fetch("load_more.php?offset=" + offset)
        .then((response) => response.text())    
        .then((data) => {
          const trimmedData = data.trim();

          if (trimmedData === "END_OF_DATA") {
            // This is where the magic happens!
            // We change the BUTTON, not the post list.
            loadMoreBtn.innerText = "No more posts";
            loadMoreBtn.disabled = true;
            loadMoreBtn.style.opacity = "0.5";
          } else {
            // Only append to the list if it's actual post HTML
            postList.insertAdjacentHTML("beforeend", trimmedData);
            offset += 5;
            loadMoreBtn.innerText = "Load More Posts";
            loadMoreBtn.disabled = false;
          }
        })
        .catch((err) => {
          console.error("Fetch error:", err);
          btn.innerText = "Error Loading Posts";
          btn.disabled = false;
        });
    });
  }
});
