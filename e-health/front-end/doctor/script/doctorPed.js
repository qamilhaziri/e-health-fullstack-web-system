document.addEventListener('DOMContentLoaded',() => {

    fetch('http://localhost/e-health/back-end/doctor/doctorcontroller.php?app=true').then(respoonse => {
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
})


function  displayAppointmentData(appointmentData) {
    const tabelaAppointment = document.getElementById('vizita');
    const dataSot = new Date();
    
  
    let html = "";

    appointmentData.forEach(element => {
        let dataV = new Date(element.data_vizites); 
        if(element.status == 'Aktive' && dataV >= dataSot){
            
            html +=` <tr><td>${element.emri}</td><td>${element.mbiemri}</td><td>${element.data_vizites}</td><td class="shiko"><a href="anamnesisPed.php?id=${element.pacient_ID}" class="shikoBtn">Cakto</a></td><td class="anulo"><button type="submit" data-id=${element.vizita_id} onclick="perfundo(this)" class="anuloBtn">Përfundo</button></td></tr>`;
        }
    })

    tabelaAppointment.innerHTML = html;

}


function perfundo(elementi) {
    const id = elementi.dataset.id;

    if(confirm('A jeni i sigurt që dëshironi të përfundoni?')){
    fetch('http://localhost/e-health/back-end/appointment/AppointmentController.php', {
        method: "PATCH",
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({vizitaId: id, status: 'Perfunduar'})
    }).then(response => {
        if(!response.ok){
            console.log('Error while updating');
        }
        console.log('u kry');
        window.location.reload();
    }) 
    }
}

function logout(){

    fetch('http://localhost/e-health/back-end/doctor/sessionControllerDoctorPed.php?logout=true', {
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