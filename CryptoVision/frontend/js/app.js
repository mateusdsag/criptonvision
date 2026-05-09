async function loadCryptos(){

    const response = await fetch(
        'https://api.coingecko.com/api/v3/coins/markets?vs_currency=usd'
    );

    const data = await response.json();

    const container = document.getElementById('crypto-list');

    data.slice(0,12).forEach(coin => {

        container.innerHTML += `
        <div class="card">
            <img src="${coin.image}" width="40">
            <h3>${coin.name}</h3>
            <p>$ ${coin.current_price}</p>
        </div>
        `;
    });
}

loadCryptos();
