document.addEventListener('DOMContentLoaded', ()=> {



  const url = new URLSearchParams(location.search);
    let id = url.get('id');

       fetch(`http://localhost/e-health/back-end/repart/repartcontroller.php?id=${id}`).then(response => {
            if(!response.ok)
                console.log('Error fetching analysis data');
                
                return response.json();
            }).then(data => {
                console.log(data)

                displayRepart(data)
            })

  

    const form = document.querySelector('form');

     if(id){
        
        form.addEventListener('submit', (ev) => {
            ev.preventDefault();
        
            const obj = {
                emri: document.getElementById('emri').value ,
            }

            fetch(`http://localhost/e-health/back-end/repart/repartcontroller.php?id=${id}`, {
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



function displayRepart(data){
   
    document.getElementById('emri').value = data[0].emri
    
    console.log('in display')
}


