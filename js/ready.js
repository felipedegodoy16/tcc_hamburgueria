if (document.readyState == "loading") {
    document.addEventListener("DOMContentLoaded", ready)
} else {
    ready()
}

function ready() {
    const trash = document.getElementsByClassName("trash")
    for(let i = 0; i < trash.length; i++){
        trash[i].addEventListener("click", removerProduto)
    }

    const pronto = document.getElementsByClassName("block")
    for(let i = 0; i < pronto.length; i++){
        pronto[i].addEventListener("click", produtoPronto)
    }
}

function removerProduto(event) {
    const btn = event.target
    const element = btn.parentElement.parentElement.parentElement
    updateBD(element)
    element.remove()
}

async function updateBD(element) {
    await fetch("remover-produto.php", {
        method: "POST",
        body: element.getElementsByClassName("id-produto")[0].innerText,
        headers: {
            "Content-Type": "application/json"
        }
    }).then((resposta) => {
        resposta.json().then(data => {
            window.alert(data.msg)
        })
    })
    return
}

function produtoPronto(event) {
    const btn = event.target
    const element = btn.parentElement.parentElement.parentElement
    readyBD(element)
    element.remove()
}

async function readyBD(element) {
    await fetch("pedido-pronto.php", {
        method: "POST",
        body: element.getElementsByClassName("id-produto")[0].innerText,
        headers: {
            "Content-Type": "application/json"
        }
    }).then((resposta) => {
        resposta.json().then(data => {
            window.alert(data.msg)
        })
    })
    return
}