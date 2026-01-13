document.addEventListener('DOMContentLoaded',() =>{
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

    fetch('http://localhost/e-health/back-end/patient/patientController.php?me=true').then(response => {
        if(!response.ok)
            console.log('Error fetching data')
        return response.json()
    }).then(patient => {
        console.log(patient)
        displayPatientData(patient)
    })

    const form = document.querySelector('form');

    form.addEventListener('submit', (ev) => {
        ev.preventDefault();

        const obj = { 
            emri : document.getElementById('username').value,
            mbiemri : document.getElementById('lastname').value,
            datelindja : document.getElementById('dateOfBirth').value,
            gjinia : document.querySelector('input[name=gender]:checked').value,
            pesha : document.getElementById('weight').value,
            gjatesia : document.getElementById('height').value
        }
        
        fetch('http://localhost/e-health/back-end/children/childrencontroller.php', {
            method : 'POST',
            headers : {
                'Content-Type': 'application/json'
            },
            body : JSON.stringify(obj)
        }).then(response => {
            if(!response.ok)
                alert('Regjistrimi dështoi. Ju lutemi provoni përsëri.')
            else {
                alert('Regjistrimi u krijua me sukses.')
               location.reload()
            }
        })

    })




})

function displayPatientData(patient) {
    const parent = document.getElementById('parent');
    let fullName = `${patient[0].emri} ${patient[0].mbiemri}`

    parent.setAttribute('value',fullName)

}