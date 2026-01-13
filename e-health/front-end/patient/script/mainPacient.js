document.addEventListener('DOMContentLoaded', () =>{

    fetch('http://localhost/e-health/back-end/sessionController.php', {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json'
        },
        credentials: 'include',
    }).then(response => {
        return response.json() 
    }).then(data => {
        if(data != null){
             window.location.href = data.redirect;
        }
    })
    
    fetch('http://localhost/e-health/back-end/analysis/analysisController.php').then(response => {
        console.log('in response')
        if(!response.ok){
            alert('Error fetching analysis data !')
            console.error('Error fetching analysis data !')
        }
        console.log('Got response');
        return response.json()
    }).then(analysisData => {
        console.log(analysisData);

        /*fetch()*/

        displayAnalyisisData(analysisData);
    })

    fetch('http://localhost/e-health/back-end/appointment/AppointmentController.php').then(respoonse => {
        console.log('in response');
        if(!respoonse.ok){
             alert('Error fetching appointment data !')
            console.error('Error fetching appointment data !')
        }

        return respoonse.json();
    }).then(appointmentData => {
        console.log(appointmentData);

        displayAppointmentData(appointmentData);
    })
    
     fetch('http://localhost/e-health/back-end/appointment/AppointmentController.php?repartId=3').then(respoonse => {
        console.log('in response');
        if(!respoonse.ok){
             alert('Error fetching appointment data !')
            console.error('Error fetching appointment data !')
        }

        return respoonse.json();
    }).then(labData => {
        console.log(labData);

        displayLabData(labData);
    })

     fetch('http://localhost/e-health/back-end/appointment/AppointmentController.php?repartId=2').then(respoonse => {
        console.log('in response');
        if(!respoonse.ok){
             alert('Error fetching appointment data !')
            console.error('Error fetching appointment data !')
        }

        return respoonse.json();
    }).then(pedData => {
        console.log(pedData);

        displayPedData(pedData);
    })

}); 

function logout(){

    fetch('http://localhost/e-health/back-end/sessionController.php?logout=true', {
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

function displayAnalyisisData(analysisData){
    const tabela = document.getElementById('rezultate');
    console.log(analysisData)
    let html ="";
    analysisData.forEach(element => {

        html += ` <tr><td>${element.lloji_analize}</td><td>${element.emri} ${element.mbiemri}</td><td>${element.data_leshimit}</td><td class="shiko"><a href="analysis.php?id=${element.analize_id}" type="submit" class="shikoBtn">Shiko</a></td></tr>`
    });

    tabela.innerHTML += html;
}

function  displayAppointmentData(appointmentData) {
    const tabelaAppointment = document.getElementById('vizita');
    const dataSot = new Date();
    
  
    let html = "";

    appointmentData.forEach(element => {
        let dataV = new Date(element.data_vizites); 
        if(element.status == 'Aktive' && dataV >= dataSot){
            
            html +=` <tr><td>Mjeku Familjar</td><td>${element.emri} ${element.mbiemri}</td><td>${element.data_vizites}</td><td><p class="status">Aktive</p></td><td class="anulo"><button type="submit" data-id=${element.vizita_id} onclick="anulo(this)" class="anuloBtn">Anulo</button></td></tr>`;
        }
    })

    tabelaAppointment.innerHTML = html;

}

function  displayLabData(labData) {
    const tabelaLab = document.getElementById('lab');
    const dataSot = new Date();
    
  
    let html = "";

    labData.forEach(element => {
        let dataV = new Date(element.data_vizites); 
        if(element.status == 'Aktive' && dataV >= dataSot){
            
            html +=` <tr><td>Laborator</td><td>${element.emri} ${element.mbiemri}</td><td>${element.data_vizites}</td><td><p class="status">Aktive</p></td><td class="anulo"><button type="submit" data-id=${element.vizita_id} onclick="anulo(this)" class="anuloBtn">Anulo</button></td></tr>`;
        }
    })

    tabelaLab.innerHTML = html;

}

function  displayPedData(pedData) {
    const tabelaPed = document.getElementById('ped');
    const dataSot = new Date();
    
  
    let html = "";

    pedData.forEach(element => {
        let dataV = new Date(element.data_vizites); 
        if(element.status == 'Aktive' && dataV >= dataSot){
            
            html +=` <tr><td>Pediatri</td><td>${element.emri} ${element.mbiemri}</td><td>${element.data_vizites}</td><td><p class="status">Aktive</p></td><td class="anulo"><button type="submit" data-id=${element.vizita_id} onclick="anulo(this)" class="anuloBtn">Anulo</button></td></tr>`;
        }
    })

    tabelaPed.innerHTML = html;

}

function anulo(elementi) {
    const id = elementi.dataset.id;

    if(confirm('A jeni i sigurt që dëshironi të anuloni?')){
    fetch('http://localhost/e-health/back-end/appointment/AppointmentController.php', {
        method: "PATCH",
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({vizitaId: id, status: 'Anuluar'})
    }).then(response => {
        if(!response.ok){
            console.log('Error while updating');
        }
        console.log('u kry');
        window.location.reload();
    }) 
    }
}