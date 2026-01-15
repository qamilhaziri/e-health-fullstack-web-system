    
     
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
    let femijId = null;

    form.addEventListener('submit', (ev) => {
        ev.preventDefault();

        femijId =  document.getElementById('femija').value

        const obj = { 
            simptoma : document.getElementById('simptoma').value,
            pershkrim : document.getElementById('pershkrim').value,
            alergjit : document.getElementById('alergjit').value,
            shenjaVitale :document.getElementById('shenjaV').value,
            pacientId : id,
            femijId: femijId
        }
        
        fetch('http://localhost/e-health/back-end/anamnesis/anamnesisController.php', {
            method : 'POST',
            headers : {
                'Content-Type': 'application/json'
            },
            body : JSON.stringify(obj)
        }).then(response => {
            if(!response.ok)
                alert('Regjistrimi dështoi. Ju lutemi provoni përsëri.')
            else 
                alert('Regjistrimi u krijua me sukses.')
            return response.json();
        }).then(data => {
            displayDataId(data,femijId);
        })

    })






function displayPatientData(patient) {
    const parent = document.getElementById('parent');
    let fullName = `${patient[0].emri} ${patient[0].mbiemri}`

    parent.setAttribute('value',fullName)

}

function displayDataId(data,femijId){
    const url = new URLSearchParams(location.search);
    let id = url.get('id');
    document.getElementById('cR').href = `recipePed.php?id=${data.id}&idP=${id}&idF=${femijId}`;
}


function  displayChildData(childData) {
    const select = document.getElementById('femija');    
  
    let html = "";

    childData.forEach(element => {
       html +=`<option value="${element.femij_id}">${element.emri} ${element.mbiemri}</option>`;
        
    })

    select.innerHTML += html;

}