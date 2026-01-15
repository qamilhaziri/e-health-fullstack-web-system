document.addEventListener('DOMContentLoaded', () =>{


 fetch('http://localhost/e-health/back-end/analysis/analysisController.php?action=doctor').then(response => {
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
})


function displayAnalyisisData(analysisData){
    const tabela = document.getElementById('rezultate');

    let html ="";
    analysisData.forEach(element => {
        let Fullname =`${element.emri} ${element.mbiemri}`;

        if(element.FemijEmri !=null)
            Fullname =`${element.FemijEmri} ${element.FemijMbiemri}`;

        html += ` <tr><td>${element.lloji_analize}</td><td>${Fullname}</td><td>${element.data_leshimit}</td><td class="shiko"><a href="analysisInfo.php?id=${element.analize_id}" type="submit" class="shikoBtn">Shiko</a></td></tr>`
    });

    tabela.innerHTML += html;
}