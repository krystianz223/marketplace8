document.querySelectorAll(".card").forEach(card => {
    card.addEventListener("mousemove", e => {
        card.style.transform = "rotateY(5deg) rotateX(5deg)";
    });

    card.addEventListener("mouseleave", () => {
        card.style.transform = "rotateY(0) rotateX(0)";
    });

    function validateForm() {
    let login = document.getElementById("login").value;
    let email = document.getElementById("email").value;
    let pass = document.getElementById("password").value;
    let error = document.getElementById("error");

    if(login.length < 3){
        error.innerText = "Login musi mieć min. 3 znaki";
        return false;
    }

    if(!email.includes("@")){
        error.innerText = "Podaj poprawny email";
        return false;
    }

    if(pass.length < 6){
        error.innerText = "Hasło min. 6 znaków";
        return false;
    }

    return true;
}

function validateProduct(){
    let name = document.getElementById("name").value;
    let desc = document.getElementById("description").value;
    let price = document.getElementById("price").value;
    let error = document.getElementById("error");

    if(name.length < 3){
        error.innerText = "Nazwa musi mieć min. 3 znaki";
        return false;
    }

    if(desc.length < 5){
        error.innerText = "Dodaj krótki opis";
        return false;
    }

    if(price <= 0){
        error.innerText = "Podaj poprawną cenę";
        return false;
    }

    return true;
}

});

