document.addEventListener('DOMContentLoaded', () =>{

  /* 1 */  

    fetch('http://localhost/e-health/back-end/appointment/AppointmentController.php?adminAll=all').then(respoonse => {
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
  
    let html = "";

    appointmentData.forEach(element => {
       let repart = "Mjeku Familjar";

       if(element.repart_id == 2)
            repart= "Pediatri";
        else if(element.repart_id == 3)
            repart= "Laborator"


       html +=` <tr><td>${repart}</td><td>${element.Pacient}</td><td>${element.Mjeku}</td><td>${element.data_vizites}</td><td><p class="status${element.status}">${element.status}</p></td></tr>`;
        
    })

    tabelaAppointment.innerHTML = html;

}
