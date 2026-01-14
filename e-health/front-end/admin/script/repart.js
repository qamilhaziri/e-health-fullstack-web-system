
const form = document.querySelector('form');

form.addEventListener('submit', (ev) => {
        ev.preventDefault();

        const obj = { 
            emri : document.getElementById('username').value,
        }
        
        fetch('http://localhost/e-health/back-end/repart/repartcontroller.php', {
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
               location.reload()
            }
        })

    })
