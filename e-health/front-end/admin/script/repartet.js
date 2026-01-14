document.addEventListener('DOMContentLoaded', () => {

      fetch('http://localhost/e-health/back-end/repart/repartcontroller.php').then(respoonse => {
        console.log('in response');
        if(!respoonse.ok){
             alert('Error fetching appointment data !')
            console.error('Error fetching appointment data !')
        }

        return respoonse.json();
    }).then(data => {
        console.log(data);

        displayRepartet(data);
    })
})




function displayRepartet(data){
    const tabela = document.getElementById('vizita');

    let html ="";
    data.forEach(element => {
        if(element.status == 'Aktive')
        html += ` <tr><td>${element.emri}</td><td class="shiko"><a href="repartInfo.php?id=${element.repart_id}" type="submit" class="shikoBtn">Shiko</a></td><td class="anulo"><button type="submit" data-id=${element.repart_id} onclick="largo(this)" class="anuloBtn">Largo</button></td></tr>`
    });

    tabela.innerHTML += html;
}


function largo(elementi) {
    const id = elementi.dataset.id;

    if(confirm('A jeni i sigurt që dëshironi të largoni?')){
    fetch(`http://localhost/e-health/back-end/repart/repartcontroller.php?id=${id}&action=delete`, {
        method: "PATCH"
    }).then(response => {
        if(!response.ok){
            console.log('Error while deleting');
        }
        console.log('u kry');
        window.location.reload();
    }) 
    }
}