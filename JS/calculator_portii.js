function updateQuantities() {
    var servings = document.getElementById("servings").value;
    if(servings<1||servings>100){
        alert("Ejti Nebun?????")
    }
    else{

    var items = document.querySelectorAll(".item");

    for (var i = 0; i < items.length; i++) {
        var baseQuantity = items[i].getAttribute("data-quantity");
        var newQuantity = baseQuantity * servings;
        items[i].innerHTML = newQuantity + items[i].getAttribute("data-unit");
    }
    }   
}


