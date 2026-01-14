document.addEventListener('DOMContentLoaded',() => {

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

    fetch('http://localhost/e-health/back-end/doctor/doctorcontroller.php').then(response => {
        if(!response.ok)
            console.log('Error fetching data')

        return response.json();
    }).then(doctors => {
        console.log(doctors)
        displayDoctors(doctors);
    })


    const date = document.getElementById('date');
    dateNow = new Date();
    dateNow = dateNow.toISOString().split('T')[0];
    date.setAttribute('min',dateNow);
    
    document.getElementById('selectMjeku').addEventListener('change',function() {
        let doctor = document.getElementById(this.value);
        const time = document.getElementById('time');

        time.setAttribute('min',doctor.getAttribute('data-orariF'))
        time.setAttribute('max',doctor.getAttribute('data-orariM'))

    })

    const form = document.querySelector('form');


    form.addEventListener('submit',(ev) => {
        ev.preventDefault();

        let mjeku = document.getElementById('selectMjeku').value;
        let repartid = document.getElementById(mjeku).getAttribute('data-repartid');
        let date = document.getElementById('date').value;
        let time = document.getElementById('time').value;

        let dateTime = `${date} ${time}`;
        
        console.log(repartid)
        const obj = {
            MjekuId : mjeku,
            repart_id :repartid,
            dataVizites : dateTime 
        }

        fetch('http://localhost/e-health/back-end/appointment/AppointmentController.php',{
            method: 'POST',
            headers: {
                'Content': 'application/json'
            },
            body : JSON.stringify(obj)
        }).then(response => {
            if(!response.ok)
                alert('Vizita është e zënë, provo një datë tjetër.')
            else{
                alert('Vizita u caktua me sukses.');
                location.reload();
            }
        })

        
        
    }) 

    
})




function displayPatientData(patient){
    const username = document.getElementById('username');
    const lastname = document.getElementById('lastname');

    username.setAttribute('value',patient[0].emri)
    lastname.setAttribute('value',patient[0].mbiemri)
}

function displayDoctors(doctors) {
      console.log('in function')
    const select = document.getElementById('selectMjeku');
    let html = "";

    doctors.forEach(doctor => {
        if(doctor.statusAccount == 'Aktive')
        html += `<option id="${doctor.mjeku_id}" value="${doctor.mjeku_id}" data-repartid="${doctor.repart_id}" data-orariF="${doctor.orari_punes_fillim}" data-orariM="${doctor.orari_punes_mbarim}">${doctor.emri} ${doctor.mbiemri} - ${doctor.specializimi}</option>`;
    })

    select.innerHTML += html;
      console.log('end function')
}