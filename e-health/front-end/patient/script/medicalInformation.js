
    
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

    const path = location.pathname;

    if(path == '/e-health/front-end/patient/analysis.php'){

        fetch(`http://localhost/e-health/back-end/analysis/analysisController.php?id=${id}`).then(response => {
            if(!response.ok)
                console.log('Error fetching analysis data');
                
                return response.json();
            }).then(data => {
                console.log(data)

                displayAnalyisisData(data)
            })

    } else if(path == '/e-health/front-end/patient/anamnesis.php'){

        fetch(`http://localhost/e-health/back-end/anamnesis/anamnesisController.php?id=${id}`).then(response => {
            if(!response.ok)
                console.log('Error fetching analysis data');
                
                return response.json();
            }).then(data => {
                console.log(data)

                displayAnamnesisData(data)
            }) 
    } else if(path == '/e-health/front-end/patient/recipe.php') {

        fetch(`http://localhost/e-health/back-end/recipe/recipeController.php?id=${id}`).then(response => {
            if(!response.ok)
                console.log('Error fetching analysis data');
                
                return response.json();
            }).then(data => {
                console.log(data)

                displayRecipeData(data)
            })
    }



})

function displayAnalyisisData(data){
    pacient = data[0].Pacient

    console.log('in displayAnalyisisData')

    if(data[0].Femija)
        pacient = data[0].Femija

    document.getElementById('pacient').innerText = pacient
    document.getElementById('mjeku').innerText = data[0].Mjeku
    document.getElementById('llojiA').innerText = data[0].lloji_analize
    document.getElementById('konstLab').innerText = data[0].konstatim_laboratorik
    document.getElementById('diagnoza').innerText = data[0].diagnoza_udhezuese
    document.getElementById('data').innerText = data[0].data_leshimit
}

function displayAnamnesisData(data) {

    pacient = data[0].Pacient

    console.log('in displayAnamnesisData')

    if(data[0].Femija)
        pacient = data[0].Femija

    document.getElementById('pacient').innerText = pacient
    document.getElementById('mjeku').innerText = data[0].Mjeku
    document.getElementById('simptomat').innerText = data[0].simptoma
    document.getElementById('përshkrim').innerText = data[0].pershkrim
    document.getElementById('alergjitë').innerText = data[0].alergjit
    document.getElementById('vital').innerText = data[0].shenja_vitale

}

function displayRecipeData(data) {

    pacient = data[0].Pacient

    console.log('in displayRecipeData')

    if(data[0].Femija)
        pacient = data[0].Femija

    document.getElementById('pacient').innerText = pacient
    document.getElementById('mjeku').innerText = data[0].Mjeku
    document.getElementById('anamneza').innerText = data[0].anamneza_id
    document.getElementById('diagnoza').innerText = data[0].diagnoza
    document.getElementById('terapia').innerText = data[0].terapia
    document.getElementById('etj').innerText = data[0].te_tjera

}