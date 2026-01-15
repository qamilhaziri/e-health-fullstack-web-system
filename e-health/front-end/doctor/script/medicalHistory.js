document.addEventListener('DOMContentLoaded', () =>{



/* 4 */ 
    fetch('http://localhost/e-health/back-end/anamnesis/anamnesisController.php?action=doctor').then(respoonse => {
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
    fetch('http://localhost/e-health/back-end/recipe/recipeController.php?action=doctor').then(respoonse => {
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



function displayAnamnesisData(anamnesisData){
    const tabela = document.getElementById('anamnesisTb');

    let html ="";
    anamnesisData.forEach(element => {
        if(element.femij_id == null)
        html += ` <tr><td>${element.anamneza_id}</td><td>${element.emri} ${element.mbiemri}</td><td>${element.simptoma}</td><td class="shiko"><a href="anamnesisInfo.php?id=${element.anamneza_id}" type="submit" class="shikoBtn">Shiko</a></td></tr>`
    });

    tabela.innerHTML += html;
}


function  displayRecipeData(recipeData){
    const tabela = document.getElementById('recetatTb');

    let html ="";
    recipeData.forEach(element => {
        if(element.femije_id == null)
       html += ` <tr><td>${element.emri} ${element.mbiemri}</td><td>${element.anamneza_id}</td><td>${element.diagnoza}</td><td class="shiko"><a href="recipeInfo.php?id=${element.recete_id}" type="submit" class="shikoBtn">Shiko</a></td></tr>`
    });

    tabela.innerHTML += html;
}