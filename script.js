const registerBtn = document.getElementById("registerBtn");
const confirmation = document.getElementById("confirmation");

registerBtn.addEventListener("click", () => {
    confirmation.classList.remove("hidden");
});
