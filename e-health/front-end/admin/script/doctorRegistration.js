 
 
 
 document.addEventListener('DOMContentLoaded',() => {


    fetch('http://localhost/e-health/back-end/repart/repartcontroller.php').then(response => {
        if(!response.ok)
            console.log('Error fetching data')

        return response.json();
    }).then(repart => {
        console.log(repart)
        displayRepart(repart);
    })

 })
 

 const form = document.querySelector('form');
 
 form.addEventListener('submit', (ev) => {
        ev.preventDefault();

        const obj = { 
            Emri : document.getElementById('username').value,
            Mbiemri : document.getElementById('lastname').value,
            specializimi : document.getElementById('specializimi').value,
            gjinia : document.querySelector('input[name=gender]:checked').value,
            numerTelefonit : document.getElementById('numri').value,
            repart : document.getElementById('repart').value,
            OrariPunesFillim : document.getElementById('orariFill').value,
            OrariPunesMbarim : document.getElementById('orariMbar').value,
            Email : document.getElementById('Email').value,
            password : document.getElementById('Password').value
        }
        
        fetch('http://localhost/e-health/back-end/doctor/doctorcontroller.php', {
            method : 'POST',
            headers : {
                'Content-Type': 'application/json'
            },
            body : JSON.stringify(obj)
        }).then(response => {
            if(!response.ok){
            lastInbox = document.querySelector('.last');
            element = document.createElement('p');
            element.className ='lajmrim';
            element.textContent= "Emaili i vendosur ekziston. Ri shkruaj !";

            console.log(lastInbox.children.length)
            if(lastInbox.children.length == 2){
                lastInbox.appendChild(element);
            }
            
        }
        else{
            alert('U Krijua me sukses !');
        window.location.reload();}
        })

    })




function  displayRepart(Repart) {
    const select = document.getElementById('repart');    
  
    let html = "";

    Repart.forEach(element => {
        if(element.status == 'Aktive')
       html +=`<option value="${element.repart_id}">${element.emri}</option>`;
        
    })

    select.innerHTML += html;

}