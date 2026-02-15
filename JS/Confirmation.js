const ingredients = ["cheese", "meat", "pasta", "sauce"];
const container = document.getElementById("lasagnaContainer");

function stackIngredients(index = 0) {
  if (index >= ingredients.length) {
    showCheckmark();
    return;
  }

  const ing = document.createElement("div");
  ing.className = `ingredient ${ingredients[index]}`;
  ing.style.top = `${180 - index * 22}px`; // Stack up
  container.appendChild(ing);

  // Animate it
  setTimeout(() => {
    ing.style.opacity = 1;
    stackIngredients(index + 1);
  }, 600);
}

function showCheckmark() {
  const check = document.getElementById("checkmark");
  const message = document.getElementById("message");

  setTimeout(() => {
    check.style.display = "block";
    message.style.display = "block";
  }, 500);
}

// Call this after form submission
function showLoadingAnimation() {
  document.getElementById("loadingScreen").style.display = "flex";
  stackIngredients();
}
