if (document.readyState == "loading") {
    document.addEventListener("DOMContentLoaded", ready)
} else {
    ready()
}

function ready() {
    const btnFinalizar = document.getElementById("finalizar-compra")
    btnFinalizar.addEventListener("click", finalizarCompra)
    const addToCart = document.getElementById("add-produto")
    addToCart.addEventListener("click", addProductToCart)
    localStorage.removeItem("carrinho")
}

function addProductToCart() {
    const modal = document.getElementById("modal-obs")
    const addCartImage = modal.getElementsByClassName("obs-img")[0].src
    const addCartTitle = modal.getElementsByClassName("obs-title")[0].innerText
    const addCartPrice = modal.getElementsByClassName("obs-price")[0].innerText
    const addCartQtde = modal.getElementsByClassName("obs-quantidade")[0].value
    const addObsArea = modal.querySelector("form textarea").value

    if (addCartQtde < 1) {
        window.alert("A quantidade inserida não é válida!")
    } else {

        let obj = JSON.parse(localStorage.getItem("carrinho")) ?? { "lanches": [] }

        if (obj.lanches.find(o => o.nome == addCartTitle) == null) {
            let lancheCarrinho = {
                nome: addCartTitle,
                img: addCartImage,
                qtde: parseInt(addCartQtde),
                obs: addObsArea,
                price: parseFloat(addCartPrice.replace("R$", "").replace(",", "."))
            }
            obj.lanches.push(lancheCarrinho)
            localStorage.setItem("carrinho", JSON.stringify(obj))
        }

        const productsCartName = document.getElementsByClassName("cart-title")
        for (let i = 0; i < productsCartName.length; i++) {
            if (productsCartName[i].innerText == addCartTitle) {
                const product = productsCartName[i].parentElement.parentElement.parentElement
                const value = parseInt(product.getElementsByClassName("cart-qtde")[0].innerText.replace("x", ""))
                const qtdeInt = parseInt(addCartQtde)
                const addQtde = value + qtdeInt
                product.getElementsByClassName("cart-qtde")[0].innerHTML = `${addQtde}x`
                const priceAdd = parseFloat(product.getElementsByClassName("cart-price")[0].innerText.replace("R$", "").replace(",", "."))
                const priceFloat = parseFloat(addCartPrice.replace("R$", "").replace(",", "."))
                const addPrice = priceAdd + priceFloat
                let priceUpdated = new Intl.NumberFormat("pt-BR", { style: "currency", currency: "BRL" }).format(addPrice)
                product.getElementsByClassName("cart-price")[0].innerHTML = `${priceUpdated}`
                let observation = product.getElementsByClassName("obs-cart")[0].innerText
                product.getElementsByClassName("obs-cart")[0].innerHTML = `${observation} ${addObsArea}`

                let lanche = obj.lanches.find((o) => o.nome == addCartTitle)
                lanche.qtde = addQtde
                lanche.obs = observation + addObsArea
                lanche.price = addPrice
                localStorage.setItem("carrinho", JSON.stringify(obj))

                updateTotalCart()
                return
            }
        }

        let newCartProduct = document.createElement("tr")
        newCartProduct.classList.add("cart-product")

        newCartProduct.innerHTML = `
        <th>
            <div class="cart-img-title">
                <img class="cart-img img-fluid" src="${addCartImage}" alt="${addCartTitle}">
                <p class="cart-title">${addCartTitle}</p>
            </div>
        </th>
        <td>
            <textarea cols="5" maxlength="200" style="padding: 5px;" rows="1" class="obs-cart form-control">${addObsArea}</textarea>
        </td>
        <td>
            <div class="cart-img-title">
                <p class="cart-price text-center">${addCartPrice}</p>
                <div class="cart-qtde-remove">
                    <p class="cart-qtde">${addCartQtde}x</p>
                    <i class="btn-remove icon-remove-cart icon-trash"></i>
                </div>
            </div>
        </td>
        `

        const tableBody = document.getElementById("table-products")
        tableBody.append(newCartProduct)

        updateTotalCart()

        newCartProduct.getElementsByClassName("btn-remove")[0].addEventListener("click", removeProduct)
    }
}

function removeProduct(event) {
    let nomeLanche = event.target.parentElement.parentElement.parentElement.parentElement.children[0].innerText
    let carrinho = JSON.parse(localStorage.getItem("carrinho"))
    let lanche = carrinho.lanches.find(o => o.nome == nomeLanche)
    let index = carrinho.lanches.indexOf(lanche)
    carrinho.lanches.splice(index, 1)
    localStorage.setItem("carrinho", JSON.stringify(carrinho))
    event.target.parentElement.parentElement.parentElement.parentElement.remove()
    updateTotalCart()
}

function updateTotalCart() {
    let totalPrice = 0
    let tableChild = document.getElementById("table-products")
    let totalCart = document.getElementById("total-price")
    if (tableChild.childElementCount < 1) {
        totalCart.innerHTML = `Total: R$ 00,00`
    } else {
        const allPrices = document.getElementsByClassName("cart-price")
        for (let i = 0; i < allPrices.length; i++) {
            let floatPrice = parseFloat(allPrices[i].innerText.replace("R$", "").replace(",", "."))
            totalPrice += floatPrice
        }
        let formattedPrice = new Intl.NumberFormat("pt-BR", { style: "currency", currency: "BRL" }).format(totalPrice)
        totalCart.innerHTML = `Total: ${formattedPrice}`
    }
}

function finalizarCompra() {
    const elementsTable = document.getElementById("table-products")
    if(elementsTable.childElementCount < 1) {
        window.alert("Não há nenhum elemento dentro do carrinho.")
    } else {
        window.location.href = "finalizar_compra.php"
    }
}