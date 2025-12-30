const ads = document.querySelectorAll(".ads img");
let index = 0;

function showNextAd() {
    ads[index].classList.remove("active");
    index = (index + 1) % ads.length;
    ads[index].classList.add("active");
}

// Start slider
setInterval(showNextAd, 3000); // Change slide every 3 seconds



// PRODUCT SEARCH
const searchForm = document.querySelector(".search form");
const searchInput = searchForm.querySelector("input");
const productCards = document.querySelectorAll("#products .product-card");

searchForm.addEventListener("submit", function(e){
    e.preventDefault();
    const keyword = searchInput.value.toLowerCase().trim();

    productCards.forEach(card => {
        const name = card.querySelector("h3").textContent.toLowerCase();
        const desc = card.querySelector("p").textContent.toLowerCase();

        if(name.includes(keyword) || desc.includes(keyword)){
            card.style.display = "flex"; // show matching product
        } else {
            card.style.display = "none"; // hide non-matching product
        }
    });
});
