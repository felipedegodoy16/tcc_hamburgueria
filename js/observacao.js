if (document.readyState == "loading") {
    document.addEventListener("DOMContentLoaded", ready)
} else {
    ready()
}

function ready() {
    const addToCartButtons = document.getElementsByClassName("btn-adicionar")
    for (let i = 0; i < addToCartButtons.length; i++) {
        addToCartButtons[i].addEventListener("click", addProductToObs)
    }
}

function addProductToObs(event) {
    const button = event.target
    const productInfos = button.parentElement.parentElement
    const productImage = productInfos.getElementsByClassName("card-img-carrinho")[0].src
    const productTitle = productInfos.getElementsByClassName("card-title-carrinho")[0].innerText
    const productDesc = productInfos.getElementsByClassName("info")[0].innerText
    const productPrice = productInfos.getElementsByClassName("btn-adicionar")[0].innerText.replace("+", "")
    let modal = document.getElementById("modal-obs")

    let obsProduct = modal.children.item(0)

    obsProduct.classList.add("obs-body")
        
    obsProduct.innerHTML = 
    `
    <img class="obs-img" src="${productImage}" alt="${productTitle}">
    <div>
        <p class="obs-title">${productTitle}</p>
        <p class="obs-descricao">${productDesc}</p>
        <div class="obs-qtde-price">
            <input id="quantidade" name="quantidade" class="obs-quantidade" type="number" value="1" min="1">
            <p class="obs-price">${productPrice}</p>
        </div>
    </div>
    `

    const quantityObs = document.getElementById("quantidade")
    quantityObs.addEventListener("change", updateValueObs(productPrice, quantityObs))
}

function updateValueObs(productPrice, quantityObs) {
    quantityObs.addEventListener("change", function(){
        let totalObs = 0
        const productPriceObs = productPrice.replace("R$", "").replace(",", ".")
        let obsQtde = document.getElementById("quantidade").value
        if(obsQtde < 1){
            obsQtde = 1
        }
        totalObs += productPriceObs * obsQtde
        totalObs = totalObs.toFixed(2)
        totalObs = totalObs.replace(".", ",")
        document.querySelector(".obs-qtde-price p").innerText = "R$" + totalObs          
    })
}
