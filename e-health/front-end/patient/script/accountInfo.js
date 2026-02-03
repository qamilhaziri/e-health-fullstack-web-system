document.addEventListener('DOMContentLoaded', ()=> {

    let id ;

     fetch(`http://localhost/e-health/back-end/patient/patientController.php?accountInfo=true`).then(response => {
            if(!response.ok)
                console.log('Error fetching analysis data');
                
                return response.json();
            }).then(data => {
                console.log(data)
                id = data.pacient_ID
                displayAccountInfo(data)
            })


    const form = document.querySelector('form');


        
        form.addEventListener('submit', (ev) => {
            ev.preventDefault();
        
            const obj = {
                emri: document.getElementById('emri').value ,
                mbiemri: document.getElementById('mbiemri').value,
                gjinia: document.getElementById('gjinia').value ,
                adresa: document.getElementById('adresa').value ,
                numerTelefonit: document.getElementById('numer').value,
                datelindja: document.getElementById('datelindja').value,
                fjalekalimiVjeter: document.getElementById('passOld').value,
                fjalekalimiRi: document.getElementById('passNew').value 
            }

            fetch(`http://localhost/e-health/back-end/patient/patientController.php`, {
                method : 'PATCH',
                headers : {
                'Content-Type': 'application/json'
                },
                body : JSON.stringify(obj)
            }).then(response => {
                if(!response.ok)
                    alert('Ndryshimet nuk janë ruajtur, provoni përsëri.')
                else{
                    alert('Ndryshimet janë ruajtur me sukses.')
                    location.reload()
                }
            })
        })
   
})



function displayAccountInfo(data){
   
    document.getElementById('emri').value = data[0].emri
    document.getElementById('mbiemri').value = data[0].mbiemri
    document.getElementById('adresa').value = data[0].adresa
    document.getElementById('gjinia').value = data[0].gjinia
    document.getElementById('datelindja').value = data[0].datelindja
    document.getElementById('numer').value = data[0].numer_telefonit
    document.getElementById('email').value = data[0].email

    
    console.log('in display')
}

