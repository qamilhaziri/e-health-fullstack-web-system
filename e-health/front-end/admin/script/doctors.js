document.addEventListener('DOMContentLoaded', () => {

      fetch('http://localhost/e-health/back-end/doctor/doctorcontroller.php').then(respoonse => {
        console.log('in response');
        if(!respoonse.ok){
             alert('Error fetching appointment data !')
            console.error('Error fetching appointment data !')
        }

        return respoonse.json();
    }).then(data => {
        console.log(data);

        displayDoctors(data);
    })
})




function displayDoctors(data){
    const tabela = document.getElementById('vizita');

    let html ="";
    data.forEach(element => {
        if(element.statusAccount == 'Aktive')
        html += ` <tr><td>${element.emri}</td><td>${element.mbiemri}</td><td>${element.specializimi}</td><td class="shiko"><a href="doctorInfo.php?id=${element.mjeku_id}" type="submit" class="shikoBtn">Shiko</a></td><td class="anulo"><button type="submit" data-id=${element.mjeku_id} onclick="largo(this)" class="anuloBtn">Largo</button></td></tr>`
    });

    tabela.innerHTML += html;
}


function largo(elementi) {
    const id = elementi.dataset.id;

    if(confirm('A jeni i sigurt që dëshironi të largoni?')){
    fetch(`http://localhost/e-health/back-end/doctor/doctorcontroller.php?id=${id}&action=delete`, {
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