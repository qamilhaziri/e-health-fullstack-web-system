document.addEventListener('DOMContentLoaded', () =>{

  /* 1 */  fetch('http://localhost/e-health/back-end/sessionController.php', {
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

 /* 2 */   
    fetch('http://localhost/e-health/back-end/analysis/analysisController.php').then(response => {
        console.log('in response')
        if(!response.ok){
            alert('Error fetching analysis data !')
            console.error('Error fetching analysis data !')
        }
        console.log('Got response');
        return response.json()
    }).then(analysisData => {
        console.log(analysisData);

        /*fetch()*/

        displayAnalyisisData(analysisData);
    })

 /* 3 */ 
    fetch('http://localhost/e-health/back-end/appointment/AppointmentController.php?repartId=all').then(respoonse => {
        console.log('in response');
        if(!respoonse.ok){
             alert('Error fetching appointment data !')
            console.error('Error fetching appointment data !')
        }

        return respoonse.json();
    }).then(appointmentData => {
        console.log(appointmentData);

        displayAppointmentData(appointmentData);
    })



/* 4 */ 
    fetch('http://localhost/e-health/back-end/anamnesis/anamnesisController.php').then(respoonse => {
        console.log('in response');
        if(!respoonse.ok){
             alert('Error fetching appointment data !')
            console.error('Error fetching appointment data !')
        }

        return respoonse.json();
    }).then(anamnesisData => {
        console.log(anamnesisData);

        displayAnamnesisData(anamnesisData);
    })


/* 5 */ 
    fetch('http://localhost/e-health/back-end/recipe/recipeController.php').then(respoonse => {
        console.log('in response');
        if(!respoonse.ok){
             alert('Error fetching appointment data !')
            console.error('Error fetching appointment data !')
        }

        return respoonse.json();
    }).then(recipeData => {
        console.log(recipeData);

        displayRecipeData(recipeData);
    })

})



function displayAnalyisisData(analysisData){
    const tabela = document.getElementById('rezultate');

    let html ="";
    analysisData.forEach(element => {

        html += ` <tr><td>${element.lloji_analize}</td><td>${element.emri} ${element.mbiemri}</td><td>${element.data_leshimit}</td><td class="shiko"><a href="analysis.php?id=${element.analize_id}" type="submit" class="shikoBtn">Shiko</a></td></tr>`
    });

    tabela.innerHTML += html;
}



function  displayAppointmentData(appointmentData) {
    const tabelaAppointment = document.getElementById('vizita');    
  
    let html = "";

    appointmentData.forEach(element => {
       let repart = "Mjeku Familjar";

       if(element.repart_id == 2)
            repart= "Laborator";
        else if(element.repart_id == 3)
            repart= "Pediatri"


       html +=` <tr><td>${repart}</td><td>${element.emri} ${element.mbiemri}</td><td>${element.data_vizites}</td><td><p class="status${element.status}">${element.status}</p></td></tr>`;
        
    })

    tabelaAppointment.innerHTML = html;

}

function displayAnamnesisData(anamnesisData){
    const tabela = document.getElementById('anamnesisTb');

    let html ="";
    anamnesisData.forEach(element => {

        html += ` <tr><td>${element.anamneza_id}</td><td>${element.emri} ${element.mbiemri}</td><td>${element.simptoma}</td><td class="shiko"><a href="anamnesis.php?id=${element.anamneza_id}" type="submit" class="shikoBtn">Shiko</a></td></tr>`
    });

    tabela.innerHTML += html;
}


function  displayRecipeData(recipeData){
    const tabela = document.getElementById('recetatTb');

    let html ="";
    recipeData.forEach(element => {

       html += ` <tr><td>${element.emri} ${element.mbiemri}</td><td>${element.anamneza_id}</td><td>${element.diagnoza}</td><td class="shiko"><a href="recipe.php?id=${element.recete_id}" type="submit" class="shikoBtn">Shiko</a></td></tr>`
    });

    tabela.innerHTML += html;
}