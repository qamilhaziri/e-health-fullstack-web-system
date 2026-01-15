 
  document.addEventListener('DOMContentLoaded',() => {


    fetch('http://localhost/e-health/back-end/children/childrencontroller.php').then(response => {
        if(!response.ok)
            console.log('Error fetching data')

        return response.json();
    }).then(childData => {
        console.log(childData)
        displayChildData(childData);
    })

 })
 
 const form = document.querySelector('form');
    const url = new URLSearchParams(location.search);
    let id = url.get('id');


    form.addEventListener('submit', (ev) => {
        ev.preventDefault();

        let femijaId = document.getElementById('femija').value;

        if(document.getElementById('femija').value == "")
            femijaId = null

        const obj = { 
            llojiAnalize : document.getElementById('analize').value,
            pacientId : id,
            dataLeshimit : document.getElementById('data').value,
            konstatimLaboratorik :document.getElementById('konstatim').value,
            diagnozaUdhezuese :document.getElementById('diagnoza').value,
            femijaId : femijaId
        }
        
        fetch('http://localhost/e-health/back-end/analysis/analysisController.php', {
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
                location.reload();
            }
           
        })

    })


function  displayChildData(childData) {
    const select = document.getElementById('femija');    
  
    let html = "";

    childData.forEach(element => {
       html +=`<option value="${element.femij_id}">${element.emri} ${element.mbiemri}</option>`;
        
    })

    select.innerHTML += html;

}
