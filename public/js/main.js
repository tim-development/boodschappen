/* ------------------------------------------------------------------------------------------------------------------ */

const productNames = document.getElementsByClassName("productName");
const productPrices = document.getElementsByClassName("productPrice");
const productQuantities = document.getElementsByClassName("productQuantity");
const subtotalCosts = document.getElementsByClassName("subtotalCosts");
const totalCosts = document.getElementById("totalCosts");

/* ------------------------------------------------------------------------------------------------------------------ */

function updateTable() {
  
  let subtotal = 0;
  let total = 0;
  
  for (let i = 0; i < productNames.length; i++) {
    
    subtotal = Number(productPrices[i].innerHTML) * Number(productQuantities[i].value);
    total = total + subtotal;
    
    subtotalCosts[i].innerHTML = subtotal.toFixed(2);
  }
  totalCosts.innerHTML = total.toFixed(2);
}

button.addEventListener("click", function() { updateTable() });

/* ------------------------------------------------------------------------------------------------------------------ */
