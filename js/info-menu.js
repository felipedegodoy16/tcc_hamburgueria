let btnInfo = document.getElementsByClassName("more-info")
let cardInfos = document.getElementsByClassName("info")
let imgInfos = document.getElementsByClassName("card-img-top")
let titleInfos = document.getElementsByClassName("card-title")
for (let i = 0; i <= btnInfo.length; i++) {
    if (btnInfo[i]) {
        btnInfo[i].addEventListener("click", function clicar() {
            if (cardInfos[i].classList.contains("informacoes")) {
                cardInfos[i].classList.remove("informacoes")
                imgInfos[i].classList.remove("info-img")
                titleInfos[i].classList.remove("info-img")
            } else {
                cardInfos[i].classList.add("informacoes")
                imgInfos[i].classList.add("info-img")
                titleInfos[i].classList.add("info-img")
            }
        })
    }
}

