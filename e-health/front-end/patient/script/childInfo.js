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

    const url = new URLSearchParams(location.search);
    let id = url.get('id');



    fetch(`http://localhost/e-health/back-end/children/childrencontroller.php?id=${id}`).then(response => {
            if(!response.ok)
                console.log('Error fetching analysis data');
                
                return response.json();
            }).then(data => {
                console.log(data)

                displayChildData(data)
            })

    const form = document.querySelector('form');

    if(id){
        
        form.addEventListener('submit', (ev) => {
            ev.preventDefault();
        
            const obj = {
                emri : document.getElementById('emri').value,
                mbiemri: document.getElementById('mbiemri').value ,
                datelindja : document.getElementById('datelindja').value,
                gjinia : document.getElementById('gjinia').value,
                imunizimi : document.getElementById('imunizimi').value,
                pesha : document.getElementById('pesha').value,
                gjatesia : document.getElementById('gjatesia').value 
            }

            fetch(`http://localhost/e-health/back-end/children/childrencontroller.php?id=${id}`, {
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

function displayChildData(data) {
     
    document.getElementById('emri').value = data[0].emri
    document.getElementById('mbiemri').value = data[0].mbiemri
    document.getElementById('datelindja').value = data[0].datelindja
    document.getElementById('gjinia').value = data[0].gjinia
    document.getElementById('imunizimi').value = data[0].imunizimi
    document.getElementById('pesha').value = data[0].pesha
    document.getElementById('gjatesia').value = data[0].gjatesia
}