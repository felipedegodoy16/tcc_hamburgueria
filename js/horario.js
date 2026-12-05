if (document.readyState == "loading") {
    document.addEventListener("DOMContentLoaded", ready)
} else {
    ready()
}

function ready() {
    let horario = window.document.getElementById('horario')
    let data = new Date()
    let dia = data.getDay()
    let horas = data.getHours()
    let minutos = data.getMinutes()
    setInterval(function() {
    let dataAtual = new Date()
    let fullHoras = window.document.getElementById('horas')
    fullHoras.innerHTML = `${dataAtual.toLocaleTimeString('pt-BR')}`}, 1000)
    
    
    switch (dia) {
        case 0:
            horario.innerHTML = 'Estamos fechados reabriremos Terça-feira às 18 horas'
            break
        case 1:
            horario.innerHTML = 'Estamos fechados reabriremos amanhã às 18 horas'
            break
        case 2:
            if (horas < 18) {
                horario.innerHTML = 'Estamos fechados reabriremos hoje às 18 horas'
            } else if (horas > 21 && minutos > 29) {
                horario.innerHTML = 'Acabamos de fechar reabriremos amanhã às 18 horas'
            }
            else {
                horario.innerHTML = 'Estamos abertos! Fecharemos às 22:30 horas'
            }
            break
        case 3:
            if (horas < 18) {
                horario.innerHTML = 'Estamos fechados reabriremos hoje às 18 horas'
            } else if (horas > 21 && minutos > 29) {
                horario.innerHTML = 'Acabamos de fechar reabriremos amanhã às 18 horas'
            }
            else {
                horario.innerHTML = 'Estamos abertos! Fecharemos às 22:30 horas'
            }
            break
        case 4:
            if (horas < 18) {
                horario.innerHTML = 'Estamos fechados reabriremos hoje às 18 horas'
            } else if (horas > 22) {
                horario.innerHTML = 'Acabamos de fechar reabriremos amanhã às 18 horas'
            }
            else {
                horario.innerHTML = 'Estamos abertos! Fecharemos às 23 horas'
            }
            break
        case 5:
            if (horas < 18) {
                horario.innerHTML = 'Estamos fechados reabriremos hoje às 18 horas'
            } else if (horas > 22) {
                horario.innerHTML = 'Acabamos de fechar reabriremos amanhã às 18 horas'
            }
            else {
                horario.innerHTML = 'Estamos abertos! Fecharemos às 23 horas'
            }
            break
        case 6:
            if (horas < 18) {
                horario.innerHTML = 'Estamos fechados reabriremos hoje às 18 horas'
            } else if (horas > 22) {
                horario.innerHTML = 'Acabamos de fechar reabriremos Terça-feira às 18 horas'
            }
            else {
                horario.innerHTML = 'Estamos abertos! Fecharemos às 23 horas'
            }
            break
        default:
            horario.innerHTML = ''
    }
}

