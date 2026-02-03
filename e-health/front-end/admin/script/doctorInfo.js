document.addEventListener('DOMContentLoaded', ()=> {



    const url = new URLSearchParams(location.search);
    let id = url.get('id');


     fetch(`http://localhost/e-health/back-end/doctor/doctorcontroller.php?id=${id}`).then(response => {
            if(!response.ok)
                console.log('Error fetching analysis data');
                
                return response.json();
            }).then(data => {
                console.log(data)

                displayDoctor(data)
            })

    fetch(`http://localhost/e-health/back-end/repart/repartcontroller.php`).then(response => {
            if(!response.ok)
                console.log('Error fetching analysis data');
                
                return response.json();
            }).then(data => {
                console.log(data)

                displayRepart(data)
            })

    const form = document.querySelector('form');

     if(id){
        
        form.addEventListener('submit', (ev) => {
            ev.preventDefault();
        
            const obj = {
                emri: document.getElementById('emri').value ,
                mbiemri: document.getElementById('mbiemri').value,
                specializimi: document.getElementById('specializimi').value ,
                gjinia: document.getElementById('gjinia').value ,
                OrariF: document.getElementById('orariF').value,
                OrariM: document.getElementById('orariM').value ,
                numerTelefonit: document.getElementById('numer').value,
                Email: document.getElementById('email').value ,
                repart: document.getElementById('repart').value,
                fjalekalimiVjeter: document.getElementById('passOld').value,
                fjalekalimiRi: document.getElementById('passNew').value 
            }

            fetch(`http://localhost/e-health/back-end/doctor/doctorcontroller.php?id=${id}`, {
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
    }else {
        alert('Nuk keni të dhëna për ndryshim.')
    }
})



function displayDoctor(data){
   
    document.getElementById('emri').value = data[0].EmriM
    document.getElementById('mbiemri').value = data[0].mbiemri
    document.getElementById('specializimi').value = data[0].specializimi
    document.getElementById('gjinia').value = data[0].gjinia
    document.getElementById('orariF').value = data[0].orari_punes_fillim
    document.getElementById('orariM').value = data[0].orari_punes_mbarim
    document.getElementById('numer').value = data[0].numer_telefonit
    document.getElementById('email').value = data[0].email
    document.getElementById('repart').value = data[0].repart_id
    
    console.log('in display')
}


function  displayRepart(Repart) {
    const select = document.getElementById('repart');    
  
    let html = "";

    Repart.forEach(element => {
        if(element.status == 'Aktive')
       html +=`<option value="${element.repart_id}">${element.emri}</option>`;
        
    })

    select.innerHTML += html;

}