document.addEventListener('DOMContentLoaded',() => {

    form = document.querySelector('form');

    form.addEventListener('submit',(ev) => {
        ev.preventDefault();

        const registerData = {
        Emri : document.getElementById('username').value,
        Mbiemri : document.getElementById('surname').value,
        Datelindja : document.getElementById('dateOfBirth').value,
        Gjinia : document.querySelector('input[name=gjinia]:checked').value,
        Email : document.getElementById('email').value,
        Password : document.getElementById('password').value

        }
        registerRequest(registerData);

    })



})

let lastInbox;
let element;

function registerRequest(registerData) {

    console.log('Attempting request');

    fetch('http://localhost/e-health/back-end/patientRegisterController.php', {
        method : 'POST',
        headers : {
            'Content-Type': 'application/json'
        },
        body : JSON.stringify(registerData)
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

}