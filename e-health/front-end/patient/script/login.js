document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('form');

    form.addEventListener('submit',(ev) => {
        ev.preventDefault();

        const loginData = {
            Email : document.getElementById('email').value,
            Password : document.getElementById('password').value,
            User : "Patient"
        }

        loginRequest(loginData);

    })
})

function loginRequest(loginData) {
    console.log('making request');
    fetch('http://localhost/e-health/back-end/loginPatientController.php',{
        method : 'POST',
        headers : {
            'Content-Type': 'application/json'
        },
        credentials : 'include',
        body : JSON.stringify(loginData)
    }).then(response => {
       
         if(!response.ok) {
            const box = document.getElementsByClassName('last')[0];
            lajmrim = document.createElement('p');
            lajmrim.className = 'lajmrim';
            lajmrim.textContent = 'Kredencialet janë të pasakta, ju lutemi provoni përsëri.';

            if(box.children.length == 1)
                box.appendChild(lajmrim);
        }

        return response.json();
           
        
    }).then(data => {
        window.location.href = data.redirect;
    })
}