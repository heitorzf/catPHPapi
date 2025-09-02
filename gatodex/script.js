document.getElementById("get-gato-btn").addEventListener("click", function() {

    const gatoImage = document.getElementById("gato-image");
   
    gatoImage.src = "";
    fetch('buscar.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    gatoImage.src = data.url;
                    }
                    
                })
            .catch(error => {
                console.log(error);
                    
                })

})