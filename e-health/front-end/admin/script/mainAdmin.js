document.addEventListener('DOMContentLoaded', () =>{


    const form = document.querySelector('form');

    form.addEventListener('submit',(ev) => {
        ev.preventDefault();


            let emri = document.getElementById('kerkoIn').value
      
 
        fetch(`http://localhost/e-health/back-end/patient/patientController.php?action=byName&name=${emri}`).then(
            response => {
                if(!response.ok)
                    console.log('error fetching patient with name');
                return response.json();
            }).then(data => {
                displayPatientData(data);
            })


    })
   
});

function logout(){

    fetch('http://localhost/e-health/back-end/Admin/sessionControllerAdmin.php?logout=true', {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json'
        },
        credentials: 'include',
    }).then(response => {
        return response.json();  
    }).then(data => {
        if(data != null)
            window.location.href = data.redirect;
            
    })
}

function displayPatientData(data) {
 const tabela = document.getElementById('pat');

    let html ="";
    data.forEach(element => {
        if(element.statusAccount == 'Aktive'){
            html += ` <tr><td>${element.emri}</td><td>${element.mbiemri}</td><td>${element.datelindja}</td><td class="shiko"><a href="patientInfo.php?id=${element.pacient_ID}" type="submit" class="shikoBtn">Shiko</a></td><td class="anulo"><button type="submit" data-id=${element.pacient_ID} onclick="largo(this)" class="anuloBtn">Largo</button></td></tr>`
        }
    });

    tabela.innerHTML = html;
}


function largo(elementi) {
    const id = elementi.dataset.id;

    if(confirm('A jeni i sigurt që dëshironi të largoni?')){
    fetch(`http://localhost/e-health/back-end/patient/patientController.php?id=${id}&action=delete`, {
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