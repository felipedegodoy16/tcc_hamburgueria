if (document.readyState == "loading") {
    document.addEventListener("DOMContentLoaded", ready)
} else {
    ready()
}

function ready() {
    const magicEye = document.getElementsByClassName("olho-magico")
    for(let i = 0; i < magicEye.length; i++){
        magicEye[i].addEventListener("click", revelar)
    }
}

function revelar(event) {
    const btn = event.target
    const inputPassword = btn.parentElement.getElementsByClassName("senha-revelar")[0]
    if(inputPassword.type == "password"){
        inputPassword.type = 'text'
    } else {
        inputPassword.type = 'password'
    }
}