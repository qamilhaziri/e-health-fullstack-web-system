document.addEventListener('DOMContentLoaded', ()=> {



    const url = new URLSearchParams(location.search);
    let id = url.get('id');


     fetch(`http://localhost/e-health/back-end/patient/patientController.php?id=${id}`).then(response => {
            if(!response.ok)
                console.log('Error fetching analysis data');
                
                return response.json();
            }).then(data => {
                console.log(data)

                displayPatient(data)
            })

})



function displayPatient(data){
   
    document.getElementById('emri').value = data[0].emri
    document.getElementById('mbiemri').value = data[0].mbiemri
    document.getElementById('date').value = data[0].datelindja
    document.getElementById('gjinia').value = data[0].gjinia
    document.getElementById('adresa').value = data[0].adresa
    document.getElementById('email').value = data[0].email
    document.getElementById('koha').value = data[0].koha_krijua
    document.getElementById('numerTelefonit').value = data[0].numer_telefonit
   
    
    console.log('in display')
}