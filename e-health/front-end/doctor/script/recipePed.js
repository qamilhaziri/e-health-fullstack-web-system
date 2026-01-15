 const form = document.querySelector('form');
    const url = new URLSearchParams(location.search);
    let id = url.get('id');
    let idP = url.get('idP');
    let idF = url.get('idF');

    if(id !=null)
    form.addEventListener('submit', (ev) => {
        ev.preventDefault();

        const obj = { 
            pacientId : idP,
            anamnezaId : id,
            femijId : idF ,
            diagnoza : document.getElementById('diagnoza').value,
            terapia : document.getElementById('terapia').value,
            teTjera : document.getElementById('teTjera').value,
         
        }
        
        fetch('http://localhost/e-health/back-end/recipe/recipeController.php', {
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






