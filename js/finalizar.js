if (document.readyState == "loading") {
    document.addEventListener("DOMContentLoaded", ready)
} else {
    ready()
}

function ready() {
    const tableFinal = document.getElementById("table-finalizar")

    let carrinho = JSON.parse(localStorage.getItem("carrinho"))

    for(let i = 0; i < carrinho.lanches.length; i++){
        let lanche = carrinho.lanches[i]

        let elementTable = document.createElement("tr")
        elementTable.classList.add("element-final")

        let priceFormatted = new Intl.NumberFormat("pt-BR", { style: "currency", currency: "BRL" }).format(lanche.price)
    
        elementTable.innerHTML = `
        <td>
            <div class="cart-img-title">
                <img class="cart-img img-fluid" src="${lanche.img}" alt="${lanche.nome}">
                <p class="cart-title" name="produto">${lanche.nome}</p>
            </div>
        </td>
        <td class="obs-finalizar">
            <textarea cols="15" maxlength="200" style="padding: 5px;" rows="2" class="obs-cart form-control">${lanche.obs}</textarea>
        </td>
        <td>
            <div class="cart-img-title">
                <p class="cart-price text-center">${priceFormatted}</p>
                <div class="cart-qtde-remove">
                    <p class="cart-qtde">${lanche.qtde}x</p>
                    <i class="btn-remove icon-remove-cart icon-trash"></i>
                </div>
            </div>
        </td>
        `
        tableFinal.append(elementTable)
    }
    const btnRemove = document.getElementsByClassName("btn-remove")
    for(let i = 0; i < btnRemove.length; i++){
        btnRemove[i].addEventListener("click", removeProduct)
    }
    document.getElementById("pedido-finalizado").addEventListener("click", enviarServidor)

    updateTotalCart()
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
    let total = 0
    const tableElements = document.getElementsByClassName("cart-price")
    if(tableElements.length < 1) {
        window.alert("Não há nenhum produto no seu carrinho, você será redirecionado a nossa página de cardápio.")
        location.href = "menu.php"
    } else {
        for(let i = 0; i < tableElements.length; i++) {
            let priceToFloat = parseFloat(tableElements[i].innerText.replace("R$", "").replace(",", "."))
            total += priceToFloat
        }
        document.getElementById("footer-total").innerHTML = `Total: ${new Intl.NumberFormat("pt-BR", { style: "currency", currency: "BRL" }).format(total)}`
    }   
}

async function enviarServidor() {
    let carrinho = JSON.parse(localStorage.getItem("carrinho"))
    await fetch("salvar-pedido.php", {
        method: "POST",
        body: JSON.stringify(carrinho),
        headers: {
            "Content-Type": "application/json"
        }
    }).then((resposta) => {
        resposta.json().then(data => {
            window.alert(data.msg)
        })

        if(resposta.status == 200){
            localStorage.removeItem("carrinho")
            location.href = "endereco.php"
        }
    })
}