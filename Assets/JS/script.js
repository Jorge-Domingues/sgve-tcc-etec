function renderizarVagas(dados){
    const display = document.getElementById("id-park")
    display.innerHTML = ""

    let quantidadeColuna = 0
    let quantidadeLinha = 0

dados.forEach(function(vaga){
    vagaDiv = document.createElement('div')
    vagaDiv.classList.add('vaga')
    //vagaDiv.innerHTML = ""

    if(quantidadeColuna < vaga.coluna){
        quantidadeColuna = vaga.coluna
    }

    if(quantidadeLinha < vaga.linha){
        quantidadeLinha = vaga.linha
    }

    vagaDiv.style.gridRow = vaga.linha + 1
    vagaDiv.style.gridColumn = vaga.coluna + 1

    if(vaga.status == 0){vagaDiv.innerHTML = '<img src="/Assets/Imagens/carro-sedan-na-frente (1).png">'}
    if(vaga.status == 1){vagaDiv.innerHTML = '<img src="/Assets/Imagens/carro-sedan-na-frente (2).png">'}
    if(vaga.status == 2){vagaDiv.innerHTML = '<img src="/Assets/Imagens/carro-sedan-na-frente (3).png">'}
    
    display.appendChild(vagaDiv)
});

    for(let i = 0; i < quantidadeLinha; i++){
        let marcadorLinha = document.createElement("p")
        marcadorLinha.innerHTML = i + 1
        marcadorLinha.classList.add('marcador-linha')  //classe css

        marcadorLinha.style.gridColumn = 1
        marcadorLinha.style.gridRow = 2 + i
        display.appendChild(marcadorLinha)
    }

    for(let i = 0; i < quantidadeColuna; i++){
        let marcadorColuna = document.createElement("p")
        marcadorColuna.innerHTML = String.fromCharCode(65 + i)
        marcadorColuna.classList.add('marcador-coluna') //classe css
        
        marcadorColuna.style.gridColumn = i + 2
        //marcadorColuna.style.gridRow = 

        display.appendChild(marcadorColuna)
    }

//console.log(quantidadeColuna)
//console.log(quantidadeLinha)
}

function BuscarApi(){
    fetch('../API/endpoint-frontend.php')
    .then(res => res.json())
    .then(dadosResponse => renderizarVagas(dadosResponse))
}

setInterval(BuscarApi, 500)
BuscarApi()



