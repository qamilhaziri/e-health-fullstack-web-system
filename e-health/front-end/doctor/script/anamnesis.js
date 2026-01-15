 const form = document.querySelector('form');
    const url = new URLSearchParams(location.search);
    let id = url.get('id');


    form.addEventListener('submit', (ev) => {
        ev.preventDefault();

        const obj = { 
            simptoma : document.getElementById('simptoma').value,
            pershkrim : document.getElementById('pershkrim').value,
            alergjit : document.getElementById('alergjit').value,
            shenjaVitale :document.getElementById('shenjaV').value,
            pacientId : id,
         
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
            displayDataId(data);
        })

    })






function displayPatientData(patient) {
    const parent = document.getElementById('parent');
    let fullName = `${patient[0].emri} ${patient[0].mbiemri}`

    parent.setAttribute('value',fullName)

}

function displayDataId(data){
    const url = new URLSearchParams(location.search);
    let id = url.get('id');
    document.getElementById('cR').href = `recipe.php?id=${data.id}&idP=${id}`;
}