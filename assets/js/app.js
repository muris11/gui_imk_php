// assets/js/app.js
console.log("app.js loaded successfully!");

// Intersection Observer untuk animasi card muncul dengan stagger yang lebih smooth
const cards = document.querySelectorAll(".card");

const observer = new IntersectionObserver(
  (entries) => {
    entries.forEach((entry, index) => {
      if (entry.isIntersecting) {
        setTimeout(() => {
          entry.target.style.animationDelay = `${index * 0.2}s`;
          entry.target.classList.add("visible");
        }, index * 200); // Stagger delay 200ms per card
        observer.unobserve(entry.target);
      }
    });
  },
  {
    threshold: 0.1,
  }
);

cards.forEach((card) => observer.observe(card));

// Intersection Observer untuk output items
const outputItems = document.querySelectorAll(".output-item");

const outputObserver = new IntersectionObserver(
  (entries) => {
    entries.forEach((entry, index) => {
      if (entry.isIntersecting) {
        setTimeout(() => {
          entry.target.style.opacity = "0";
          entry.target.style.transform = "translateY(20px)";
          entry.target.style.transition =
            "all 0.5s cubic-bezier(0.23, 1, 0.32, 1)";
          setTimeout(() => {
            entry.target.style.opacity = "1";
            entry.target.style.transform = "translateY(0)";
          }, 50);
        }, index * 100);
        outputObserver.unobserve(entry.target);
      }
    });
  },
  {
    threshold: 0.1,
  }
);

outputItems.forEach((item) => outputObserver.observe(item));

// Handle form submit loading animation
document.querySelector("form").addEventListener("submit", function (e) {
  const submitBtn = document.getElementById("submitBtn");
  const btnText = document.getElementById("btnText");
  const btnLoader = document.getElementById("btnLoader");

  submitBtn.disabled = true;
  btnText.style.display = "none";
  btnLoader.style.display = "flex";

  // Re-enable after 2 seconds (simulating processing)
  setTimeout(() => {
    submitBtn.disabled = false;
    btnText.style.display = "inline";
    btnLoader.style.display = "none";
  }, 2000);
});
